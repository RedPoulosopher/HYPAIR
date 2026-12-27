<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\EntiteController;
use App\Http\Controllers\CalendrierController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\ControllerAccesController;
use App\Http\Controllers\ReseauSocialController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PushNotificationController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

//=========== diver ===========

Route::get('/files/{disk}/{path}', function ($disk,$path) {

    abort_unless(Auth::check(), 403);

    $file = Storage::disk($disk)->path($path);

    abort_unless(file_exists($file), 404);

    return response()->file($file);
})->where('path', '.*');

//========== hors connection ===============
Route::get('/', [PostController::class,'accuil'])->name('accueil');

Route::get('/entites/{site?}', [EntiteController::class, 'index_site']);

Route::get("/entite/{entite_uid}/",[EntiteController::class,'show']);

Route::get('/a_propos', function () {
    return view('a_propos');
});

Route::get('/hebergements', function () {
    return view('hebergements');
});

// Offline page for PWA & NOTIFICATIONS
Route::get('/offline', function () {
    return view('pwa.offline');
});
//================ identification ==================
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'loginPage')->name('login');
    Route::post('/login', 'login');
    Route::get('/login/recovery', 'recoveryPage')->name('recovery');
    Route::post('/login/recovery', 'recovery');
    Route::get('/reset_password', 'resetPasswordPage')->name('password.reset');
    Route::post('/reset_password', 'resetPassword');
    Route::get('/register', 'registerPage');
    Route::post('/register', 'register')->name('register');
    Route::get('/deconnexion', 'deconnexion');
});

Route::get('/cgu', function () {
    return response(file_get_contents(resource_path('pdf/cgu.pdf')),200,['Content-Type' => 'application/pdf; charset=UTF-8']);
})->name('cgu');
Route::get('/confidentialite', function () {
    return response(file_get_contents(resource_path('pdf/confidentialite.pdf')),200,['Content-Type' => 'application/pdf; charset=UTF-8']);
})->name('confidentialite');

Route::get('/test-verification', [LoginController::class,'verification'])->middleware('auth');
Route::get('/email/verify/{id}/{hash}', [LoginController::class,'verification_retour'])->middleware(['auth', 'signed'])->name('verification.verify');










