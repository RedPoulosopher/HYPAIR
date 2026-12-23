@extends('layouts.app')

@section('titre', 'Home')

@pushonce('styles')
  @vite([
    'resources/css/espace_utilisateur/home.scss',
    'resources/css/espace_utilisateur/mes_entites.scss',
    'resources/css/components/reseau-social.scss',
    'resources/css/components/entite.scss',
    //'resources/css/entite/gestion.scss',
  ])
@endpushonce

@section('content')

<div id="main-content" class="moyen">
  <section>
    <h1>Mon profil</h1>
    <div id="profil" class="card">
      <div id="photo_profil">
        <img src="{{$user->chemin_photo_de_profil}}" alt="Votre photo de profil"/>
      </div>
      <div id="info_profil">
        <div id="ligne_top">
          <div id="user-info">
            <div id="prenoms">
              <h2>{{$user->prenom}} {{$user->nom}}</h2>
              @if ($user->pronoms != '')
                <div class="separator">•</div>
                <h3 class="pronoms">{{$user->pronoms}}</h3>
              @endif
            </div>
            @if(count($user->sites) > 0)
              <div id="promo-campus">
                <!--<p><i class="fa-solid fa-graduation-cap"></i>{{$user->promo}}</p>-->
                <p><i class="fa-solid fa-location-dot"></i>{{ ucwords(implode(', ', $user->sites->pluck('label')->toArray())) }}</p>
              </div>
            @endif
          </div>
          <a id="reglages" tabindex="1" class="icon-setting-2" title="Réglages" onclick="javascript:menu_meatballs()"></a>
          <ul id="menu_meatballs" class="ombre_grande">
              <li><a id="menu_modifier_info" tabindex="2" href="/editer_infos_profil">Modifier mes infos</a></li>
              <li><a id="menu_modifier_reseaux" tabindex="2" href="/editer_reseaux_profil">Gérer mes réseaux sociaux</a></li>
              <li><a id="menu_modifier_photo_profil" tabindex="2" href="/editer_photo_profil">Modifier ma photo de profil</a></li>
              <li><a id="menu_modifier_photo_profil" tabindex="2" href="/editer_photo_identite">Modifier ma photo identité</a></li>
              <li><a id="menu_modifier_promo_campus" tabindex="2" href="/reset_choix">Modifier mon campus</a></li>
              <li><a id="menu_modifier_carte" tabindex="2" href="/editer_carte">Syncroniser avec ma carte</a></li>
              <li><a id="menu_deconnexion" tabindex="2" href="/deconnexion">Se déconnecter</a></li>
          </ul>
        </div>

        @if($user->bio)
          <div id="bio">
            {!! nl2br(strip_tags($user->bio)) !!}
          </div>
        @endif
        @if(count($reseaux_sociaux) > 0)
          <div class="reseaux_sociaux">
            @foreach ($reseaux_sociaux as $reseau_social)
              <x-reseau-social :reseau="$reseau_social" />
            @endforeach
          </div>
        @endif
      </div>
    </div>

    <a id="bouton-notifs" class="card" onclick="autoriserNotifs(event)">
      <p><i class="fa-solid fa-bell"></i>Autoriser les notifications</p>
    </a>
  </section>

    <!--<div class="conteneur_boutons" style="margin: 0 0 30px 0">

        <a class="modif_option card" href="">
            <i class="fa-solid fa-palette"></i>Personnalisation
        </a>

        <a class="modif_option card" href="">
            <i class="fa-solid fa-globe"></i>Réseaux sociaux
        </a>

        <a class="modif_option card" href="">
            <i class="fa-solid fa-comment"></i>Posts
        </a>

        <a class="modif_option card" href="">
            <i class="fa-regular fa-calendar"></i>Évènements
        </a>
    </div>-->


  @if(count($entites_admin) > 0 || count($entites_membre) > 0 || $SU)
    <section>
      <h1>Mes entités</h1>

      @if(count($entites_admin)>0 ||$SU)
        <h2>Admin</h2>
        <div class="entites-wrapper">
            @if($SU)
                <a class="entite" href="{{ route('index_SU') }}">
                    <div class="logo ombre_petite">
                        <div class="cercle" style="border-color: #a40b0b"></div>
                        <img src="{{ Vite::Image('notifications/badge.png') }}" />
                    </div>
                    <div class="info" style="text-align:center;">
                        <p class="nom">Dashboard SU</p>
                    </div>
                </a>
            @endif

            @foreach ($entites_admin as $entite)
                <x-entite :asso="$entite" :destination="$entite->lien_gestion_relatif()" />
            @endforeach
        </div>
      @endif

      @if(count($entites_membre)>0)
        <h2>Membre</h2>
        <div class="entites-wrapper">
                @foreach ($entites_membre as $entite)
                    <x-entite :asso="$entite" :destination="$entite->lien_relatif()" />
                @endforeach
        </div>
      @endif


      @if(count($user->userCards)>0)
        <h2>Membre</h2>
        <div class="entites-wrapper">
            @foreach ($user->userCards as $userCard)
                @include("components.card_view_user", [
                    $userCard
                ])
            @endforeach
        </div>
      @endif
    </section>
  @endif

</div>

<script>

  /*meatball*/
  var ouvert = false;
  var el_menu_meatballs;
  var taille_x_menu_meatballs;
  var taille_x_meatballs;
  /*accessibilité*/
  var reglages;

  window.onload = init;

  function init() {
    /*meatball*/
    el_menu_meatballs = document.getElementById("menu_meatballs");

    /*accessibilité*/
    reglages = document.getElementById("reglages");
    reglages.addEventListener("keyup", function(event) {
      event.preventDefault();
      if (event.keyCode === 13) {//Si appuie sur Entrée
        reglages.click();
      }
    });

    window.addEventListener("keyup", function(event) {
      event.preventDefault();
      if (ouvert && event.keyCode === 27) {//Si appui sur Echap et menu ouvert
        reglages.click();
      }
    });
  };

  /*meatball*/
  function menu_meatballs(){
    if (ouvert) {
      el_menu_meatballs.style.display = "none";
      ouvert = false;
    } else {
      el_menu_meatballs.style.display = "block";
      ouvert = true
    }
  };
  //close when click outside
  document.body.addEventListener('click', (event)=>{
    if(event.target.id != "menu_meatballs" && event.target.id != "reglages"){
      el_menu_meatballs.style.display = "none";
      ouvert = false
    }
  })


  // ---------------------------- Notifications button -------------------------------- //

  var notificationsButton = document.getElementById('bouton-notifs')
  var notificationsEnabled = localStorage.getItem("notifications-authorized") == "true"

  // Only show btn if previously pressed "No" on the custom notification popup
  if(notificationsEnabled){
    notificationsButton.classList.add("hidden")
  }

  async function autoriserNotifs(event) {
    // Prevent link action
    event.preventDefault()

    // Store choice to not show popup again
    localStorage.setItem("notifications-authorized", true);

    // Hide button
    notificationsButton.classList.add("hidden")

    // Ask for notifications
    forceNotificationsPopup()
  }

</script>

@endsection
