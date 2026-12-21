@extends('layouts.app')

@pushonce('styles')
    @vite([
        'resources/css/accueil.scss',
        'resources/css/components/service.scss',
        'resources/css/components/post.scss',
        'resources/css/components/switch-campus.scss',
    ])
@endPushOnce

@section('content')

    {{-- Contenu principal de la page --}}
    @if (Auth::check() && Auth::user()->hasVerifiedEmail() or !Auth::check())
        <main id="main-content">
            <section id="section-services">
                <h1>Services</h1>

                <div class="services-wrapper">
                    <x-all_service></x-all_service>
                </div>
            </section>

            <section>
                <h1>Actualités</h1>

                <div class="article-wrapper">
                    @if (Auth::check() && count($posts) > 0)
                        @foreach ($posts as $post)
                            <x-post :post="$post" />
                        @endforeach
                    @elseif (Auth::check())
                        <p class="should-be-connected no-content">Aucun post pour le moment</p>
                    @else
                        <p class="should-be-connected no-content">Vous devez être connecté pour voir les posts</p>
                    @endif

                </div>
            </section>

        </main>


        <x-sidebar/>
    @else
        <section id="section-services">
            <h1>Vérifiez votre adresse e-mail</h1>

            <div class="services-wrapper">
                <p>
                    Votre adresse e-mail n'a pas encore été vérifiée.
                    Afin de sécuriser votre compte et de profiter pleinement de nos services,
                    nous vous invitons à vérifier votre adresse e-mail en cliquant sur le lien
                    de confirmation envoyé dans votre boîte de réception.
                </p>

                <p>
                    Si vous n'avez pas reçu l'e-mail de vérification, pensez à consulter vos
                    courriers indésirables (spam) ou à demander <b><u><a href="/test-verification" >un nouvel e-mail de confirmation</a></u></b>.
                </p>
            </div>
        </section>
    @endif
@endsection