Route::get('/choix-campus/{campus}', [UserController::class,'choix_campus']);
Route::middleware(['auth.emailverif'])->group(function () {

    //==================== users profile ====================
    Route::controller(UserController::class)->group(function () {
        Route::get('/home', 'home')->name("home");
        Route::get('/editer_carte', 'editer_carte');
        Route::post('/editer_carte', 'maj_carte');
        Route::get('/editer_photo_profil', 'editer_photo_profil');
        Route::post('/editer_photo_profil', 'maj_photo_profil');
        Route::get('/editer_infos_profil', 'editer_infos_profil');
        Route::post('/editer_infos_profil', 'maj_infos_profil');
        Route::get('/editer_photo_identite', 'editer_photo_identite');
        Route::post('/editer_photo_identite', 'maj_photo_identite');
        Route::get('/editer_reseaux_profil', [ReseauSocialController::class,"create"]);
        Route::post('/editer_reseaux_profil', [ReseauSocialController::class,"store"]);
        //
        Route::get('/reset_choix', 'reset_choix_promo_campus');
    });


    Route::get('/campagnes/{site?}', [EntiteController::class, 'index_site_campagane']);

    Route::get('/events', function(){
            return view("event.index");
    })->name("events");
    Route::get('/calendrier/{annee?}/{mois?}/{site?}', [CalendrierController::class,'calendrier_general'])->name("calendrier");

    Route::get("/{entite_uid}/entite/evenement/{event_uid}",[EventController::class,'show']);

    Route::post('/souscrire', [PushNotificationController::class, 'souscrireNotifications']);

    //admin
    Route::prefix('/admin_dashboard')->group(function(){
        Route::get('/',[UserController::class,"index_su"])->name("index_SU");

        Route::get('/impersonation',[UserController::class,"impersonation_index"])->name("impersonation.index");
        Route::get('/impersonation/{user_uid}',[UserController::class,"impersonation_user"])->name("impersonation.user");
        Route::post('/impersonation/{user_uid}',[UserController::class,"impersonation_user_update"])->name("impersonation.user.update");;
        Route::post('/impersonation',[UserController::class,"impersonation_connect"])->name("impersonation.connect");

        Route::get('/entites',[EntiteController::class,"index_manager_entites"])->name('index_manager_entites_SU');
        Route::get('/entites/create_new_entite',[EntiteController::class,"create"])->name('create_entite_SU');
        Route::post('/entites/create_new_entite',[EntiteController::class,'store']);
        Route::post('/entites/{supp_uid}/delete',[EntiteController::class,'delete'])->name('su.delete_entite');
        Route::post('/entites/{supp_uid}/ordre',[EntiteController::class,'ordre'])->name('su.ordre_entite');

        Route::get('/role_su/',[RoleController::class,"index_su"])->name('role_SU');
        Route::post('/role_su/modify',[RoleController::class,'give_su_user'])->name('modify_SU');

        Route::get('/acces',[ControllerAccesController::class,"index_su"])->name("controller-acces.index");
        Route::get('/acces/create',[ControllerAccesController::class,"create"])->name("controller-acces.create");
        Route::post('/acces/create',[ControllerAccesController::class,"store"]);
        Route::get('/acces/edit/{controller}',[ControllerAccesController::class,"edit"])->name("controller-acces.edit");
        Route::post('/acces/edit/{controller}',[ControllerAccesController::class,"update"]);
        Route::delete('/acces/delete/{controller}',[ControllerAccesController::class,"destroy"])->name("controller-acces.delete");
        Route::post("/acces/{controller}/distance",[ControllerAccesController::class, 'call_distance'])->name('controller-acces.distance');
        Route::get('/acces/{controller}/users', [ControllerAccesController::class, 'users'])->name('controller-acces.users');
        Route::post('/acces/{controller}/users', [ControllerAccesController::class, 'addUser'])->name('controller-acces.users.add');
        Route::delete('/acces/{controller}/users/{user_uid}', [ControllerAccesController::class, 'removeUser'])->name('controller-acces.users.remove');
        Route::get('/acces/{controller}/historique',[ControllerAccesController::class,"historique"])->name("controller-acces.historique");
    });

    Route::prefix('/entite/{entite_uid}/dashboard')->group(function(){
        Route::get('', [EntiteController::class,'dashboard'])->name("dashboard");

        Route::get('/personnalisation',[EntiteController::class,'edit'])->name('personnalisation');
        Route::post('/personnalisation',[EntiteController::class,'store']);

        Route::get('/entites', [EntiteController::class,'index_manager_entites'])->name('index_manager_entites');
        Route::get('/entites/create',[EntiteController::class,'create'])->name('create_entite');
        Route::post('/entites/create',[EntiteController::class,'store']);
        Route::post('/entites/{supp_uid}/delete',[EntiteController::class,'delete'])->name('delete_entite');
        Route::post('/entites/{supp_uid}/ordre',[EntiteController::class,'ordre'])->name('ordre_entite');

        Route::get('/reseau_social',[ReseauSocialController::class,'create'])->name('reseau_social_create');
        Route::post('/reseau_social',[ReseauSocialController::class,'store']);

        Route::get('/post', [PostController::class,'index_entite'])->name('index_entite_posts');
        Route::get('/post/create', [PostController::class,'create'])->name('post_create');
        Route::post('/post/create', [PostController::class,'store']);
        Route::get('/post/modifier/{post_uid}/', [PostController::class,'edit'])->name('post_edit');
        Route::post('/post/modifier/{post_uid}/', [PostController::class,'store']);
        Route::post('/post/suppression/{post_uid}/', [PostController::class,'delete'])->name('post_delete');

        Route::get('/event', [EventController::class,'show_home'])->name('event_home');
        Route::get('/event/create', [EventController::class,'create'])->name('event_create');
        Route::post('/event/create', [EventController::class,'store']);
        Route::get('/event/modifier/{event_uid}/', [EventController::class,'edit'])->name('event_edit');
        Route::post('/event/modifier/{event_uid}/', [EventController::class,'store']);
        Route::post('/event/suppression/{event_uid}/', [EventController::class,'delete'])->name('event_delete');

        Route::get('/roles', [RoleController::class,'index'])->name('index_roles');
        Route::post('/roles/user/role', [RoleController::class,'give_role_user'])->name('give_role_user');
        Route::post('/roles/user/perm', [RoleController::class,'edit_perm_user'])->name('edit_perm_user');

        Route::get('/roles/roles', [RoleController::class,'index_role'])->name('index_role');
        Route::get('/roles/roles/create', [RoleController::class,'create_role'])->name('create_role');
        Route::post('/roles/roles/create', [RoleController::class,'store_role']);
        Route::get('/roles/roles/modifier/{role_uid}', [RoleController::class,'edit_role'])->name('edit_role');
        Route::post('/roles/roles/modifier/{role_uid}', [RoleController::class,'update_role']);
        Route::post('/roles/roles/suppression/', [RoleController::class,'delete_role'])->name('delete_role');

        Route::get('/roles/poles', [RoleController::class,'index_pole'])->name('index_pole');
        Route::get('/roles/poles/create', [RoleController::class,'create_pole'])->name('create_pole');
        Route::post('/roles/poles/create', [RoleController::class,'store_pole']);
        Route::get('/roles/poles/modifier/{pole_uid}', [RoleController::class,'edit_pole'])->name('edit_pole');
        Route::post('/roles/poles/modifier/{pole_uid}', [RoleController::class,'update_pole']);
        Route::post('/roles/poles/suppression/', [RoleController::class,'delete_pole'])->name('delete_pole');

        Route::get('/adherants',[CardController::class,'index_card'])->name('index_card');
        Route::get('/adherants/create', [CardController::class,'create_card'])->name('create_card');
        Route::post('/adherants/create', [CardController::class,'store_card']);
        Route::get('/adherants/modifier/{card_uid}', [CardController::class,'edit_card'])->name('edit_card');
        Route::post('/adherants/modifier/{card_uid}', [CardController::class,'store_card']);
        Route::delete('/adherants/suppression_card/{card_uid}', [CardController::class,'delete_card'])->name('delete_card');
        Route::get('/adherants/{card_uid}', [CardController::class,'list_adherants'])->name('list_users_card');
        Route::post('/adherants/{card_uid}', [CardController::class,'list_adherants_add']);
        Route::post('/adherants/{card_uid}/delete', [CardController::class,'list_adherants_del'])->name('del_user_card');

        Route::get('/acces', [ControllerAccesController::class, 'index'])->name('entite.controller-acces.index');
        Route::get('/acces/{controller}/users', [ControllerAccesController::class, 'users'])->name('entite.controller-acces.users');
        Route::post('/acces/{controller}/users', [ControllerAccesController::class, 'addUser'])->name('entite.controller-acces.users.add');
        Route::delete('/acces/{controller}/users/{user_uid}', [ControllerAccesController::class, 'removeUser'])->name('entite.controller-acces.users.remove');
        Route::post("/acces/{controller}/distance",[ControllerAccesController::class, 'call_distance'])->name('entite.controller-acces.distance');
        Route::get('/acces/{controller}/historique',[ControllerAccesController::class,"historique"])->name("entite.controller-acces.historique");
    });

});




