<?php

namespace App\Http\Controllers;

use App\Enums\Permission;
use App\Models\CardModel;
use Illuminate\Http\Request;
use App\Models\Entite;
use App\Models\FilesRegistre;
use App\Models\User;
use App\Models\UserCard;
use App\Services\AutorisationGestion;
use App\Services\FileService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CardController extends Controller
{

    public function index_card(Request $request)
    {
        AutorisationGestion::require(Permission::MEMBER_MANAGE,$request['entite_uid']);

        $entite = Entite::where('uid', $request['entite_uid'])->first();
        $cardModels = CardModel::where('entite_uid',$request['entite_uid'])->get();

        return view('adherants.index_card')->with([
            'entite' => $entite,
            'cardModels' => $cardModels
        ]);
    }

    public function create_card(Request $request)
    {
        AutorisationGestion::require(Permission::MEMBER_MANAGE,$request['entite_uid']);

        $entite = Entite::where('uid', $request['entite_uid'])->first();

        return view('adherants.create_card')->with([
            'entite' => $entite
        ]);
    }

    public function edit_card(Request $request)
    {
        AutorisationGestion::require(Permission::MEMBER_MANAGE,$request['entite_uid']);

        $entite = Entite::where('uid', $request['entite_uid'])->first();
        $carteModel = CardModel::where('uid', $request['card_uid'])->where('entite_uid', $request['entite_uid'])->firstOrFail();

        return view('adherants.create_card')->with([
            'entite' => $entite,
            'cardModel' => $carteModel
        ]);
    }

    public function store_card(Request $request)
    {
        AutorisationGestion::require(Permission::MEMBER_MANAGE, $request['entite_uid']);

        $entite = Entite::where('uid', $request['entite_uid'])->firstOrFail();

        $request->validate([
            'card_model_uid' => 'nullable|exists:cards_model,uid',
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string',
            'image_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'image_background' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'couleur1' => 'required|string|max:7',
            'couleur2' => 'required|string|max:7',
            'couleur_text1' => 'required|string|max:7',
            'couleur_text2' => 'required|string|max:7',
            'active' => 'nullable|boolean'
        ]);

        // Récupération de la carte ou création
        if ($request->filled('card_model_uid')) {
            $card = CardModel::where('uid', $request->card_model_uid)
                ->where('entite_uid', $entite->uid)
                ->firstOrFail();

            $message = 'Carte modifiée avec succès.';
        } else {
            $card = new CardModel();
            $card->entite_uid = $entite->uid;

            $message = 'Carte créée avec succès.';
        }

        // Informations de la carte
        $card->title = $request->title;
        $card->subtitle = $request->subtitle;
        $card->color_1 = $request->couleur1;
        $card->color_2 = $request->couleur2;
        $card->font_color_1 = $request->couleur_text1;
        $card->font_color_2 = $request->couleur_text2;
        $card->active = $request->boolean("active");

        // Logo
        if ($request->hasFile('image_logo')) {
            FileService::validation_img($request->image_logo);

            if($card->logo) FilesRegistre::find($card->logo)->delete();
            $card->logo = FileService::upload(
                $request->image_logo,
                "logo_cards",
                "public",
                ["acces" => 'public']
            );
        } elseif (!$card->exists) {
            $logo = $entite->getLogo;

            if ($logo) {
                $card->logo = FileService::copy(
                    $logo->uid,
                    "logo_cards",
                    "public",
                    ["acces" => 'public']
                );
            }
        }

        // Image de fond
        if ($request->hasFile('image_background')) {
            FileService::validation_img($request->image_background);

            if($card->background) FilesRegistre::find($card->background)->delete();
            $card->background = FileService::upload(
                $request->image_background,
                "background_cards",
                "public",
                ["acces" => 'public']
            );
        }elseif($request->boolean("image_background_empty")){
            if($card->background) FilesRegistre::find($card->background)->delete();
        }


        $card->save();

        return redirect()
            ->route('index_card', [$entite->uid])
            ->with('success', $message);
    }

    public function delete_card(Request $request)
    {
        AutorisationGestion::require(Permission::MEMBER_MANAGE, $request['entite_uid']);
        $entite = Entite::where('uid', $request['entite_uid'])->firstOrFail();
        $cardModel = CardModel::where('uid', $request['card_uid'])->where('entite_uid', $request['entite_uid'])->firstOrFail();
        $cardModel->delete();

        return redirect()->route("index_card",$request['entite_uid'])
            ->with('success', 'La carte a été supprimée correctement.');
    }
    public function list_adherants(Request $request){
        AutorisationGestion::require(Permission::MEMBER_MANAGE, $request['entite_uid']);
        $entite = Entite::where('uid', $request['entite_uid'])->firstOrFail();
        $cardModel = CardModel::where('uid', $request['card_uid'])->where('entite_uid', $request['entite_uid'])->firstOrFail();
		$listUsers = User::all();

        return view('adherants.list_users')->with([
            'entite' => $entite,
            'cardModel' => $cardModel,
            'listUsers' => $listUsers
        ]);
    }

    public function list_adherants_add(Request $request){
        AutorisationGestion::require(Permission::MEMBER_MANAGE, $request['entite_uid']);
        $entite = Entite::where('uid', $request['entite_uid'])->firstOrFail();
        $cardModel = CardModel::where('uid', $request['card_uid'])->where('entite_uid', $request['entite_uid'])->firstOrFail();

        $request->validate([
            'user_uid' => 'required|exists:users,uid',
        ]);

        $user = User::where('uid', $request['user_uid'])->first();
        if (!$user) {
            return back()->withErrors(["msg" => "L'uid fourni ne correspond à aucun utilisateur."]);
        }


        UserCard::firstOrCreate([
            'card_model_uid' => $cardModel->uid,
            'user_uid' => $user->uid,
            'added_by' => Auth::user()->uid
        ]);

        return back()->with('success', 'Carte attribué avec succès.');

    }

    public function list_adherants_del(Request $request){
        AutorisationGestion::require(Permission::MEMBER_MANAGE, $request['entite_uid']);

        $cardModel = CardModel::where('uid', $request['card_uid'])->where('entite_uid', $request['entite_uid'])->firstOrFail();

        $request->validate([
            'user_uid' => 'required|exists:users,uid',
        ]);

        $user = User::where('uid', $request['user_uid'])->first();
        if (!$user) {
            return back()->withErrors(["msg" => "L'uid fourni ne correspond à aucun utilisateur."]);
        }

        UserCard::where('user_uid', $user->uid)->where('card_model_uid', $cardModel->uid)->delete();

        return back()->with('success', 'Rôle supprimé avec succès.');
    }
}
