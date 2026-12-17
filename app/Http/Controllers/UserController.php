<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\FilesRegistre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use \App\Models\ReseauSocialListe;
use \App\Models\ReseauSocial;
use \App\Models\Site;
use App\Services\AutorisationGestion;
use App\Services\FileService;
use Illuminate\Foundation\Validation\ValidatesRequests;

class UserController extends Controller
{
    public function index_su(){
        AutorisationGestion::isSU();
        return view('admin.index');
    }
    public function home() {
        if (Auth::check()) {
            $user = Auth::user();
            $user["chemin_photo_de_profil"] = $user->profilePicture?->url();
            $reseaux_sociaux = $user->reseauxSociaux()->get();
            //Get entites
            $entites_admin = $user->organizerWithinEntities()->distinct()->get();
            $entites_membre = [];//$user->membres_actuel;

            return view('espace_utilisateur.home', ['user'=>$user, 'reseaux_sociaux'=>$reseaux_sociaux, 'entites_admin'=>$entites_admin ,'entites_membre'=>$entites_membre]);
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
          'nom' => ['required', 'max:40'],
          'prenom' => ['required', 'max:40'],
          'pronoms' => ['nullable', 'max:20'],
          'bio' => ['nullable', 'max:400'],
      ]);

      $user->nom = $request->nom;
      $user->prenom = $request->prenom;
      $user->pronoms = $request->pronoms;
      $user->bio = $request->bio;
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

}