// ------------------------------------------------------------------------------------------------ //

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
/*


Route::get('/admin', [AuthController::class, 'admin'])->name('admin');
Route::post('/admin', [AuthController::class, 'connexion_admin']);

Route::get('/add-media', function () {
    Avancee::create()->addMedia(storage_path('images/logo_air.png')->toMediaCollection());
});

Route::get('/a-propos', function () {
    return view('a_propos');
});

Route::get('/campagnes', [EntiteController::class, 'campagnes'])->name('campagnes');

// Route::get('/', [PostController::class, 'accueil']);
// Attention à l'orthographe des campus (uid)
Route::get('/{site?}', [PostController::class, 'accueil'])->where(['site' => 'douai|lille|valenciennes|dunkerque|alençon'])->name('accueil');

Route::get('/posts/{site?}', [PostController::class, 'posts'])->where(['site' => 'douai|lille|valenciennes|dunkerque|alençon'])->name('posts');

Route::get('/entites', function () {
    // return view('entite.choix_site');
    return redirect('entites/'.Site::getFromLabel(null)->toArray()['label']);
})->name('racine');

Route::get('/entites/{site}', [EntiteController::class, 'index_site'])->where(['site' => 'douai|lille|valenciennes|dunkerque|alençon']); // liste de toutes les entités d'un site de l'école (e.g. Douai)

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'connexion')->name("connexion");
    Route::get('/deconnexion', 'deconnexion');
});

Route::get('/cookies', function () {
    return view('cookies');
});
Route::get('/rgpd', function () {
    return redirect('/air/documentation/rgpd');
});

Route::get('/contact', function () {
    return view('contact');
});

// Easter eggs
//============
Route::get('/matrix', function () {
    return view('oeufs_de_paques.matrix');
});
Route::get('/ecriture', function () {
    return view('oeufs_de_paques.ecriture');
});
Route::get('/cookies', function () {
    return view('cookies');
});

// Accéder aux erreurs
//====================
Route::get('/{erreur}', function ($erreur) {
    return abort($erreur);
})->where(['erreur' => '401|403|404|405|419|429|500|503']);

// Debug
//====================
Route::get('/debug/notifications', function () {
    return view('notifications.debug');
});

// Fenêtres contextuelles
//====================
Route::get('/fenetre_contextuelle/cookies', function () {
    return view('fenetre_contextuelle.cookies');
});
Route::get('/fenetre_contextuelle/rgpd', function () {
    return view('fenetre_contextuelle.rgpd');
});

// users profile
//====================
Route::controller(UserController::class)->group(function () {
    Route::get('/home', 'home');
    Route::get('/editer_photo_profil', 'editer_photo_profil');
    Route::post('/editer_photo_profil', 'maj_photo_profil');
    Route::get('/editer_infos_profil', 'editer_infos_profil');
    Route::post('/editer_infos_profil', 'maj_infos_profil');
    Route::get('/editer_reseaux_profil', 'editer_reseaux_profil');
    Route::post('/editer_reseaux_profil', 'enregistrer_reseaux_profil');
    Route::get('/choix-promo/{promo}', 'choix_promo');
    Route::get('/choix-campus/{campus}', 'choix_campus');
    Route::get('/reset_choix', 'reset_choix_promo_campus');
});

// les routes réservées à l'AIR
//============================
$routes_AIR = function () {
    Route::middleware('protection.autorisation:gerer_entite')->group(function () {

        Route::controller(EntiteController::class)->group(function () {
            Route::get('/entites/admin', 'index_admin');

            Route::get('/entite/nouvelle', 'create');
            Route::post('/entite/nouvelle', 'store');

            Route::get('/entite/{entite_id}/modifier/informations', 'modifier_infos')->name('air_modifier_infos');
            Route::post('/entite/{entite_id}/modifier/informations', 'maj_infos');
            Route::get('/entite/{entite_id}/modifier/description', 'modifier_description')->name('air_modifier_description');
            Route::post('/entite/{entite_id}/modifier/description', 'maj_description');
        });

        Route::controller(LogoController::class)->group(function () {
            Route::get('/entite/{entite_id}/logotype', 'modifier_logo')->name('air_modifier_logotype');
            Route::post('/entite/{entite_id}/logotype', 'maj_logo');

            Route::get('/entite/{entite_id}/couleur', 'modifier_couleur')->name('air_modifier_couleur');
            Route::post('/entite/{entite_id}/couleur', 'maj_couleur');
        });

        Route::controller(MembreController::class)->group(function () {
            Route::get('/entite/{entite_id}/{type}', 'index_admin')->where(['tRoute::get('/entite/{entite_id}/{type}', 'index_admin')->where(['type' => 'membres|abonnes'])->name('bdx_gestion_membrype' => 'membres|abonnes'])->name('air_gestion_membres');
            Route::post('/entite/{entite_id}/{type}', 'ajout_membre')->where(['type' => 'membres|abonnes']);
            Route::post('/entite/{entite_id}/{type}/suppression', 'suppression_membre')->where(['type' => 'membres|abonnes']);
        });

        Route::controller(ReseauSocialController::class)->group(function () {
            Route::get('/entite/{entite_id}/reseau_social', 'create');
            Route::post('/entite/{entite_id}/reseau_social', 'store');
            Route::delete('/entite/{entite_id}/reseau_social', 'delete');
        });
    });
};


//les routes réservées aux différents bureaux
//===========================================
$routes_bureaux = function () {
    // Route::controller(EntiteController::class)->group(function () {
        // Route::get('/entites', 'index_bureau'); //Not working
    // });

    Route::middleware('protection.autorisation:gerer_entite')->group(function () {


        Route::controller(EntiteController::class)->group(function () {
            Route::get('/entites/gestion', 'index_admin');

            Route::get('/entite/nouvelle', 'create');
            Route::post('/entite/nouvelle', 'store');

            Route::get('/entite/{entite_id}/modifier/informations', 'modifier_infos')->name('bdx_modifier_infos');
            Route::post('/entite/{entite_id}/modifier/informations', 'maj_infos');
            Route::get('/entite/{entite_id}/modifier/description', 'modifier_description')->name('bdx_modifier_description');
            Route::post('/entite/{entite_id}/modifier/description', 'maj_description');
            Route::get('/entite/{entite_id}/delete', 'delete');
        });

        Route::controller(MembreController::class)->group(function () {
            Route::get('/entite/{entite_id}/{type}', 'index_admin')->where(['type' => 'membres|abonnes'])->name('bdx_gestion_membres');
            Route::post('/entite/{entite_id}/{type}', 'ajout_membre')->where(['type' => 'membres|abonnes']);
            Route::post('/entite/{entite_id}/{type}/suppression', 'suppression_membre')->where(['type' => 'membres|abonnes']);
        });

        Route::controller(LogoController::class)->group(function () {
            Route::get('/entite/{entite_id}/logotype', 'modifier_logo')->name('bdx_modifier_logotype');
            Route::post('/entite/{entite_id}/logotype', 'maj_logo');

            Route::get('/entite/{entite_id}/couleur', 'modifier_couleur')->name('bdx_modifier_couleur');
            Route::post('/entite/{entite_id}/couleur', 'maj_couleur');
        });

    });
};


//les routes pour les entites, les clubs et les listes
//=========================================================
$routes_entites = function () {

    Route::controller(DocumentationController::class)->group(function () {
        Route::middleware('protection.autorisation:gerer_documentation')->group(function () {
            Route::get('/documentation/nouvelle', 'create');
            Route::post('/documentation/nouvelle', 'store');
            Route::get('/documentation/{documentation_id}/modifier', 'edit');
            Route::post('/documentation/{documentation_id}/modifier', 'update');
        });
        Route::get('/documentation', 'index');
        Route::get('/documentation/{slug}', 'show')->name('documentation_afficher');
    });
    Route::controller(ProjetController::class)->group(function () {
        Route::middleware('protection.autorisation:gerer_projet')->group(function () {
            Route::get('/projet/nouveau', 'create');
            Route::post('/projet/nouveau', 'store');
            Route::get('/projet/{projet_id}/modifier', 'edit');
            Route::post('/projet/{projet_id}/modifier', 'update');
        });
        Route::get('/projet', 'index');
    });

    Route::controller(AvanceeController::class)->group(function () {
        Route::middleware('protection.autorisation:gerer_projet')->group(function () {
            Route::get('/projet/{slug}/avancee/nouvelle', 'create');
            Route::post('/projet/{slug}/avancee/nouvelle', 'store');
            Route::get('/projet/{slug}/avancee/{avancee_id}/modifier', 'edit');
            Route::post('/projet/{slug}/avancee/{avancee_id}/modifier', 'update');
        });
        Route::get('/projet/{slug}', 'index')->name('projet_afficher');
        Route::get('/projet/{slug}/avancee/{slug_avancee}', 'show')->name('avancee_afficher');
    });
    Route::controller(EntiteController::class)->group(function () {
        Route::get('/', 'show')
            ->name('entite');

        Route::get('/entite/gestion', 'gestion');

        Route::middleware('protection.autorisation:gerer_entite')->group(function () {
            Route::get('/entite/informations/', 'modifier_infos');
            Route::post('/entite/informations/', 'maj_infos');

            Route::get('/entite/description/', 'modifier_description');
            Route::post('/entite/description/', 'maj_description');
        });
        // Route::get('/entite/reseaux_sociaux/', 'reseaux_sociaux');
        // Route::post('/entite/reseaux_sociaux/', 'reseaux_sociaux');

        Route::controller(EvenementController::class)->group(function () {
            Route::get('/entite/evenement', 'show_home');
            Route::post('/entite/evenement/suppression/{event_id}', 'suppression');
            Route::post('/entite/evenement/validation', 'validation');
            Route::get('/entite/evenement/formulaire', 'create');
            Route::post('/entite/evenement/formulaire', 'store');
            Route::get('/entite/evenement/modifier/{id}', 'edit');
            Route::post('/entite/evenement/modifier/{id}', 'update');
            Route::get('/entite/evenement/{slug}', 'show');
        });

        Route::controller(PostController::class)->group(function () {
            Route::get('/entite/post', 'home');
            Route::get('/entite/post/formulaire', 'create');
            Route::post('/entite/post/formulaire', 'store');
            Route::get('/entite/post/modifier/{id}', 'edit');
            Route::post('/entite/post/modifier/{id}', 'update');
            Route::post('/entite/post/suppression/{id}', 'delete');
            Route::get('/entite/post/{post_id}', 'show');
        });
    });


    Route::controller(ReseauSocialController::class)->group(function () {
        Route::middleware('protection.autorisation:gerer_reseau')->group(function () {
            Route::get('/entite/reseau_social', 'create');
            Route::post('/entite/reseau_social', 'store');
            Route::delete('/entite/reseau_social', 'delete');
        });
        // Route::get('/entite/reseaux_sociaux/', 'reseaux_sociaux');
        // Route::post('/entite/reseaux_sociaux/', 'reseaux_sociaux');
    });

    Route::controller(CalendrierController::class)->group(function () {
        Route::get('/calendrier', 'calendrier_asso');
        Route::post('/calendrier/validation', 'validation');
        Route::post('/calendrier/invalidation', 'invalidation');
        Route::post('/calendrier/suppression', 'suppression');
        Route::get('/calendrier/index_mois_json/{annee}-{mois}', 'calendrier_index_json');
    });

    Route::controller(LogoController::class)->group(function () {
        Route::get('/entite/logotype', 'modifier_logo');
        Route::post('/entite/logotype', 'maj_logo');
        Route::get('/entite/couleur', 'modifier_couleur');
        Route::post('/entite/couleur', 'maj_couleur');
    });

    Route::controller(MembreController::class)->group(function () {
        Route::get('/entite/{type}', 'index_admin')->where(['type' => 'membres|abonnes']);
        Route::post('/entite/{type}', 'ajout_membre')->where(['type' => 'membres|abonnes']);
        Route::post('/entite/{type}/suppression', 'suppression_membre')->where(['type' => 'membres|abonnes']);

    });
};

//Important !
Route::controller(CalendrierController::class)->group(function () {
    Route::get('/calendrier/{site?}', 'calendrier_general')->where(['site' => 'douai|lille|valenciennes|dunkerque|alençon']);
    Route::post('/calendrier/validation', 'validation');
    Route::post('/calendrier/invalidation', 'invalidation');
    Route::post('/calendrier/suppression', 'suppression');
    Route::get('/calendrier/index_mois_json_general/{annee}-{mois}/{site?}', 'calendrier_index_json_general')->where(['site' => 'douai|lille|valenciennes|dunkerque|alençon']);
});

Route::controller(LocalAuthController::class)->group(function () {
    Route::get('/localauth', 'index');
    Route::post('/localauth', 'connexion');
});

Route::prefix('{entite_uid}-{liste_id}') //pour les listes
    ->middleware('existence.entite:liste')
    ->group($routes_entites);

Route::prefix('{entite_uid}') //pour toutes les autres entités
    ->middleware('existence.entite:entite')
    ->group($routes_entites);

Route::prefix('{entite_uid}') //pour les bureaux
    ->middleware('existence.entite:bureau')
    ->where(['entite_uid' => '^((?!air).)*$']) #where entite_uid!='air'
    ->group($routes_bureaux);

//Les routes de l'air stockent le prefix dans la variable 'air_uid' (pour être sûr de ne pas écraser les routes identiques des bureaux)
Route::prefix('{air_uid}') //pour l'AIR
    ->where(['air_uid' => 'air'])
    ->middleware('existence.entite:air')
    ->group($routes_AIR);
*/
