@extends('layouts.app')

@section('titre', 'Gestion de l\'entité')

@pushonce('styles')
    @vite('resources/css/entite/gestion.scss')
@endpushonce

@section('content')

    <main id="main-content">

        @php
        use \App\Services\AutorisationGestion;
        use \App\Enums\Permission;
        @endphp

        <section>
            <h1><span class="icon-security-safe" title="page réservée aux administrateurs"></span>Gestion de l'entité</h1>
            <a class="logo" href="{{ $entite->lien_relatif() }}">
                <img src="{{ $logo_path }}" alt="logo" />
            </a>
            <div class="conteneur_boutons">
                @if (AutorisationGestion::can(Permission::PROFILE_MANAGE,$entite))
                <a class="modif_option card" href="{{ route('personnalisation',[$entite->uid]) }}">
                    <i class="fa-solid fa-palette"></i>Personnalisation
                </a>

                <a class="modif_option card" href="{{ route('reseau_social_create',[$entite->uid]) }}">
                    <i class="fa-solid fa-globe"></i>Réseaux sociaux
                </a>
                @endif

                @if (AutorisationGestion::can(Permission::POST_EVENT_MANAGE,$entite))
                <a class="modif_option card" href="{{ route('index_entite_posts',[$entite->uid]) }}">
                    <i class="fa-solid fa-comment"></i>Posts
                </a>

                <a class="modif_option card" href="{{ route('event_home',[$entite->uid]) }}">
                    <i class="fa-regular fa-calendar"></i>Évènements
                </a>
                @endif

                @if (AutorisationGestion::can(Permission::ENTITY_MANAGE,$entite) && $entite->type!=\App\Enums\EntiteType::Liste)
                <a class="modif_option card" href="{{ route('index_manager_entites',[$entite->uid]) }}">
                    <i class="fa-solid fa-crown"></i>Gérer les entités
                </a>
                @endif

                @if (AutorisationGestion::can(Permission::ACCESS_MANAGE,$entite))
                <a class="modif_option card" href="dashboard/acces">
                    <i class="fa-solid fa-key"></i>Gestion des accès
                </a>
                @endif

                @if (AutorisationGestion::can(Permission::ROLE_MANAGE,$entite))
                <a class="modif_option card" href="{{ route('index_roles',[$entite->uid]) }}">
                    <i class="fa-solid fa-user-shield"></i>Rôles & permissions
                </a>
                @endif

                @if (AutorisationGestion::can(Permission::MEMBER_MANAGE,$entite))
                <a class="modif_option card" href="dashboard/adherants">
                    <i class="fa-solid fa-users"></i>Adhérents
                </a>
                @endif

                @if (AutorisationGestion::can(Permission::GROUP_MANAGE,$entite))
                <a class="modif_option card" href="dashboard/groupes">
                    <i class="fa-solid fa-layer-group"></i>Groupes
                </a>
                @endif

                @if (AutorisationGestion::isSU() && false)
                <a class="modif_option card" href="dashboard/boutique">
                    <i class="fa-solid fa-store"></i>Boutique
                </a>

                <a class="modif_option card" href="dashboard/paiements">
                    <i class="fa-solid fa-credit-card"></i>Paiements
                </a>

                <a class="modif_option card" href="dashboard/comptabilite">
                    <i class="fa-solid fa-calculator"></i>Comptabilité
                </a>

                <a class="modif_option card" href="dashboard/votes">
                    <i class="fa-solid fa-square-poll-vertical"></i>Votes
                </a>

                <a class="modif_option card" href="dashboard/fichiers">
                    <i class="fa-solid fa-folder"></i>Fichiers
                </a>

                <a class="modif_option card" href="dashboard/photos">
                    <i class="fa-solid fa-image"></i>Photos
                </a>

                <a class="modif_option card" href="dashboard/inventaire">
                    <i class="fa-solid fa-boxes-stacked"></i>Inventaire & prêts
                </a>

                <a class="modif_option card" href="dashboard/tournois">
                    <i class="fa-solid fa-trophy"></i>Gestion des tournois
                </a>

                <a class="modif_option card" href="dashboard/campagnes">
                    <i class="fa-solid fa-bullhorn"></i>Campagnes
                </a>
                @endif
            </div>
        </section>
    </main>


@endsection
