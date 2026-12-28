<?php

namespace App\Http\Controllers;

use App\Enums\Permission;
use App\Models\Entite;
use App\Models\Event;
use App\Models\FilesRegistre;
use App\Models\Site;
use App\Services\AutorisationGestion;
use App\Services\FileService;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;

class EventController extends Controller{
    public function show(string $entite_uid, string $event_uid)
    {
        $event = Event::with([
                'entite',
                'banner',
                'entite_collab',
                'posts' => fn ($query) => $query->latest(),
                'posts.entite',
                'posts.banner',
                'posts.entite_collab',
                'posts.event',
            ])
            ->withCount('participants')
            ->where('entite_uid', $entite_uid)
            ->where('uid', $event_uid)
            ->firstOrFail();

        return view('event.show', compact('event'));
    }

    public function show_home(Request $request){
        $entite = AutorisationGestion::require(Permission::POST_EVENT_MANAGE,$request['entite_uid']);

		$evenements = Event::where('entite_uid', $request['entite_uid'])->get();

		return view('event.home-evenement', [
			'evenements' => $evenements,
			'entite' => $entite
		]);
	}

	public function create(Request $request){
        $entite = AutorisationGestion::require(Permission::POST_EVENT_MANAGE,$request['entite_uid']);

		$evenements_existants = Event::select('uid', 'title')->where('entite_uid', $request['entite_uid'])->get();

		$sites = Site::all();

		$entites = Entite::where('uid','!=',$request['entite_uid'])->get();//On récupére toutes les assos sauf celles dont on crée le post


		return view('event.formulaire', [
			'evenements_existants' => $evenements_existants,
			'sites' => $sites,
			'my_entite' => $entite,
			'entites' => $entites,
			'entite' => $entite
		]);
	}

    public function store(Request $request)
	{
        $entite = AutorisationGestion::require(Permission::POST_EVENT_MANAGE,$request['entite_uid']);
		$eventRequest = $this->formulaire_traitement($request,$request['entite_uid']);
        if($request['event_uid']){
            $event = Event::findOrFail($request['event_uid']);
            $event->update($eventRequest);
        }else{
            $event = Event::create($eventRequest);
        }


		if($request->has('image_banniere')){
			FileService::validation_img($request->image_banniere);
            if($event->banner_uid) FilesRegistre::find($event->banner_uid)->delete();
			$event->banner_uid = FileService::upload($request->image_banniere,"logo_entites","public",["acces"=>'public']);
		}

        $json_data = ["acces"=>"certifie","acces_details"=> ["cards"=> [],"groups"=> [],"users"=> [],"membres"=> [],"sites"=> []]];

        if (!empty($request->campus_id)) {
            foreach ($request->campus_id as $id) {
                array_push($json_data["acces_details"]["sites"],["id"=>$id,"notify"=>true]);
            }
        }
        $event->json_data = $json_data;
        $event->save();

        $event->refresh();
        //Detach previous collabs
        $event->entite_collab()->detach();
        //Attach new ones
        if (!empty($request->entite_collab_id)) {
            $event->entite_collab()->syncWithoutDetaching($request->entite_collab_id);
        }

		//Detach previous campus
        $event->sites()->detach();
        //Attach new ones
        if (!empty($request->campus_id)) {
            $event->sites()->syncWithoutDetaching($request->campus_id);
        }

        return redirect('entite/' . $request['entite_uid'] . '/dashboard/event');
	}



    public function formulaire_traitement(Request $request,$entite_uid){
        if($request['event_uid']){
            $event = Event::findOrFail($request['event_uid']);
            if($event->entite->uid != $entite_uid && !in_array($entite_uid, $event->entite_collab()->pluck("uid"))){
                abort(403);
            }
		}

		$validated = $request->validate(
			[
				'title' => 'required|max:128',
				'description_md' => 'nullable|max:2500',
                'color_custom' => 'nullable',
				'lieu' => 'nullable|max:255',
				'started_at' => 'required|date',
				'ended_at' => 'required|date|after:started_at',
				'published_at' => 'nullable|date',
				'validation_status' => 'required',
				'max_participants' => 'nullable',
				'visibility_all' => 'required',
				'sub_registrations' => 'required',
				'tags' => 'nullable',
				'entite_collab_id' => 'nullable',
			]
		);

        $eventRequest = [
            "entite_uid" => $entite_uid,
            "title" => $request->title,
            "description" => $request->description_md ? $request->description_md : "",
            'color_custom' => $request->color_custom,
			"lieu" => $request->lieu ? $request->lieu : "",
            "published_at" => $request->published_at ? $request->published_at : (new DateTime(null, new DateTimeZone('Europe/Paris')))->format('Y-m-d\TH:i'),
            "started_at" => $request->started_at,
            "ended_at" => $request->ended_at,
			"validation_status" => $request->validation_status,
			"max_participants" => $request->max_participants,
			"visible_all" => $request->boolean('visibility_all'),
			"sub_registrations" => $request->boolean('sub_registrations'),
            "tags" => $request->tags ? $request->tags : "",

        ];

        return $eventRequest;


    }



	public function edit($entite_uid, $event_uid){
        $entite = AutorisationGestion::require(Permission::POST_EVENT_MANAGE,$entite_uid);
		$event = Event::findOrFail($event_uid);
		if($event->entite->uid != $entite_uid && !in_array($entite_uid, $event->entite_collab()->pluck("uid"))){
			abort(403);
		}
		$evenements_existants = Event::select('uid', 'title')->where('entite_uid', $entite_uid)->get();
		$sites = Site::all();
		$entites = Entite::where('uid','!=',$entite_uid)->get();//On récupére toutes les assos sauf celles dont on crée le post


		return view('event.formulaire', [
			'event' => $event,
			'evenements_existants' => $evenements_existants,
			'sites' => $sites,
			'my_entite' => $entite,
			'entites' => $entites,
			'entite' => $entite
		]);

	}

	public static function delete($entite_uid,$event_uid)
	{
        $entite = AutorisationGestion::require(Permission::POST_EVENT_MANAGE,$entite_uid);
		$event = Event::findOrFail($event_uid);
        if($entite->uid!=$event->entite->uid) abort(403);
		$event->delete();

        return redirect()->back();
	}
}
