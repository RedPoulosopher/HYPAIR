@extends('layouts.app')

@section('titre', 'Contrôleurs d\'accès')

@pushonce('styles')
@vite([
    'resources/css/entite/index_gestion.scss',
    'resources/css/formulaire.scss',
])
@endpushonce

@section('content')

<main id="main-content">
    <section>

        <h1>
            <span class="icon-security-safe" title="page accessible aux administrateurs"></span>
            Contrôleurs d'accès
        </h1>

        @if (session('success'))
            <p class="explication">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="erreurs">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="section-content">

            @if ($badgeuses->count() > 0)

                <div class="table card">
                    <table id="index">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th width="10%">Accès</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($badgeuses as $controller)
                                <tr class="ligne_membre">

                                    <td>{{ $controller->name }}</td>

                                    <td class="icons">
                                        <a href="{{ route('entite.controller-acces.users', [$entite->uid,$controller->id]) }}"
                                           class="fa-solid fa-users fa-lg"
                                           title="Gérer les accès">
                                        </a>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <p class="no-content">
                    Aucun contrôleur d'accès pour le moment.
                </p>

            @endif

        </div>

    </section>
</main>

@endsection
