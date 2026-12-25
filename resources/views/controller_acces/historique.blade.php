historique
@extends('layouts.app')

@section('titre', 'Entités')

@pushonce('styles')
    @vite([
        'resources/css/entite/index_admin.scss',
        'resources/css/jstable.scss',
    ])
@endpushonce

@section('content')

<main id="main-content">
    <section>
        <h1>
            <span class="icon-security-safe" title="page accessible aux administrateurs"></span>
            Historique d'accès:
        </h1>
        <div>
            @if(isset($entite))
                <a href="{{ route('entite.controller-acces.users',[$entite->uid,$controller->id]) }}" class="bouton tertiaire">Retour</a>
            @else
                <a href="{{ route('controller-acces.users',$controller->id) }}" class="bouton tertiaire">Retour</a>
            @endif
        </div>

        <div class="section-content">

            <h2>Historique de la badgeuse({{ $controller->name}}) :</h2>

            @if(isset($historique) > 0)

                <div class="table card">
                    <table id="index">
                        <thead>
                            <tr>
                                <th width="35%">User</th>
                                <th>UID/State</th>
                                <th>Début</th>
                                <th>Fin</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($historique as $entre)
                                <tr>
                                    <td>
                                        {{ $entre['user'] }}
                                    </td>
                                    <td>
                                        {{ $entre['uid'] }}
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($entre['debut'])->format('d/m/Y H:i:s') }}
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($entre['fin'])->format('d/m/Y H:i:s') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
</main>

{{-- JSTABLE --}}
<script type="module">
    import "{{ Vite::asset('resources/js/jstable.min.js') }}"

    const datatable_options = {
        perPage: 15,
        columns: []
    };

    new JSTable("#index", { ...datatable_options });
</script>

@endsection
