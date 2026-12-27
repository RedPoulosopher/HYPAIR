@extends('layouts.auth')

@section('titre', 'Créer un compte')

@section('intro', 'Bienvenue ! Remplissez le formulaire ci-dessous pour créer votre compte.')

@section('auth-content')
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <x-form-errors />

        <h2>Informations personnelles</h2>

        <div class="groupe card">
            <x-form-field
                label="* Nom :"
                name="nom"
                autocomplete="family-name"
                value="{{ old('nom') }}"
                required
            />

            <x-form-field
                label="* Prénom :"
                name="prenom"
                autocomplete="given-name"
                value="{{ old('prenom') }}"
                required
            />

            <x-form-field
                label="Autres prénoms :"
                name="prenoms"
                autocomplete="off"
                value="{{ old('prenoms') }}"
            />

            <x-form-field
                label="Pronoms :"
                name="pronoms"
                placeholder="Ex : il/lui, elle, iel..."
                value="{{ old('pronoms') }}"
            />

            <x-form-field
                label="* Date de naissance :"
                name="date_naissance"
                type="date"
                value="{{ old('date_naissance', $user->date_naissance?->format('Y-m-d')) }}"
                required
            />
        </div>

        <h2>Coordonnées</h2>

        <div class="groupe card">
            <x-form-field
                label="* Adresse e-mail :"
                name="email"
                type="email"
                description="Seulement email en @etu.imt-nord-europe.fr"
                autocomplete="email"
                value="{{ old('email') }}"
                required
            />

            <x-form-field
                label="Numéro de téléphone :"
                name="num_tel"
                type="tel"
                autocomplete="tel"
                value="{{ old('num_tel') }}"
            />

            <x-form-field
                label="Mon adresse :"
                name="address"
                description="écrie ta résidence et ton numéro de chambre"
                autocomplete="off"
                value="{{ old('address') }}"
            />
        </div>

        <h2>Sécurité</h2>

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

        <h2>Validation</h2>

        <div class="groupe card">
            <label class="input_groupe">
                <p class="titre">Conditions d'utilisation et confidentialité</p>

                <div>
                    <input
                        type="checkbox"
                        name="accept_cgu"
                        id="accept_cgu"
                        value="1"
                        required
                        @checked(old('accept_cgu'))
                    >

                    <span>
                        J'ai lu et j'accepte les
                        <a href="{{ route('cgu') }}" target="_blank" rel="noopener noreferrer" class="couleur">
                            conditions générales d'utilisation
                        </a>
                        et reconnais avoir pris connaissance de la
                        <a href="{{ route('confidentialite') }}" target="_blank" rel="noopener noreferrer" class="couleur">
                            politique de confidentialité
                        </a>.
                    </span>
                </div>
            </label>
        </div>

        <span>* Les champs marqués d'une astérisque sont obligatoires</span>

        <button type="submit" class="bouton primaire ombre_petite btn-align-end">
            <span>CRÉER MON COMPTE</span>
        </button>
    </form>

    <p class="form-footer">
        J'ai un compte :
        <a href="{{ route('login') }}" class="couleur">Me connecter</a>
    </p>
@endsection
