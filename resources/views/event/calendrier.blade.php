@extends('layouts.app')

@section('titre', 'Calendrier')

@pushonce('styles')
    @vite([
        'resources/css/evenements/calendrier.scss',
        'resources/css/documentation-popup.scss',
        'resources/css/components/switch-campus.scss',
    ])
@endpushonce

@section('content')
    @php
        use Carbon\Carbon;
        // Fusion des événements publics et privés
        $evenements = collect($events ?? [])
            ->concat($evenements_prives ?? []);
        $dateDebut = $date->copy()->startOfMonth();
        $dateFin = $date->copy()->endOfMonth();
        // Nombre de jours dans le mois
        $nombreJours = $date->daysInMonth;
        // Premier jour de la semaine (Lundi = 0)
        $jourDebut = $dateDebut->dayOfWeekIso - 1;
        // Navigation
        $moisPrecedent = $date->copy()->subMonth();
        $moisSuivant = $date->copy()->addMonth();
        $nomsJours = ['Lun.', 'Mar.', 'Mer.', 'Jeu.', 'Ven.', 'Sam.', 'Dim.'];
        $nomsMois = [
            1 => 'Janvier',
            2 => 'Février',
            3 => 'Mars',
            4 => 'Avril',
            5 => 'Mai',
            6 => 'Juin',
            7 => 'Juillet',
            8 => 'Août',
            9 => 'Septembre',
            10 => 'Octobre',
            11 => 'Novembre',
            12 => 'Décembre',
        ];
        // Préparation des événements par jour
        $evenementsParJour = [];
        foreach ($evenements as $evenement) {
            $debut = Carbon::parse($evenement['started_at']);
            $fin = Carbon::parse($evenement['ended_at']);
            // Limiter l'affichage à la période du mois
            $debutAffichage = $debut->copy()->max($dateDebut);
            $finAffichage = $fin->copy()->min($dateFin);
            if ($debutAffichage->gt($finAffichage)) {
                continue;
            }
            // Si l'événement termine avant 8h, ne pas afficher ce jour-là
            if (
                !$finAffichage->isSameDay($debutAffichage)
                && $fin->hour < 8
                && $fin->isSameDay($finAffichage)
            ) {
                $finAffichage->subDay();
            }
            for (
                $jour = $debutAffichage->copy()->startOfDay();
                $jour->lte($finAffichage);
                $jour->addDay()
            ) {
                $evenementsParJour[$jour->day][] = $evenement;
            }
        }
    @endphp
    <main id="main-content">
        @if (Auth::check())
            <x-switch-campus :campus="$site" />
            <div id="boutons">
                <a id="fleche-gauche"
                   class="icon-container"
                   href="{{ route("calendrier",[
                       'site' => $site->id,
                       'mois' => $moisPrecedent->month,
                       'annee' => $moisPrecedent->year
                   ]) }}">
                    <i class="fa-solid fa-arrow-left fa-xl"></i>
                </a>
                <h1 id="date">
                    {{ $nomsMois[$mois] }} {{ $annee }}
                </h1>
                <a id="fleche-droite"
                   class="icon-container"
                   href="{{ route("calendrier",[
                       'site' => $site->id,
                       'mois' => $moisSuivant->month,
                       'annee' => $moisSuivant->year
                   ]) }}">
                    <i class="fa-solid fa-arrow-right fa-xl"></i>
                </a>
            </div>
            <div id="calendrier">
                {{-- En-têtes des jours --}}
                @foreach ($nomsJours as $jour)
                    <div class="nom_jour">
                        {{ $jour }}
                    </div>
                @endforeach
                {{-- Cases vides avant le premier jour --}}
                @for ($i = 0; $i < $jourDebut; $i++)
                    <div class="jour desactive"></div>
                @endfor
                {{-- Jours du mois --}}
                @for ($jour = 1; $jour <= $nombreJours; $jour++)
                    @php
                        $estAujourdhui =
                            $jour === now()->day
                            && $mois === now()->month
                            && $annee === now()->year;
                    @endphp
                    <div
                        class="jour {{ $estAujourdhui ? 'today' : '' }}"
                        num_jour="{{ $jour }}"
                        @if ($estAujourdhui)
                            id="today"
                        @endif
                    >
                        <div class="num-jour">
                            {{ $jour }}
                        </div>
                        {{-- Événements du jour --}}
                        @foreach ($evenementsParJour[$jour] ?? [] as $evenement)
                            @php
                                $couleur = $evenement['color_1'] ?? '#8ecae6';
                                $nonValide = $evenement['validation_status']=='ANNULE';
                                $proposition = $evenement['validation_status']=='PROPOSITION';
                                $uidPopup = 'popup-' . $evenement['uid'];
                            @endphp
                            <div
                                id="{{ $evenement['uid'] }}"
                                class="evenement {{ $nonValide || $proposition ? 'non_valide' : '' }}"
                                style="
                                @unless($proposition)
                                    background-color: {{ $couleur }}
                                @endunless
                                "
                                data-popup="{{ $uidPopup }}"
                                >
                                {{ $evenement['title'] }}
                            </div>
                        @endforeach
                    </div>
                @endfor
                {{-- Cases vides après le dernier jour --}}
                @php
                    $casesRestantes = (7 - (($jourDebut + $nombreJours) % 7)) % 7;
                @endphp
                @for ($i = 0; $i < $casesRestantes; $i++)
                    <div class="jour desactive"></div>
                @endfor
            </div>
            {{-- POPUPS --}}
            @foreach ($evenements as $evenement)
                @php
                    $uidPopup = 'popup-' . $evenement['uid'];
                @endphp
                <div
                    id="{{ $uidPopup }}"
                    class="popup"
                >
                    <div class="petit">
                        <div class="documentation card">
                            <span class="info_bouton" tabindex="0" role="button">
                                <i class="fa-solid fa-xmark fa-xl"></i>
                            </span>
                            <div class="contenu_doc">
                                <h1>
                                    {{ $evenement['title'] }}
                                </h1>
                                <p>
                                    <em>Organisateur :</em>
                                    {{ $evenement['name'] ?? $evenement['entite_uid'] ?? '' }}
                                    @if ($evenement->entite_collab->isNotEmpty())
                                            avec {{ $evenement->entite_collab->pluck('name')->join(', ', ' et ') }}
                                    @endif
                                </p>
                                <p>
                                    <em>Tags :</em>
                                     @if ($evenement->tags)
                                        @foreach (explode(',', $evenement->tags) as $tag)
                                            #{{ trim($tag) }}
                                        @endforeach
                                    @endif
                                </p>
                                @if (!empty($evenement['lieu']))
                                    <p>
                                        <em>Lieu :</em>
                                        {{ $evenement['lieu'] }}
                                    </p>
                                @endif
                                <p>
                                    <em>Heure de début :</em>
                                    {{ Carbon::parse($evenement['started_at'])->format('H:i') }}
                                </p>
                                <p>
                                    <em>Heure de fin :</em>
                                    {{ Carbon::parse($evenement['ended_at'])->format('H:i') }}
                                </p>
                            </div>
                            <div id="gerer" class="popup-actions">
                                <a
                                    href="/{{ $evenement['entite_uid'] }}/entite/evenement/{{ $evenement['uid'] }}"
                                    class="secondaire bouton bouton_action details-button"
                                >
                                    Détails
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <p class="should-be-connected no-content">
                Vous devez être connecté pour consulter le calendrier
            </p>
        @endif
    </main>
    <script>
        // Gestion des popups uniquement
        document.addEventListener('DOMContentLoaded', function () {
            // Ouverture des popups
            document.querySelectorAll('.evenement').forEach(evenement => {
                evenement.addEventListener('click', function () {
                    const popupId = this.dataset.popup;
                    const popup = document.getElementById(popupId);
                    if (popup) {
                        popup.classList.add('visible');
                    }
                });
            });
            // Fermeture des popups
            document.querySelectorAll('.info_bouton').forEach(bouton => {
                bouton.addEventListener('click', function () {
                    const popup = this.closest('.popup');
                    if (popup) {
                        popup.classList.remove('visible');
                    }
                });
            });
            // Fermeture en cliquant à l'extérieur
            document.querySelectorAll('.popup').forEach(popup => {
                popup.addEventListener('click', function (event) {
                    if (event.target === this) {
                        this.classList.remove('visible');
                    }
                });
            });
            // Fermeture avec Echap
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    document.querySelectorAll('.popup.visible').forEach(popup => {
                        popup.classList.remove('visible');
                    });
                }
            });
        });
    </script>
@endsection

