@extends('layouts.auth')

@section('titre', 'Se connecter')

@section('intro', 'Bienvenue ! Remplissez le formulaire ci-dessous pour accéder à votre compte.')

@section('auth-content')
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <x-form-errors />

        <h2>Identification</h2>

        <div class="groupe card">
            <x-form-field
                label="Adresse e-mail :"
                name="email"
                type="email"
                autocomplete="username"
                value="{{ old('email') }}"
                required
                autofocus
            />

            <x-form-field
                label="Mot de passe :"
                name="password"
                type="password"
                autocomplete="current-password"
                required
            />
        </div>

        <p>
            <a href="{{ route('recovery') }}" class="couleur">Mot de passe oublié ?</a>
        </p>

        <button type="submit" class="bouton primaire ombre_petite btn-align-end">
            <span>SE CONNECTER</span>
        </button>
    </form>

    <p class="form-footer">
        Vous n'avez pas encore de compte ?
        <a href="{{ route('register') }}" class="couleur">Créer un compte</a>
        <br>
        <a href="{{ route('accueil') }}" class="couleur">Revenir au site</a>
    </p>
@endsection
