@extends('layouts.app')
@section('titre', 'Associations')
@pushonce('styles')
    @vite([
        'resources/css/entite/entite.scss',
        'resources/css/components/entite.scss',
    ])
@endpushonce
@section('content')
    <main id="main-content">
        <x-switch-campus :campus="$site" />
        <section>
            @if (count($bureaux) > 0)
                @foreach ($bureaux as $bureau)
                    @if (!$bureau->hidden)
                        <h1>Liste du {{ $bureau->name }}</h1>
                        {{-- Comités du bureau--}}
                        @if(count($clubs_comites[$bureau->uid]) > 0)
                            <div class="liste_comite_club">
                                @foreach ($clubs_comites[$bureau->uid] as $club_comite)
                                    <x-entite :asso="$club_comite" :destination="$club_comite->lien_relatif()" />
                                @endforeach
                            </div>
                        @endif
                    @endif
                @endforeach
            @else
                <p class="should-be-connected no-content">Pas de campagnes pour le moment.</p>
            @endif
        </section>
    </main>


    <script>
        site = window.location.pathname.split('/').pop()
        localStorage.setItem('defaut_entites_index_site', site)
    </script>
@endsection
