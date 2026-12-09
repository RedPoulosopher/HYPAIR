<?php

namespace App\Http\Controllers;

use App\Enums\ValidationStatusEvent;
use App\Models\Site;
use App\Models\Event;
use Carbon\Carbon;
use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CalendrierController extends Controller
{

    public static function calendrier_general($annee=null, $mois=null,$site = null)
    {
        if(!isset($mois)) {
            $mois = now()->month;
        }
        if(!isset($annee)) {
            $annee = now()->year;
        }
        if(!isset($site)) {
            if (Auth::check()) {
                $user = Auth::user();
                if (count($user->sites)>0) {
                    return redirect()->route("calendrier",[
                        'site' => $user->sites->first()->id,
                        'mois' => $mois,
                        'annee' => $annee
                    ]);
                }
            }
            return redirect()->route("calendrier",[
                    'site' => 1,
                    'mois' => $mois,
                    'annee' => $annee
                ]);
        }

        // On récupère le campus
        $campus=null;
        if (isset($site)) {
            $campus = Site::findOrFail($site);
        }


        $now = (new DateTime(null, new DateTimeZone('Europe/Paris')))->format('Y-m-d H:i:s');

        if (!isset($site) || !isset($annee) || !isset($mois)) {
            abort(404);
        }

        $campus=Site::find($site);

        $evenements_publics = Event::index($annee, $mois)
            ->where(function ($query) {
                $query->where('validation_status', ValidationStatusEvent::VALIDE->name)
                    ->orWhere('validation_status', ValidationStatusEvent::ANNULE->name)
                    ->orwhere(function ($query) {
                        if (Auth::check()){
                            $user = Auth::user();
                            $query->where('validation_status', ValidationStatusEvent::PROPOSITION->name)
                                ->whereIn('entite_uid', $user->organizerWithinEntities->pluck('uid'));
                        }
                    });
            })
            ->where('published_at', '<', $now)
            ->get();

        if($campus) {
            $evenements_publics = $evenements_publics->intersect($campus->events);
        }


        $evenements_publics_array = array();
        foreach ($evenements_publics as $evenement_pub) {
            $evenement_pub["description"] = Str::markdown($evenement_pub["description"]);
            $evenements_publics_array[] = $evenement_pub;
        }

        $evenements_user = array();
        if (Auth::check()) {
            $user = Auth::user();
            /*$evenements_prive = DB::table('events')
                ->join('entites', 'events.entite_uid', '=', 'entites.uid')
                //->join('membres', 'membres.entite_uid', '=', 'entites.uid')
                ->select(
                    'entites.uid',
                    'entites.name',
                    'entites.color_1',
                    'events.title',
                    'events.validation_status',
                    'events.uid',
                    'events.description',
                    'events.started_at',
                    'events.ended_at',
                    'events.lieu'
                )
                //->where('membres.user_uid', $user['uid'])
                ->whereMonth('started_at', $mois)
                ->whereYear('started_at', $annee)
                ->where('published_at', '<', $now)
                ->get();
            $evenements_prive_array = json_decode(json_encode($evenements_prive), true);

            for ($i = 0; $i < count($evenements_prive_array); $i++) {
                if ($evenements_prive_array[$i]['confidentialite'] == 4 && $evenements_prive_array[$i]['role_id'] <= 2) {
                    $evenements_user[] = $evenements_prive_array[$i];
                } elseif ($evenements_prive_array[$i]['confidentialite'] == 3 && $evenements_prive_array[$i]['role_id'] <= 5) {
                    $evenements_user[] = $evenements_prive_array[$i];
                } elseif ($evenements_prive_array[$i]['confidentialite'] == 2 && $evenements_prive_array[$i]['role_id'] <= 17) {
                    $evenements_user[] = $evenements_prive_array[$i];
                } elseif ($evenements_prive_array[$i]['confidentialite'] == 1 && $evenements_prive_array[$i]['role_id'] <= 25) {
                    $evenements_user[] = $evenements_prive_array[$i];
                }
            }*/
        }


        $date = Carbon::createFromDate($annee, $mois, 1);
        return view("event.calendrier",[
            'site' => $campus,
            "date" => $date,
            "mois" => $mois,
            "annee" => $annee,
            "events" => $evenements_publics_array,
            "evenements_prives" => $evenements_user
        ]);
    }
}
