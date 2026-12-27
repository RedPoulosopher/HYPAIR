<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\FilesRegistre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use \App\Models\Site;
use App\Models\User;
use App\Services\AutorisationGestion;
use App\Services\FileService;
use Illuminate\Routing\Controller as RoutingController;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends RoutingController
{
    public function index_su(){
        AutorisationGestion::requireSU();
        return view('admin.index');
    }

    public function impersonation_index(){
        AutorisationGestion::requireSU();
        return view('admin.impersonation.index',["users"=>User::all()]);
    }

    public function impersonation_user(Request $request){
        AutorisationGestion::requireSU();
        $user = User::find($request["user_uid"]);
        if(!$user) abort(404);
        return view('admin.impersonation.user',["user"=>$user,"campus"=>Site::all()]);
    }


    public function impersonation_user_update(Request $request)
    {
        AutorisationGestion::requireSU();
        $user = User::findOrFail($request->input('user_uid'));

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:40'],
            'prenom' => ['required', 'string', 'max:40'],
            'prenoms' => ['nullable', 'string', 'max:100'],
            'pronoms' => ['nullable', 'string', 'max:20'],
            'date_naissance' => ['nullable', 'date'],
            'bio' => ['nullable', 'string', 'max:400'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->uid,'uid'),
            ],

            'num_tel' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],

            'uid_carte_etu' => ['nullable', 'string', 'max:255'],
            'certifier' => ['required', 'boolean'],

            'campus' => ['nullable', 'array'],
            'campus.*' => ['integer', 'distinct', 'exists:sites,id'],
        ]);

        DB::transaction(function () use ($request, $user, $validated) {

            // Informations personnelles et compte
            $user->nom = $validated['nom'];
            $user->prenom = $validated['prenom'];
            $user->prenoms = $validated['prenoms'] ?? null;
            $user->pronoms = $validated['pronoms'] ?? null;
            $user->date_naissance = $validated['date_naissance'] ?? null;
            $user->bio = $validated['bio'] ?? null;

            $user->email = $validated['email'];
            $user->num_tel = $validated['num_tel'] ?? null;
            $user->address = $validated['address'] ?? null;

            $user->uid_carte_etu = $validated['uid_carte_etu'] ?? null;
            $user->certifier = $validated['certifier'];

            // Campus
            $user->sites()->sync($validated['campus'] ?? []);

            $user->save();
        });

        return redirect()->back()->with('success', 'Les informations de l’utilisateur ont été modifiées.');
    }



    public function impersonation_connect(Request $request){
        AutorisationGestion::requireSU();
        $user = User::find($request['user_uid']);
        if($user){
            Auth::login($user,true);
            return redirect()->route('home');
        }else{
            return back();
        }
    }










    public function home() {
        if (Auth::check()) {
            $user = Auth::user();
            $user["chemin_photo_de_profil"] = $user->profilePicture?->url();
            $reseaux_sociaux = $user->reseauxSociaux()->get();
            //Get entites
            $entites_admin = $user->organizerWithinEntities()->distinct()->get();
            $entites_membre = [];//$user->membres_actuel;

            return view('espace_utilisateur.home', ['user'=>$user, 'SU'=>AutorisationGestion::isSU() , 'reseaux_sociaux'=>$reseaux_sociaux, 'entites_admin'=>$entites_admin ,'entites_membre'=>$entites_membre]);
        }

        return redirect('/login');
    }
  /*public function home() {
    if (Auth::check()) {
      $user = Auth::user();
      $user["chemin_photo_de_profil"] = GestionPhotoDeProfil::chemin_utilisateur_photo($user);
      $reseaux_sociaux = $user->reseaux_sociaux()->get();

      //Get entites
      $entites_admin = [];
      $entites_membre = [];

      $membres = $user->membres_actuel;
      foreach ($membres as $membre) {
        $entite = $membre->entite;
        $admin = AutorisationGestion::gestion_entite($entite);


        if($admin)
          array_push($entites_admin, $entite);
        else
          array_push($entites_membre, $entite);
      }

      return view('espace_utilisateur.home', ['user'=>$user, 'reseaux_sociaux'=>$reseaux_sociaux, 'entites_admin'=>$entites_admin ,'entites_membre'=>$entites_membre]);
    }

    return redirect('/login');
  }*/

  public function update_campus(Request $request){
    // Prévoir un reset à un moment !
    if (Auth::check()) {
      $user = Auth::user();
      $site_label_list =  explode("-", $request->route('campus'));
      $site_id_list = [];
      foreach($site_label_list as $site_label){
        $site_id = Site::select('id')->where('label', $site_label)->first()->id;
        array_push($site_id_list,$site_id);
      }
      $user->sites()->sync($site_id_list);
    }

    return route('home');
  }

  public function editer_infos_profil() {
    if (Auth::check()) {
      return view('espace_utilisateur.editer_infos_profil', ['user'=>Auth::user()]);
    }
    return redirect('/login');
  }

    public function maj_infos_profil(Request $request) {
        if (Auth::check()) {

            $user = Auth::user();

            $request->validate([
                'nom' => ['required', 'string', 'max:40'],
                'prenom' => ['required', 'string', 'max:40'],
                'prenoms' => ['nullable', 'string', 'max:100'],
                'pronoms' => ['nullable', 'string', 'max:20'],
                'bio' => ['nullable', 'string', 'max:400'],
                'num_tel' => ['nullable', 'string', 'max:30'],
                'address' => ['nullable', 'string', 'max:255'],
            ]);

            $user->nom = $request->nom;
            $user->prenom = $request->prenom;
            $user->prenoms = $request->prenoms;
            $user->pronoms = $request->pronoms;
            $user->bio = $request->bio;
            $user->num_tel = $request->num_tel;
            $user->address = $request->address;

            $user->save();

            return redirect('/home');
        }

        return redirect('/login');
    }



  public function choix_campus(Request $request){
    // Prévoir un reset à un moment !
    if (Auth::check()) {
      $user = Auth::user();
      $site_id_list_test =  explode("-", $request->route('campus'));
      $site_id_list =  [];
      foreach($site_id_list_test as $site_id){
        $site_id_find = Site::find($site_id);
        if($site_id_find){
          array_push($site_id_list,$site_id);
        }
      }
      $user->sites()->sync($site_id_list);
    }

    return back();
  }

  /*public function choix_promo(Request $request){
    if (Auth::check()) {
      $user = Auth::user();
      $promo = $request->route('promo');

      if(in_array($promo, ['CP1', 'CP2', 'CI1', 'CI2', 'CI3'])){//If valid promo
        $user->promo = $promo;
        $user->save();
      }
    }

    return back();
  }*/



  public function reset_choix_promo_campus(Request $request){
    // Prévoir un reset à un moment !
    if (Auth::check()) {
      $user = Auth::user();
      $user->sites()->sync([]);
      //$user->promo = null;
      $user->save();
    }

    return back();
  }


    public function editer_carte() {
        if (Auth::check()) {
            $user = Auth::user();
            return view('espace_utilisateur.editer_carte', ['user'=>$user]);
        }
        return redirect('/login');
    }

    public function maj_carte(Request $request) {
        if (Auth::check()) {

            $user = Auth::user();
            if($request['action']=="supp"){
                $user->uid_carte_etu = null;
                $user->save();
                return redirect('/home');
            }

            $request->validate([
                'uid_carte' => [
                    'required',
                    'string',
                    'regex:/^(?:[0-9A-Fa-f]{2}[:\-\s]?){6}[0-9A-Fa-f]{2}$/',
                ],
            ], [
                'uid_carte.required' => 'Veuillez scanner ou renseigner une carte NFC.',
                'uid_carte.string' => 'L\'UID de la carte doit être une chaîne de caractères.',
                'uid_carte.regex' => 'L\'UID doit contenir exactement 7 octets hexadécimaux.',
            ]);

            // Normalisation : majuscules, suppression des séparateurs et inversion des octets.
            $octets = preg_split('/[:\-\s]+/', strtoupper(trim($request->uid_carte)));

            $user->uid_carte_etu = implode('', array_reverse($octets));
            $user->save();

            return redirect('/home');
        }
        return redirect('/login');
    }



    public function editer_photo_profil() {
        if (Auth::check()) {
        $user = Auth::user();
        $user["chemin_photo_de_profil"] = $user->profilePicture?->url();
        return view('espace_utilisateur.editer_photo_profil', ['user'=>$user]);
        }
        return redirect('/login');
    }

    public function maj_photo_profil(Request $request) {
        if (Auth::check()) {
            $user = Auth::user();
            FileService::validation_img($request['image_photo']);
            if($user->profile_picture) FilesRegistre::find($user->profile_picture)->delete();
            $user->profile_picture = FileService::upload($request['image_photo'],"profile_picture","public",["acces"=>'public']);
            FileService::transformImagePathToSquare512('public',$user->profilePicture->path);
            $user->save();
            return redirect('/home');
        }
        return redirect('/login');
    }

    public function editer_photo_identite() {
        if (Auth::check()) {
        $user = Auth::user();
        $user["chemin_idPhoto"] = $user->idPhoto?->url();
        return view('espace_utilisateur.editer_photo_identite', ['user'=>$user]);
        }
        return redirect('/login');
    }

    public function maj_photo_identite(Request $request) {
        if (Auth::check()) {
            $user = Auth::user();
            FileService::validation_img($request['image_photo']);
            if($user->id_photo) FilesRegistre::find($user->id_photo)->delete();
            $user->id_photo = FileService::upload($request['image_photo'],"id_photo","public",["acces"=>'public']);
            FileService::transformImagePathToSquare512('public',$user->idPhoto->path);
            $user->save();
            return redirect('/home');
        }
        return redirect('/login');
    }
}
