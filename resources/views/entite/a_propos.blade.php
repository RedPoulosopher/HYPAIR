@extends('layouts.app')

@section('titre', $entite->name)

@pushonce('styles')
    @vite([
        'resources/css/entite/a_propos.scss',
        'resources/css/components/entite.scss',
        'resources/css/components/reseau-social.scss',
    ])
@endpushonce
@section('content')

    <main id="main-content">
        <section>

            <h1>à propos de {{ $entite->name }}</h1>
            <div class="logo">
                <img src="{{ $entite->getLogo?->url() }}" alt="logo" />
            </div>
            @if (!is_null($entite->tags) && $entite->tags!="")
                <div class="categories">
                    @foreach (explode(',', $entite->tags) as $categorie)
                        <span>#{{ $categorie }}</span>
                    @endforeach
                </div>
            @endif
            <div class="description">
                {!! Str::markdown($entite->description ?? ($entite->short_description ?? '')) !!}
            </div>

            @if(count($reseaux_sociaux) > 0)
                <div class="reseaux_sociaux grille-enfants">
                    @foreach ($reseaux_sociaux as $reseau_social)
                        <x-reseau-social :reseau="$reseau_social" />
                    @endforeach
                </div>
            @endif

            @if(count($mandat) > 0)
                <h1 class="espace">Mandat</h1>
                <div class="membres grille-enfants">
                    @foreach ($mandat as $mandat_user)
                        <div>
                            <div class="photo centre-element" title="Voir le profil"
                                onclick="afficher_info_membre('{{ $mandat_user->user->uid }}')">
                                <div class="cercle"></div>
                                <img class="ombre_petite" src="{{ $mandat_user->user->profilePicture?->url() }}"
                                    alt="Photo de profil de {{ $mandat_user->user->prenom . ' ' . $mandat_user->user->nom }}" />
                            </div>
                            <div class="info" style="text-align:center;">
                                <span><b>{{ strtoupper($mandat_user->role->name) }}</b></span>
                                <br>
                                <span>{{ $mandat_user->user->prenom . ' ' . $mandat_user->user->nom }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                @foreach ([] as $a)
                    <div class="membres grille-enfants">
                        @foreach ($mandat as $mandat_user)
                            <div>
                                <div class="photo centre-element" title="Voir le profil"
                                    onclick="afficher_info_membre('{{ $mandat_user->user->uid }}')">
                                    <div class="cercle"></div>
                                    <img class="ombre_petite" src="{{ $mandat_user->user->profilePicture?->url() }}"
                                        alt="Photo de profil de {{ $mandat_user->user->prenom . ' ' . $mandat_user->user->nom }}" />
                                </div>
                                <div class="info" style="text-align:center;">
                                    <span>{{ $mandat_user->user->prenom . ' ' . $mandat_user->user->nom }}</span>
                                    <br>
                                    <span>{{ $mandat_user->role->name }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            @endif

            <div id="modal_info_membre">
                <span id="close_modal" class='info_bouton' onclick="fermer_info_membre()">
                    <i class="fa-solid fa-xmark fa-xl"></i>
                </span>
                <div id="profil" class="card">
                    @foreach ($mandat as $mandat_user)
                        <div id="profil_{{ $mandat_user->user->uid }}" class="profil">
                            <div class="photo_profil">
                                <img src="{{ $mandat_user->user->profilePicture?->url() }}" alt="Votre photo de profil" />
                            </div>
                            <div class="info_profil">
                                <div id="user-info" style="{{ $mandat_user->user->bio ? '' : 'align-items:center' }}">
                                    <div id="prenoms">
                                        <h2>{{ $mandat_user->user->prenom }} {{ $mandat_user->user->nom }}</h2>
                                        @if ($mandat_user->user->pronom !== '')
                                            <div class="separator">•</div>
                                            <h3 class="pronoms">{{ $mandat_user->user->pronom }}</h3>
                                        @endif
                                    </div>
                                    @if ($mandat_user->user->promo && count($mandat_user->user->campus) > 0)
                                        <div id="promo-campus">
                                            <p><i
                                                    class="fa-solid fa-graduation-cap"></i>{{ $mandat_user->user->promo }}
                                            </p>
                                            <p><i
                                                    class="fa-solid fa-location-dot"></i>{{ ucwords(implode(', ', $mandat_user->user->campus->pluck('label')->toArray())) }}
                                            </p>
                                        </div>
                                    @endif
                                </div>

                                <div class="bio">
                                    {!! nl2br(strip_tags($mandat_user->user->bio)) !!}
                                </div>
                                <div class="reseaux_sociaux_profil grille-enfants">
                                    @foreach ($mandat_user->user->reseauxSociaux as $reseau_social_user)
                                        <x-reseau-social :reseau="$reseau_social_user" />
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
@endsection

<script>
    var modal_info_membre;
    var current = null;

    window.onload = init;

    function init() {
        modal_info_membre = document.getElementById("modal_info_membre");
    };


    function afficher_info_membre(user_id) {
        modal_info_membre.style.display = "grid";
        if (current != user_id) {
            if (current != null) {
                document.getElementById("profil_" + current).style.display = "none";
            };
            current = user_id;
            document.getElementById("profil_" + user_id).style.display = "flex";
        };
    };

    function fermer_info_membre() {
        modal_info_membre.style.display = "none";
    };
</script>
