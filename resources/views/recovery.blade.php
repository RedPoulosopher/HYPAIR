@extends('layouts.vide')

@section('titre', 'Récupérer compte')

@pushonce('styles')
    @vite([
        'resources/css/formulaire.scss',
    ])
@endpushonce

@section('content')

    <main id="main-content">
        <section>
            <h1>Récupérer compte</h1>

            <p class="explication">
                Bienvenue ! Remplissez le formulaire ci-dessous pour accéder à votre compte.
            </p>

            <form method="POST" action="{{ route('recovery') }}">
                @csrf

                {{-- Identification --}}
                <h2>Identification</h2>

                <div class="groupe card">
                    <label class="input_groupe">
                        <p class="titre">Adresse e-mail :</p>
                        <input
                            type="email"
                            name="email"
                            class="input"
                            required
                            autofocus
                            autocomplete="username"
                            value="{{ old('email') }}"
                        />
                    </label>


                    {{-- Messages d'erreur --}}
                    @if ($errors->any())
                        <div class="erreurs">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Message de succès --}}
                    @if (session('success'))
                        <div class="succes">
                            {{ session('success') }}
                        </div>
                    @endif
                </div>

                <p>
                    <a href="{{ route('login') }}" class="couleur">
                        Mot de passe connue ?
                    </a>
                </p>

                <button type="submit" class="bouton primaire ombre_petite"
                    style="float:right;">
                    <span>ENVOYER</span>
                </button>
            </form>

        </section>
    </main>

@endsection
