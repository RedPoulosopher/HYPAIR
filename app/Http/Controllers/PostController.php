<?php

namespace App\Http\Controllers;

use App\Enums\Permission;
use App\Models\Post;
use App\Models\Evenement;
use Illuminate\Http\Request;
use \App\Services\AutorisationGestion;
use App\Models\Site;
use App\Models\Entite;
use App\Models\Event;
use App\Models\FilesRegistre;
use App\Services\FileService;
use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function accuil(Request $request){
        return view('accueil', [
            'posts' => Post::where('published_at', '<=', now())
                ->where(function ($query) {
                    $query->where('archived_at', '>=', now())
                        ->orWhereNull('archived_at');
                })
                ->orderBy('published_at', 'desc')
                ->limit(20)
                ->get()
        ]);
    }


    public function index_entite(Request $request)
    {
        $entite = AutorisationGestion::require(Permission::POST_EVENT_MANAGE,$request['entite_uid']);

        $posts = Post::where('entite_uid', $request['entite_uid'])->orderBy('published_at', 'desc')->get();

        return view('post.index_entite')->with([
            'posts' => $posts
        ]);
    }

    public function create(Request $request){
        $entite = AutorisationGestion::require(Permission::POST_EVENT_MANAGE,$request['entite_uid']);

        $events = Event::select('uid', 'title')->where(function ($query) use ($request) {
            $query->where('entite_uid', $request['entite_uid'])
                ->orWhereExists(function ($q) use ($request) {
                    $q->select(DB::raw(1))
                        ->from('com_collabs')
                        ->whereColumn('com_collabs.object_uid', 'events.uid')
                        ->where('com_collabs.object_type', Event::class)
                        ->where('com_collabs.entite_uid', $request['entite_uid']);
                });
        })
        ->where("ended_at", ">=", (clone now())->modify('-4 weeks'))
        ->where("ended_at", "<=", (clone now())->modify('+4 weeks'))
        ->orderBy("started_at")->get();

        $sites = Site::all();
        $entites = Entite::where('uid','!=',$request['entite_uid'])->get();//On récupére toutes les assos sauf celles dont on crée le post
        $my_entite = Entite::find($request['entite_uid']);
        return view('post.formulaire', [
            'title' => 'Créer un post',
            'events' => $events,
            'sites' => $sites,
            'entites' => $entites,
            'my_entite' => $my_entite
        ]);
    }

    public function store(Request $request){
        $entite = AutorisationGestion::require(Permission::POST_EVENT_MANAGE,$request['entite_uid']);

        $postRequest = $this->formulaire_traitement($request,$request['entite_uid']);

        if($request['post_uid']){
            $post = Post::findOrFail($request['post_uid']);
            $post->update($postRequest);
        }else{
            $post = Post::create($postRequest);
        }

        if($request->has('image_banniere')){
            FileService::validation_img($request->image_banniere);
            if($post->banner_uid) FilesRegistre::find($post->banner_uid)->delete();
            $post->banner_uid = FileService::upload($request->image_banniere,"logo_entites","public",["acces"=>'public']);
        }

        $json_data = ["acces"=>"certifie","acces_details"=> ["cards"=> [],"groups"=> [],"users"=> [],"membres"=> [],"sites"=> []]];

        if (!empty($request->campus_id)) {
            foreach ($request->campus_id as $id) {
                array_push($json_data["acces_details"]["sites"],["id"=>$id,"notify"=>true]);
            }
        }
        $post->json_data = $json_data;
        $post->save();

        $post->refresh();
        //Detach previous collabs
        $post->entite_collab()->detach();
        //Attach new ones
        if (!empty($request->entite_collab_id)) {
            $post->entite_collab()->syncWithoutDetaching($request->entite_collab_id);
        }

        return redirect('entite/' . $request['entite_uid'] . '/dashboard/post');
    }

    public function edit(Request $request)
    {
        $entite_uid=$request["entite_uid"];
        $post_uid=$request["post_uid"];
        $entite = AutorisationGestion::require(Permission::POST_EVENT_MANAGE,$entite_uid);

        $events = Event::select('uid', 'title')->where(function ($query) use ($request) {
            $query->where('entite_uid', $request['entite_uid'])
                ->orWhereExists(function ($q) use ($request) {
                    $q->select(DB::raw(1))
                        ->from('com_collabs')
                        ->whereColumn('com_collabs.object_uid', 'events.uid')
                        ->where('com_collabs.object_type', Event::class)
                        ->where('com_collabs.entite_uid', $request['entite_uid']);
                });
        })
        ->where("ended_at", ">=", (clone now())->modify('-4 weeks'))
        ->where("ended_at", "<=", (clone now())->modify('+4 weeks'))
        ->orderBy("started_at")->get();

        $sites = Site::all();
        $post = Post::findOrFail($post_uid);
        $entites = Entite::where('uid','!=',$entite_uid)->get();//On récupére toutes les assos sauf celles dont on crée le post

        $my_entite = Entite::find($entite_uid);
        return view('post.formulaire', [
            'title' => 'Modifier le post',
            'events' => $events,
            'sites' => $sites,
            'post' => $post,
            'entites' => $entites,
            'my_entite' => $my_entite
        ]);
    }

    public function delete(Request $request)
    {
        $entite = AutorisationGestion::require(Permission::POST_EVENT_MANAGE,$request['entite_uid']);
        $post = Post::findOrFail($request['post_uid']);
        if($post->entite?->uid!=$request['entite_uid']){
            abort(403);
        }
        $post->delete();
        return redirect()->back();
    }


    public function formulaire_traitement(Request $request,$entite_uid){
        if($request['post_uid']){
            $post = Post::findOrFail($request['post_uid']);
            if($post->entite->uid != $entite_uid && !in_array($entite_uid, $post->entite_collab()->pluck("uid"))){
                abort(403);
            }
        }


        $validated = $request->validate(
            [
                'title' => 'required|max:128',
                'description_md' => 'required|min:10|max:2500',
                'event_uid' => 'nullable',
                'published_at' => 'nullable|date',
                'archived_at' => 'nullable|date|after:published_at',
                'entite_collab_id' => 'nullable',
            ]
        );

        $postRequest = [
            "entite_uid" => $entite_uid,
            "title" => $request->title,
            "content" => $request->description_md,
            "tags" => $request->tags,
            "published_at" => $request->published_at ? $request->published_at : (new DateTime(null, new DateTimeZone('Europe/Paris')))->format('Y-m-d\TH:i'),
            "archived_at" => $request->archived_at,
            "event_uid" => $request->event_uid == 0 ? null : $request->event_uid,
        ];
        return $postRequest;
    }
}

