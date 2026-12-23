@extends('layouts.auth')

@section('titre', 'Récupérer compte')

@section('intro', 'Bienvenue ! Remplissez le formulaire ci-dessous pour accéder à votre compte.')

@section('auth-content')
    <form method="POST" action="{{ route('recovery') }}">
        @csrf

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

            <x-form-errors />

            @if (session('success'))
                <div class="succes">{{ session('success') }}</div>
            @endif
        </div>

        <p>
            <a href="{{ route('login') }}" class="couleur">Mot de passe connue ?</a>
        </p>

        <button type="submit" class="bouton primaire ombre_petite btn-align-end">
            <span>ENVOYER</span>
        </button>
    </form>
@endsection
