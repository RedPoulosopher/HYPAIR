historique
@extends('layouts.app')

@section('titre', 'Impersonation')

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
            Impersonation:
        </h1>
        <div>
            <a href="{{ route('index_SU') }}" class="bouton tertiaire">Retour</a>
        </div>

        <div class="section-content">

            <h2>Liste des utilisateurs :</h2>

            @if(isset($users) > 0)

                <div class="table card">
                    <table id="index">
                        <thead>
                            <tr>
                                <th>Nom Prenom</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>
                                        <a href="{{route("impersonation.user",[$user['uid']])}}"><u>{{ $user['nom'] . " " . $user['prenom'] }}</u></a>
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
        perPage: 25,
        columns: []
    };

    new JSTable("#index", { ...datatable_options });
</script>

@endsection
