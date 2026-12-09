{{-- resources/views/evenement/show.blade.php --}}
@extends('layouts.app')

@section('titre', $event->title)

@pushonce('styles')
    @vite(['resources/css/evenements/event.scss'])
@endpushonce

@php
    \Carbon\Carbon::setLocale('fr');
    $start = $event->started_at;
    $end = $event->ended_at;
    $accent = null ?: '#cc3345'; //$event->entite->color_1 

    // Date lisible : « samedi 14 mars 2026 » + horaires
    $multiDay = $start && $end && !$start->isSameDay((clone $end)->modify('-3 hours'));

    $isPast = ($end ?? $start)?->isPast();
    $isLive = $start && $end && now()->between($start, $end);
@endphp

@section('content')

    <main id="main-content">
        <article class="event-page groupe card" style="--event-accent: {{ $accent }};">

            {{-- BANNIÈRE --}}
            @if ($event->banner)
                <figure class="event-banner">
                    <img src="{{ $event->banner->url() }}" alt="">
                </figure>
            @endif

            {{-- TITRE --}}
            <header class="event-header">
                @if ($isLive)
                    <span class="event-status is-live">En ce moment</span>
                @elseif ($isPast)
                    <span class="event-status is-past">Terminé</span>
                @endif

                <h1 class="event-title">{{ $event->title }}</h1>

                @if ($event->tags)
                    <ul class="event-tags">
                        @foreach (explode(',', $event->tags) as $tag)
                            <li class="event-tag">{{ trim($tag) }}</li>
                        @endforeach
                    </ul>
                @endif

                {{-- ORGANISATEURS --}}
                <div class="event-organizers">
                    <a href="{{ $event->entite->lien_relatif() }}" class="event-organizer">
                        <img src="{{ $event->entite->getLogo?->url() }}" alt="Logo {{ $event->entite->nom }}">
                        <span>{{ $event->entite->name }}</span>
                    </a>

                    @if ($event->entite_collab->isNotEmpty())
                        <span class="event-collab">
                            avec {{ $event->entite_collab->pluck('name')->join(', ', ' et ') }}
                        </span>
                    @endif
                </div>
            </header>


                {{-- INFOS PRATIQUES --}}
                <div class="event-infos" aria-label="Informations pratiques">

                    @if ($start)
                        <div class="event-info">
                            <div class="event-date-badge" aria-hidden="true">
                                <span class="month">{{ $start->translatedFormat('M') }}</span>
                                <span class="day">{{ $start->format('d') }}</span>
                            </div>
                            <div>
                                <p class="event-info-label">Date</p>
                                @if ($multiDay)
                                    <p class="event-info-value">
                                        Du {{ $start->translatedFormat('j F') }}
                                        au {{ $end->translatedFormat('j F Y') }}
                                    </p>
                                    <p class="event-info-sub">
                                        {{ $start->format('H\hi') }} → {{ $end->format('H\hi') }}
                                    </p>
                                @else
                                    <p class="event-info-value">{{ $start->translatedFormat('l j F Y') }}</p>
                                    <p class="event-info-sub">
                                        {{ $start->format('H\hi') }}@if ($end) – {{ $end->format('H\hi') }}@endif
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($event->lieu)
                        <div class="event-info">
                            <i class="fa-solid fa-location-dot event-info-icon" aria-hidden="true"></i>
                            <div>
                                <p class="event-info-label">Lieu</p>
                                <p class="event-info-value">{{ $event->lieu }}</p>
                            </div>
                        </div>
                    @endif


                    @if ($event->sub_registrations)
                    <div class="event-info">
                        <i class="fa-solid fa-user-group event-info-icon" aria-hidden="true"></i>
                        <div>
                            <p class="event-info-label">Participants</p>
                            <p class="event-info-value">
                                {{ $event->participants_count }}
                                @if ($event->max_participants)
                                    / {{ $event->max_participants }}
                                @endif
                            </p>
                            @if ($event->max_participants)
                                <div class="event-progress" role="progressbar"
                                    aria-valuemin="0" aria-valuemax="{{ $event->max_participants }}"
                                    aria-valuenow="{{ $event->participants_count }}">
                                    <span style="width: {{ min(100, round($event->participants_count / $event->max_participants * 100)) }}%"></span>
                                </div>
                            @endif
                        </div>
                    </div>

                        @if (!$isPast)
                            {{-- TODO : brancher sur ta route d'inscription (POST) --}}
                            <button type="button" class="event-cta">S'inscrire</button>
                        @endif
                    @endif
                </div>

            <div class="event-layout">

                {{-- DESCRIPTION + POSTS --}}
                <div class="event-content">
                    <section class="event-section">
                        <h2>À propos</h2>
                        <div class="event-description">
                            @if ($event->description)
                                {!! Str::markdown(strip_tags($event->description), [
                                    'renderer' => ['soft_break' => "<br>\n"],
                                ]) !!}
                            @else
                                <p class="event-empty">Aucune description pour le moment.</p>
                            @endif
                        </div>
                    </section>
                </div>

            </div>
        </article>

        @if ($event->posts->isNotEmpty())
            <section class="event-section">
                <h2>Actualités de l'évènement</h2>
                <div class="event-posts">
                    @foreach ($event->posts as $post)
                        <x-post :post="$post" />
                    @endforeach
                </div>
            </section>
        @endif
    </main>
@endsection
