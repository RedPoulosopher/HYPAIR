@extends('layouts.app')

@section('titre', 'Hebergements')

@pushonce('styles')
    @vite([
        'resources/css/contact.scss',
        'resources/css/accueil.scss',
        'resources/css/components/service.scss',
    ])
@endpushonce

@section('content')
    <main id="main-content" class="moyen">
        <section>
            <h1><a href="/debug/notifications">Hebergements par l'AIR</a></h1>
            <article class="card about-card">
                <p>L'AIR propose un service d'hébergement destiné à accompagner les projets numériques liés à la vie associative de l'école.</p>
                <p>Que se sois pour un comité, une association ou un <b>projet ouvert</b>, nous pouvons vous aider à mettre en ligne vos projets.</p>
                <p>Nous pouvons également étudier l'hébergement de projets personnels sous certaine conditions..</p>
                <p>Vous avez un projet en tête ou besoin d'un hébergement ? N'hésitez pas à nous contacter pour en discuter !</p>
            </article>
        </section>
        <section>
            <h1><a href="/debug/notifications">Nos Hebergements</a></h1>

            <div class="services-wrapper services-grid">
                <x-service nom="CAPA" destination="https://capa.imt-ne.fr/" color="#727272"
                    logo="{{ Vite::Image('hebergements/capa.png') }}" />
                <x-service nom="Art'lantique" destination="https://bda.imt-ne.fr/" color="#727272"
                    logo="{{ Vite::Image('hebergements/artlantique.webp') }}" />
                <x-service nom="Ambassadrices" destination="https://ambassadrices.imt-ne.fr/" color="#727272"
                    logo="{{ Vite::Image('hebergements/ambassadrices.jpg') }}" />
            </div>
        </section>
    </main>
@endsection
