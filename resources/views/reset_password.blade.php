@extends('layouts.vide')

@section('titre', 'Créer un compte')

@pushonce('styles')
    @vite([
        'resources/css/formulaire.scss',
    ])
@endpushonce

@section('content')

    <main id="main-content">
        <section>
            <h1>Créer un compte</h1>

            <p class="explication">
                Bienvenue ! Remplissez le formulaire ci-dessous pour créer votre compte.
            </p>

            <form method="POST" action="">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                @if ($errors->any())
                    <div class="erreurs">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                {{-- Sécurité --}}
                <h2>Mot de passe</h2>

                <div class="groupe card">
                    <label class="input_groupe">
                        <p class="titre">* Mot de passe :</p>
                        <input type="password" name="password" class="input" required
                            autocomplete="new-password"/>
                    </label>

                    <label class="input_groupe">
                        <p class="titre">* Confirmation du mot de passe :</p>
                        <input type="password" name="password_confirmation" class="input" required
                            autocomplete="new-password"/>
                    </label>
                </div>

                <span>* Les champs marqués d'une astérisque sont obligatoires</span>

                <button type="submit" class="bouton primaire ombre_petite"
                    style="float:right;">
                    <span>CHANGER MOT DE PASSE</span>
                </button>

            </form>
        </section>
    </main>

@endsection
