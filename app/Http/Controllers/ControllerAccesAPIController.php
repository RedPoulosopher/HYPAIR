<?php

namespace App\Http\Controllers\Api;

use App\Models\ControllerAcces;
use App\Models\DemandeDistance;
use App\Models\Releve;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ControllerAccesAPIController extends Controller
{

    /**
     * GET /api/demande-distance?device_id=...   (appelé par la badgeuse)
     * Renvoie la plus ancienne demande en attente et la marque traitée,
     * pour que la porte ne s'ouvre qu'une fois par demande.
     */
    public function demande_distance(Request $request)
    {
        $vide = ['active' => false, 'uid' => null, 'justificatif' => null];
        $badgeuse = $request->attributes->get('controller');

        $demande = DB::transaction(function () use ($badgeuse) {
            // Toutes les demandes en attente (y compris périmées), verrouillées
            $enAttente = DemandeDistance::where('controller_id', $badgeuse->id)
                ->whereNull('traitee_at')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($enAttente->isEmpty()) {
                return null;
            }

            // Tout est marqué traité : rien ne sera rejoué plus tard
            DemandeDistance::whereIn('id', $enAttente->pluck('id'))->update(['traitee_at' => now()]);

            // On ne renvoie que la dernière, et seulement si elle n'est pas périmée
            $derniere = $enAttente->last();

            return $derniere->created_at->gte(now()->subMinutes(2)) ? $derniere : null;
        });

        if (! $demande) {
            return response()->json($vide);
        }

        return response()->json([
            'active' => true,
            'uid' => $demande->user_uid,
            'justificatif' => $demande->justificatif,
        ]);
    }


    /** POST /api/heartbeat */
    public function store_heartbeat(Request $request)
    {
        $data = $request->validate([
            'device_id' => ['required', 'string', 'max:255'],
            'version' => ['nullable', 'string', 'max:50'],
        ]);

        $badgeuse = $request->attributes->get('controller');

        // Le token identifie la badgeuse ; device_id doit correspondre
        if ($data['device_id'] !== $badgeuse->nom) {
            return response()->json(['message' => 'device_id ne correspond pas au token'], 403);
        }

        // Champs supplémentaires ("extra"), sans le token ni les champs connus
        $extra = $request->except(['device_id', 'token', 'version']);

        $badgeuse->update([
            'version' => $data['version'] ?? $badgeuse->version,
            'derniere_activite' => now(),
            'derniere_info' => $extra ?: null,
        ]);

        return response()->json(['ok' => true, 'server_time' => now()->toIso8601String()]);
    }



    private const RULES = [
        'local_id' => ['required', 'integer', 'min:1'],
        'user_uid' => ['nullable', 'integer'],
        'user_card' => ['nullable', 'string', 'max:255'],
        'justificatif' => ['nullable', 'string', 'max:5000'],
        'heure_scan' => ['required', 'date'],
        'heure_sortie' => ['nullable', 'date'],
        'heure_retour' => ['nullable', 'date'],
    ];

    /** POST /api/releves : un relevé (idempotent sur badgeuse + local_id). */
    public function store_releve(Request $request)
    {
        $data = $request->validate(self::RULES);
        $badgeuse = $request->attributes->get('controller');

        $releve = Releve::updateOrCreate(
            ['badgeuse_id' => $badgeuse->id, 'local_id' => $data['local_id']],
            $data
        );

        return response()->json(
            ['id' => $releve->id, 'local_id' => $releve->local_id],
            $releve->wasRecentlyCreated ? 201 : 200
        );
    }

    /** POST /api/releves/batch : {"releves": [...]} (idempotent, tout ou rien). */
    public function batch(Request $request)
    {
        $rules = ['releves' => ['required', 'array', 'min:1', 'max:500']];
        foreach (self::RULES as $champ => $regles) {
            $rules["releves.*.$champ"] = $regles;
        }
        $data = $request->validate($rules);

        $badgeuse = $request->attributes->get('controller');
        $now = now();

        $rows = collect($data['releves'])
            ->map(fn ($r) => [
                'badgeuse_id' => $badgeuse->id,
                'local_id' => $r['local_id'],
                'user_uid' => $r['user_uid'] ?? null,
                'user_card' => $r['user_card'] ?? null,
                'justificatif' => $r['justificatif'] ?? null,
                'heure_scan' => $r['heure_scan'],
                'heure_sortie' => $r['heure_sortie'] ?? null,
                'heure_retour' => $r['heure_retour'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->unique('local_id')
            ->values()
            ->all();

        Releve::upsert(
            $rows,
            ['badgeuse_id', 'local_id'],
            ['user_uid', 'user_card', 'justificatif', 'heure_scan', 'heure_sortie', 'heure_retour', 'updated_at']
        );

        return response()->json(['recus' => count($rows)]);
    }

    /** GET /api/users -> tous les utilisateurs, is_autorise selon cette badgeuse. */
    public function users_list(Request $request)
    {
        $badgeuse = $request->attributes->get('controller');

        // uid des utilisateurs autorisés sur cette badgeuse, en clés pour un test rapide
        $autorises = $badgeuse->users()
            ->pluck('users.uid')
            ->flip();

        $users = User::query()
            ->get(['uid', 'nom', 'prenom', 'email', 'uid_carte_etu'])
            ->map(fn ($u) => [
                'uid' => $u->uid,
                'nom' => $u->nom,
                'prenom' => $u->prenom,
                'email' => $u->email,
                'uid_carte_etu' => $u->uid_carte_etu,
                'is_autorise' => $autorises->has($u->uid),
            ]);

        return response()->json($users);
    }
}
