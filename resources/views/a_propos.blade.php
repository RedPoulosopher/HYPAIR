@extends('layouts.app')

@section('titre', 'Nous contacter')

@pushonce('styles')
    @vite('resources/css/contact.scss')
@endpushonce

@section('content')
    <main id="main-content" class="moyen">
        <section>
            <h1><a href="/debug/notifications">À propos de HypAIR</a></h1>
            <article class="card about-card">
                <p>HypAIR c'est LE site associatif de l'IMT Nord Europe. Tu y trouveras les infos sur chaque comité, bureau, évènement à venir...
                    Nous voulons être présents à Lille comme à Douai, et à l'avenir, on l'espère, sur tous les campus !</p>
                <p>Le développement d'HypAIR a débuté il y a 5 ans (septembre 2021), mais il reste encore beaucoup d'améliorations à apporter. Donc n'hésitez
                    pas à nous faire des retours sur votre ressenti et sur les nouveautés que vous aimeriez voir !</p>
                <p>Si vous voulez nous aider à développer le site tout au long de l'année ainsi que participer à de nombreux autres
                    projets, faites le nous savoir et rejoignez nos réseaux : <a href="/entite/air">https://hypair.imt-ne.fr/entite/air</a></p>
            </article>
        </section>

        <section>
            <h1>Nous contacter</h1>

            <div class="section-content">
                @if (Session::has('success'))
                    <p class="explication">Votre problème va être résolu ! A bientôt.</p>
                @else
                    <p class="explication">Un problème ? Une question ? L'AIR peut sûrement vous aider !</p>
                @endif

                @if (Auth::check())
                    <p id="mail">N’hésitez pas à nous contacter sur notre adresse mail pour toute demande :
                        <a href="mailto:air@etu.imt-nord-europe.fr"><em>air@etu.imt-nord-europe.fr</em></a>
                    </p>
                @else
                    <p class="should-be-connected no-content">Vous devez être connecté pour pouvoir consulter notre adresse mail.
                    </p>
                @endif
            </div>
        </section>
    </main>
@endsection
