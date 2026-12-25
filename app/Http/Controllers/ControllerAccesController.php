<?php

namespace App\Http\Controllers;

use App\Enums\Permission;
use App\Models\ControllerAcces;
use App\Models\DemandeDistance;
use App\Models\Entite;
use App\Models\User;
use App\Services\AutorisationGestion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ControllerAccesController extends Controller
{
    public function index(Request $request)
    {
        $entite = AutorisationGestion::require(Permission::ACCESS_MANAGE,$request['entite_uid']);

        $badgeuses = ControllerAcces::whereHas('entites', function ($query) use ($entite) {
            $query->where('entites.uid', $entite->uid);
        })->get();

        return view('controller_acces.index')->with([
            'badgeuses' => $badgeuses,
            'entite' => $entite
        ]);
    }

    public function index_su(Request $request)
    {
        AutorisationGestion::requireSU();

        $badgeuses = ControllerAcces::all();

        return view('controller_acces.index_su')->with([
            'badgeuses' => $badgeuses
        ]);
    }

    public function create(Request $request)
    {
        AutorisationGestion::requireSU();

        $badgeuses = ControllerAcces::all();

        return view('controller_acces.form')->with([
            'badgeuses' => $badgeuses,
            'entites' => Entite::all()
        ]);
    }

    public function store(Request $request)
    {
        AutorisationGestion::requireSU();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'token' => [
                'required',
                'string',
                'max:255',
                'unique:controller_acces,token',
            ],

            'entite_uid' => [
                'nullable',
                'array',
            ],

            'entite_uid.*' => [
                'exists:entites,uid',
            ],
        ]);

        $controller = ControllerAcces::create([
            'name' => $validated['name'],
            'token' => $validated['token'],
        ]);

        $controller->entites()->sync(
            $validated['entite_uid'] ?? []
        );

        return redirect()
            ->route('controller-acces.index')
            ->with(
                'success',
                'Le contrôleur d’accès a été ajouté avec succès.'
            );
    }

    public function edit(Request $request)
    {
        $controller = ControllerAcces::where("id",$request["controller"])->firstOrFail();
        AutorisationGestion::requireSU();

        return view('controller_acces.form')->with([
            'controller' => $controller->load('entites'),
            'entites' => Entite::all(),
        ]);
    }

    public function update(Request $request)
    {
        $controller = ControllerAcces::where("id",$request["controller"])->firstOrFail();
        AutorisationGestion::requireSU();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'token' => [
                'required',
                'string',
                'max:255',
                Rule::unique('controller_acces', 'token')
                    ->ignore($controller->getKey(), $controller->getKeyName()),
            ],

            'entite_uid' => [
                'nullable',
                'array',
            ],

            'entite_uid.*' => [
                'exists:entites,uid',
            ],
        ]);

        $controller->update([
            'name' => $validated['name'],
            'token' => $validated['token'],
        ]);

        $controller->entites()->sync(
            $validated['entite_uid'] ?? []
        );

        return redirect()
            ->route('controller-acces.index')
            ->with(
                'success',
                'Le contrôleur d’accès a été modifié avec succès.'
            );
    }

    public function destroy(Request $request)
    {
        AutorisationGestion::requireSU();
        $controller = ControllerAcces::where("id",$request["controller"])->firstOrFail();
        $controller->entites()->detach();
        $controller->delete();

        return redirect()
            ->route('controller-acces.index')
            ->with(
                'success',
                'Le contrôleur d’accès a été supprimé avec succès.'
            );
    }


    public function users(Request $request)
    {
        $entite = AutorisationGestion::require(Permission::ACCESS_MANAGE,$request['entite_uid'],true);
        if($entite){
            $controller = ControllerAcces::where('id', $request['controller'])
                ->whereHas('entites', function ($query) use ($request) {
                    $query->where('entites.uid', $request['entite_uid']);
                })
                ->firstOrFail();

        }else{
            $controller = ControllerAcces::where('id', $request['controller'])->firstOrFail();
        }

        $controller->load('users');


        // Seulement les utilisateurs qui n'ont pas déjà l'accès
        $listUsers = User::whereNotIn('uid', $controller->users->pluck('uid'))
            ->orderBy('nom')
            ->get();

        if($entite){
            return view('controller_acces.users')->with([
                'controller' => $controller,
                'users' => $controller->users,
                'entite' => $entite,
                'listUsers' => $listUsers,
            ]);
        }else{
            return view('controller_acces.users')->with([
                'controller' => $controller,
                'users' => $controller->users,
                'listUsers' => $listUsers,
            ]);
        }
    }

    public function addUser(Request $request)
    {
        $entite = AutorisationGestion::require(Permission::ACCESS_MANAGE,$request['entite_uid'],true);
        if($entite){
            $controller = ControllerAcces::where('id', $request['controller'])
                ->whereHas('entites', function ($query) use ($request) {
                    $query->where('entites.uid', $request['entite_uid']);
                })
                ->firstOrFail();

        }else{
            $controller = ControllerAcces::where('id', $request['controller'])->firstOrFail();
        }

        $validated = $request->validate([
            'user_uid' => ['required', 'exists:users,uid'],
        ], [
            'user_uid.required' => 'Veuillez choisir un utilisateur dans la liste.',
            'user_uid.exists' => 'Utilisateur introuvable.',
        ]);

        // syncWithoutDetaching évite l'erreur de doublon (clé unique)
        $controller->users()->syncWithoutDetaching([
            $validated['user_uid'] => ['add_by_user' => $request->user()->uid],
        ]);

        if($entite){
            return redirect()
                ->route('entite.controller-acces.users', [$entite, $controller])
                ->with('success', 'L\'accès a été ajouté avec succès.');
        }else{
            return redirect()
                ->route('controller-acces.users', $controller)
                ->with('success', 'L\'accès a été ajouté avec succès.');
        }
    }

    public function removeUser(Request $request)
    {
        $user = User::where("uid",$request["user_uid"])->firstOrFail();
        $entite = AutorisationGestion::require(Permission::ACCESS_MANAGE,$request['entite_uid'],true);
        if($entite){
            $controller = ControllerAcces::where('id', $request['controller'])
                ->whereHas('entites', function ($query) use ($request) {
                    $query->where('entites.uid', $request['entite_uid']);
                })
                ->firstOrFail();

        }else{
            $controller = ControllerAcces::where('id', $request['controller'])->firstOrFail();
        }

        $controller->users()->detach($user->uid);


        if($entite){
            return redirect()
                ->route('entite.controller-acces.users', [$entite, $controller])
                ->with('success', 'L\'accès a été retiré avec succès.');
        }else{

            return redirect()
                ->route('controller-acces.users',  $controller)
                ->with('success', 'L\'accès a été retiré avec succès.');
        }
    }

    public function call_distance(Request $request)
    {
        $entite = AutorisationGestion::require(Permission::ACCESS_MANAGE,$request['entite_uid'],true);
        if($entite){
            $controller = ControllerAcces::where('id', $request['controller'])
                ->whereHas('entites', function ($query) use ($request) {
                    $query->where('entites.uid', $request['entite_uid']);
                })
                ->firstOrFail();

        }else{
            $controller = ControllerAcces::where('id', $request['controller'])->firstOrFail();
        }

        $request->validate([
            'justificatif' => 'required|string|max:300',
        ]);

        DemandeDistance::create(['controller_id'=>$controller->id, 'user_uid'=>Auth::user()->uid, 'justificatif'=>$request["justificatif"]]);

        if($entite){
            return redirect()
                ->route('entite.controller-acces.users', [$entite, $controller]);
        }else{

            return redirect()
                ->route('controller-acces.users',  $controller);
        }
    }



    public function historique(Request $request)
    {
        $entite = AutorisationGestion::require(Permission::ACCESS_MANAGE,$request['entite_uid'],true);
        if($entite){
            $controller = ControllerAcces::where('id', $request['controller'])
                ->whereHas('entites', function ($query) use ($request) {
                    $query->where('entites.uid', $request['entite_uid']);
                })
                ->firstOrFail();
        }else{
            $controller = ControllerAcces::where('id', $request['controller'])->firstOrFail();
        }

        $list_general=[];

        $list_releves = $controller->releves->toArray();
        $ir=0;
        $lenr = count($list_releves);
        $list_etats = $controller->relevesEtat->toArray();
        $ie=0;
        $lene = count($list_etats);
        while($ir<$lenr || $ie<$lene){
            if($ie!=$lene && ($ir==$lenr || $list_releves[$ir]['heure_sortie'] > $list_etats[$ie]['created_at'])){
                $heureE = $list_etats[$ie]['created_at'];
                //E en
                $etat="offline";
                if($list_etats[$ie]['online']){
                    if(!$list_etats[$ie]['is_key_inside'] && $list_etats[$ie]['ouverture']){
                        $etat="boitier ouvert sans clé";
                    }else if($list_etats[$ie]['is_key_inside'] && $list_etats[$ie]['ouverture']){
                        $etat="boitier ouvert avec clé";
                    }else{
                        $etat="online";
                    }
                }
                if($etat!="online"){
                    $list_general[] = [
                        "debut"=>$list_etats[$ie]['created_at'],
                        "fin"=>$list_etats[$ie]['updated_at'],
                        "user"=>"",
                        "uid"=>$etat
                    ];
                }
                $ie++;
            }else{
                $heureR = $list_releves[$ir]['heure_sortie'];
                //R en premier
                $user = $list_releves[$ir]['user'];
                if($user){
                    $user = $user['prenom'] . " " . $user['nom'];
                }else{
                    $user = 'inconue';
                }

                $card="";
                if($list_releves[$ir]['user_card']=="DISTANCE"){
                    $card = 'à distance';
                }elseif($list_releves[$ir]['user_card']=="FORCE"){
                    $card = 'volé';
                }elseif($list_releves[$ir]['user_card']=="START"){
                    $card = 'pas là';
                }elseif(!$entite){
                    $card = $list_releves[$ir]['user_card'];
                }
                $list_general[] = [
                    "debut"=>$list_releves[$ir]['heure_sortie'],
                    "fin"=>$list_releves[$ir]['heure_retour'],
                    "user"=>$user,
                    "uid"=>$card
                ];
                $ir++;
            }
        }
        if($entite){
            return view('controller_acces.historique', ["entite" => $entite, "controller" => $controller,"historique"=>$list_general]);
        }else{

            return view('controller_acces.historique',  ["controller" => $controller,"historique"=>$list_general]);
        }
    }
}
