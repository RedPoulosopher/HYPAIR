@extends('layouts.app')


@pushonce('styles')
    @vite(['resources/css/evenements/event.scss',])
@endpushonce


@section('content')
    <main id="main-content">
        <section id="section-services">
            <h1>Cette semaine</h1>
        </section>
        @php
            use App\Models\Event;
            $comingEvents = Event::comingEvents();
        @endphp

        @if (Auth::check() && count($comingEvents) > 0)
            @foreach ($comingEvents as $comingEvent)
                <x-event :event="$comingEvent" />
            @endforeach
            <a id="voir-plus" href="/calendrier" style="margin-top: 20px">Voir plus</a>
        @elseif (Auth::check())
            <p>Aucun évènement dans les 7 prochains jours</p>
        @else
            <p class="should-be-connected no-content">Vous devez être connecté pour voir les événements</p>
        @endif
    </main>
@endsection
