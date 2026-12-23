{{-- Component de la barre de navigation principale (celle du haut) --}}

<nav id="navbar" class="campagnes">
    <div id="logo">
        <a href="/" id="logo-img">
            <img src="{{ Vite::Image('logo_air.png') }}" alt="Une création originale de l'AIR">
        </a>
        <a href="/" id="logo-text">
            <h1>Hyp<span>AIR</span></h1>
        </a>
    </div>

    <div id="nav-content">
        <x-toggle-theme-btn />
        <ul id="links">
            <li class="menu-button {{ request()->is('/') ? 'active' : '' }}"><a href="/">Accueil</a></li>
            @if (Auth::check() && Auth::user()->hasVerifiedEmail())
                <li class="menu-button {{ request()->is('event*') ? 'active' : '' }}"><a href="/events">Evenements</a></li>
                <li class="menu-button {{ request()->is('calendrier*') ? 'active' : '' }}"><a href="/calendrier">Calendrier</a></li>
            @endif
            <li class="menu-button {{ request()->is('entite*') ? 'active' : '' }}"><a href="/entites">Associations</a></li>

            {{-- A afficher que pendant les campagnes --}}
            <?php
                $en_campagne = \App\Models\Entite::where("type",\App\Enums\EntiteType::Liste->value)->exists();
            ?>
            @if (Auth::check() && Auth::user()->hasVerifiedEmail() && $en_campagne)
                <li class="menu-button {{ request()->is('campagnes*') ? 'active' : '' }}"><a href="/campagnes">Campagnes</a></li>
            @endif


            <li class="menu-button {{ request()->is('a_propos') ? 'active' : '' }}"><a href="/a_propos">À propos</a></li>

            @if (Auth::check())
                <li id="profile-button" class="menu-button">
                    <a href="/home">
                        <p>Profil</p>
                        <img id="photo_lien_profil" src="{{ Auth::user()->chemin_photo_de_profil }}" alt="">
                    </a>
                </li>
            @else
                <li id="connect-button" class="menu-button"><a href="/login">Se connecter</a></li>
            @endif
        </ul>
        <div id="services">
            <x-all_service />
        </div>
    </div>

    <div id="hamburger-toggle">
        <span class="line"></span>
        <span class="line"></span>
        <span class="line"></span>
    </div>

    <script>
        var menu = document.getElementById('hamburger-toggle');
        var navContent = document.getElementById('nav-content');
        var hamburgerMenuOpened = false;

        menu.onclick = () => {
            hamburgerMenuOpened = !hamburgerMenuOpened;
            menu.classList.toggle("active");
            navContent.classList.toggle("active");
        }
    </script>
</nav>
