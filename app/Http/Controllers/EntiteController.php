<?php

namespace App\Http\Controllers;

use App\Enums\EntiteType;
use App\Enums\Permission;
use App\Models\Entite;
use App\Models\FilesRegistre;
use App\Models\Site;
use App\Services\AutorisationGestion;
use App\Services\FileService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class EntiteController extends Controller
{
    public function dashboard(Request $request)
	{
        $entite = AutorisationGestion::require(null,$request['entite_uid']);
		$logo_path = $entite->getLogo?->url();
		return view('entite.dashboard')->with('entite', $entite)->with('logo_path',$logo_path);
	}


	public function create(Request $request){
        $entite_courante = AutorisationGestion::require(Permission::ENTITY_MANAGE,$request['entite_uid'],true);
		$sites = Site::all();
		$entites = Entite::query();
        if($entite_courante){
            $entites = $entites->get();
        }else{
            $entites = $entites->where("type",EntiteType::Bureau->value)->get();
        }
		$entite_types = array();
		if($entite_courante?->type==EntiteType::Administration
			|| $entite_courante?->type==EntiteType::Association
			|| $entite_courante?->type==EntiteType::Syndicat
			|| $entite_courante?->type==EntiteType::Autre
			|| $entite_courante?->type==EntiteType::Comite
			|| $entite_courante?->type==EntiteType::Club){
			$entite_types = [EntiteType::Liste];
		}else if($entite_courante?->type==EntiteType::Bureau){
			$entite_types = [EntiteType::Comite,EntiteType::Club,EntiteType::Liste];
		}else if($entite_courante?->type==EntiteType::Liste){
			abort(405);
		}else if(is_null($entite_courante)){
			$entite_types = array_map(
				fn(EntiteType $case) => $case,
				EntiteType::cases()
			);
		}


		return view('entite.personalisation')
			->with('entite_parant_uid', $entite_courante?->uid)
			->with('entite_types',$entite_types)
			->with('entites',$entites)
			->with('sites',$sites)
			->with('creation',1)
			->with('entite_courante_uid',$entite_courante?->uid);
	}


	public function store(Request $request)
	{
		$sites = Site::pluck('id')->toArray();
		$parents_uids = array();
		if($request["type"]==EntiteType::Bureau->value
			|| $request["type"]==EntiteType::Administration->value
			|| $request["type"]==EntiteType::Association->value
			|| $request["type"]==EntiteType::Syndicat->value
			|| $request["type"]==EntiteType::Autre->value){
			array_push($parents_uids, 'independant');
		}else if($request["type"]==EntiteType::Comite->value || $request["type"]==EntiteType::Club->value){
			$parents_uids = Entite::where('type','bureau')->pluck('uid')->toArray();
		}else if($request["type"]==EntiteType::Liste->value){
			$parents_uids = Entite::pluck('uid')->toArray();
		}

		if($request['creation']){
		    $entite_courante = AutorisationGestion::require(Permission::ENTITY_MANAGE,$request->entite_courante_uid,true);

			$pre_validator = Validator::make($request->all(), [
				'uid' => ['filled', 'max:30',Rule::notIn(Entite::pluck('uid')->toArray())],
				'parent_uid' => ['filled', Rule::in($parents_uids)],
				'type' => ['filled', new Enum(EntiteType::class)],
			],[
				// UID
				'uid.filled'   => 'Le champ UID est obligatoire.',
				'uid.max'      => 'L’UID ne doit pas dépasser 30 caractères.',
				'uid.not_in'   => 'Cet UID est déjà utilisé par une autre entité.',

				// parent_uid
				'parent_uid.filled' => 'Le rattachement est obligatoire.',
				'parent_uid.enum'   => 'Le rattachement fourni n’est pas valide.',

				// Type
				'type.filled' => 'Le type est obligatoire.',
				'type.enum'   => 'Le type fourni n’est pas valide.',
			]);

            if($entite_courante != $request['parent_uid']) AutorisationGestion::requireSU();
		}else{
		    $entite_courante = AutorisationGestion::require(Permission::PROFILE_MANAGE,$request->entite_courante_uid);

			$pre_validator = Validator::make($request->all(), [
				'uid' => ['filled', 'max:30',Rule::In([$entite_courante->uid])],
			],[
				// UID
				'uid.filled'   => 'Le champ UID est obligatoire.',
				'uid.max'      => 'L’UID ne doit pas dépasser 30 caractères.',
				'uid.in'       => 'Aucune entité ne correspond à cette UID.',
			]);

            if($entite_courante != $request['uid']) abort(403);
		}


		if ($pre_validator->fails()) {
			return redirect()
				->back()
				->withErrors($pre_validator->messages())
				->withInput();
		}

		$validator = Validator::make($request->all(), [
			'sites' => ['filled', 'array', Rule::in($sites)],
			'name' => ['filled', 'max:120'],

			'founded_year' => ['filled', 'numeric'],
			'email' => ['nullable', 'max:191', 'email:rfc'],
			'alias' => ['nullable', 'max:191'], //,'email:rfc'],
			'tags' => ['filled', 'max:300'],
			'visible' => ['nullable', 'boolean'],
			'visible_public' => ['nullable', 'boolean'],
			'short_description' => ['nullable', 'max:255'],
			'description' => ['nullable'],
			'color_1' => ['filled'],
			'color_2' => ['filled'],
		], [
			// Sites
			'sites.filled' => 'Veuillez sélectionner au moins un site.',
			'sites.array'  => 'Le champ sites doit être un tableau.',
			'sites.in'     => 'Le site choisi est invalide.',

			// Nom
			'name.filled'   => 'Le champ nom est obligatoire.',
			'name.max'      => 'Le nom ne doit pas dépasser 120 caractères.',
		]);
		if ($validator->fails()) {
			return redirect()
				->back()
				->withErrors($validator->messages())
				->withInput();
		}

		$entite = Entite::where('uid', $request->uid);

		if ($entite->exists()) {
			$entite = $entite->first();
		} else {
			$entite = new Entite;
		}

		$entite->name = $request->name;
		$entite->uid = $request->uid;
		if($request['creation']){
			$entite->type = $request->type;
			if($request->parent_uid == 'independant'){
				$entite->parent_uid = null;
			}else{
				$entite->parent_uid = $request->parent_uid;
			}
		}

		$entite->tags = $request->tags;
		$entite->founded_year = $request->founded_year;
		$entite->email = $request->email;
		$entite->alias = $request->alias;
		$entite->visible = $request->has('visible');
		$entite->visible_public = $request->has('visible_public');
		$entite->short_description = $request->short_description;
		$entite->description = $request->description;
		$entite->color_1 = $request->color_1;
		$entite->color_2 = $request->color_2;

		if($request['creation'] || $request->has('image_logo')){
			FileService::validation_img($request->image_logo);
            if($entite->logo) FilesRegistre::find($entite->logo)->delete();
			$entite->logo = FileService::upload($request->image_logo,"logo_entites","public",["acces"=>'public']);
			FileService::transformImagePathToSquare512('public',$entite->getLogo->path);
		}
		$entite->save();
		$entite->setSites($request->sites);
		return redirect("/entite/" . $request['uid'] . "/dashboard");
	}

	public function edit(Request $request){
        $entite = AutorisationGestion::require(Permission::PROFILE_MANAGE,$request['entite_uid']);

		$sites = Site::all();
		$entites = Entite::where("type",EntiteType::Bureau->value)->get();
		$entite_types = array_map(
			fn(EntiteType $case) => $case,
			EntiteType::cases()
		);

		return view('entite.personalisation')
			->with('entite_parant_uid', $entite->parent_uid)
			->with('entite_types',$entite_types)
			->with('entites',$entites)
			->with('sites',$sites)
			->with('creation',0)
			->with('entite',$entite);
	}

    public function ordre(Request $request)
	{
		$asso_gerante = AutorisationGestion::require(Permission::ENTITY_MANAGE,$request["entite_uid"],true);
		$entite = Entite::existe($request["supp_uid"]);

        $validator = Validator::make($request->all(), [
			'ordre' => ['filled', 'numeric']
		]);

		if(!$asso_gerante || $asso_gerante->uid == $entite->parent_uid){
			$entite->display_ordre = $request["ordre"];
            $entite->save();
		}
		return redirect()->back();
	}

	public function delete(Request $request)
	{
		$asso_gerante = AutorisationGestion::require(Permission::ENTITY_MANAGE,$request["entite_uid"],true);
		$entite = Entite::existe($request["supp_uid"]);

		if(!$asso_gerante || $asso_gerante->uid == $entite->parent_uid){
			$entite->delete();
		}
		return redirect()->back();
	}


	public function index_site(Request $request)
	{
		if(!isset($request["site"])) {
            if (Auth::check()) {
                $user = Auth::user();
                if (count($user->sites)>0) {
                    return redirect('/entites/' .$user->sites->first()->id);
                }
            }
            return redirect('/entites/1');
        }
		$site = Site::where("id",$request["site"])->firstOrFail();
		$entites_independantes = $site->entites->where("parent_uid","=",null)->where("visible","=",1)
        ->filter(function ($entite) {return $entite->getEntitesDependants()->where("type","!=",EntiteType::Liste)->get()->isEmpty();});

        if (!Auth::check()) $entites_independantes = $entites_independantes->where("visible_public","=",1);
		$bureaux = Entite::where("type","=",EntiteType::Bureau->value)->orderBy("display_ordre","desc")->get();

		$clubs_comites = array();
		for ($i=count($bureaux)-1; $i >= 0; $i--) {
			$absent_du_site=true;
			foreach($bureaux[$i]->getEntitesDependants->where("type","!=",EntiteType::Liste->value) as $entity) {
				if($entity->sites->contains('id', $site->id)){
					$absent_du_site=false;
					break;
				}
			}
			if($absent_du_site){
				unset($bureaux[$i]);
			}else{
				$clubs_comites[$bureaux[$i]->uid] = $bureaux[$i]->getEntitesDependants()->where("type","!=",EntiteType::Liste->value)->whereHas('sites', function ($query) use ($site) {
					$query->where('id', $site->id);
				})->orderBy("display_ordre","desc")->where("visible","=",1);
                if (!Auth::check()) $clubs_comites[$bureaux[$i]->uid] =  $clubs_comites[$bureaux[$i]->uid]->where("visible_public","=",1);
                $clubs_comites[$bureaux[$i]->uid] = $clubs_comites[$bureaux[$i]->uid]->get();
			}
		}

		return view(
			'entite.index_site',
			[
				"site" => $site,
				"bureaux" => $bureaux,
				"clubs_comites" => $clubs_comites,
				"entites_independantes" => $entites_independantes
			]
		);
	}

	public function show(Request $request)
	{
		$entite = Entite::existe($request["entite_uid"]);
		$reseaux_sociaux = $entite->reseauxSociaux()->get();

		$mandat = $entite->mandat()->with(['user.profilePicture','user.reseauxSociaux', 'role.pole'])->get()
            ->sortByDesc(fn($m) => $m->role?->ordre)
            ->sortByDesc(fn($m) => $m->role?->pole?->ordre ?? PHP_INT_MAX)
            ->groupBy(fn($mandat) => $mandat->role?->pole?->uid ?? 'sans_pole');

		return view('entite.a_propos')
			->with('entite', $entite)
			->with('mandat', $mandat)
			->with('reseaux_sociaux', $reseaux_sociaux);
	}


	public function index_manager_entites(Request $request) //réservé aux bureaux
	{
		$asso_gerante = AutorisationGestion::require(Permission::ENTITY_MANAGE,$request["entite_uid"],true);
        $entites_dependantes=null;
        $SU=false;
    	if(is_null($asso_gerante)){
            $entites_dependantes = Entite::query();
            $SU=true;
        }else{
            $entites_dependantes = $asso_gerante->getEntitesDependants();
        }

        switch($request->query('type')){
            case "independants":
                $entites_dependantes=$entites_dependantes->where(function ($query) {
                    $query->where("type",EntiteType::Administration->value)
                        ->orWhere("type",EntiteType::Syndicat->value)
                        ->orWhere("type",EntiteType::Autre->value)
                        ->orWhere("type",EntiteType::Association->value);
                });
                break;
            case "bureau":
                $entites_dependantes=$entites_dependantes->where("type",EntiteType::Bureau->value);
                break;
            case "comite":
                $entites_dependantes=$entites_dependantes->where(function ($query) {
                    $query->where("type", EntiteType::Comite->value)
                        ->orWhere("type", EntiteType::Club->value);
                });
                break;
            case "liste":
                $entites_dependantes=$entites_dependantes->where("type",EntiteType::Liste->value);
                break;
        }

        return view(
            'entite.index_admin',
            [
                "asso_gerante" => $asso_gerante,
                "entites_dependantes" => $entites_dependantes->get(),
                "SU"=>$SU,
                "est_bureau" => !is_null($asso_gerante) ? $asso_gerante->type==EntiteType::Bureau : false
            ]
        );

	}




	public function index_site_campagane(Request $request)
	{
		if(!isset($request["site"])) {
            if (Auth::check()) {
                $user = Auth::user();
                if (count($user->sites)>0) {
                    return redirect('/campagnes/' .$user->sites->first()->id);
                }
            }
            return redirect('/campagnes/1');
        }
		$site = Site::where("id",$request["site"])->firstOrFail();

		$bureaux = Entite::orderBy("display_ordre","desc")->get();

		$clubs_comites = array();
		for ($i=count($bureaux)-1; $i >= 0; $i--) {
			$absent_du_site=true;
			foreach($bureaux[$i]->getEntitesDependants->where("type","=",EntiteType::Liste->value) as $entity) {
				if($entity->sites->contains('id', $site->id)){
					$absent_du_site=false;
					break;
				}
			}
			if($absent_du_site){
				unset($bureaux[$i]);
			}else{
				$clubs_comites[$bureaux[$i]->uid] = $bureaux[$i]->getEntitesDependants()->where("type","=",EntiteType::Liste->value)->whereHas('sites', function ($query) use ($site) {
					$query->where('id', $site->id);
				})->orderBy("display_ordre","desc")->where("visible","=",1);
                $clubs_comites[$bureaux[$i]->uid] = $clubs_comites[$bureaux[$i]->uid]->get();
			}
		}

		return view(
			'entite.index_site_campagane',
			[
				"site" => $site,
				"bureaux" => $bureaux,
				"clubs_comites" => $clubs_comites
			]
		);
	}
}
