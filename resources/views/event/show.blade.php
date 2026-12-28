@extends('layouts.app')

@section('titre', $event->title)

@pushonce('styles')
    @vite(['resources/css/evenements/event.scss'])
@endpushonce

@section('content')
    <main id="main-content">
        <x-event :event="$event" />

        {{-- ACTUALITÉS --}}
        {{--@if ($event->posts->isNotEmpty())
            <section class="event-section">
                <h2>Actualités de l'évènement</h2>

                <div class="event-posts">
                    @foreach ($event->posts as $post)
                        <x-post :post="$post" :open="false" />
                    @endforeach
                </div>
            </section>
        @endif--}}
    </main>
@endsection
