@extends('layouts.auth')

@section('titre', 'Créer un compte')

@section('intro', 'Bienvenue ! Remplissez le formulaire ci-dessous pour créer votre compte.')

@section('auth-content')
    <form method="POST" action="">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <x-form-errors />

        <h2>Mot de passe</h2>

        <div class="groupe card">
            <x-form-field
                label="* Mot de passe :"
                name="password"
                type="password"
                autocomplete="new-password"
                required
            />

            <x-form-field
                label="* Confirmation du mot de passe :"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                required
            />
        </div>

        <span>* Les champs marqués d'une astérisque sont obligatoires</span>

        <button type="submit" class="bouton primaire ombre_petite btn-align-end">
            <span>CHANGER MOT DE PASSE</span>
        </button>
    </form>
@endsection
