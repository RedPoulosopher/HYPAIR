@extends('layouts.app')

@section('titre', 'Editer le profil')

@pushonce('styles')
    @vite([
        'resources/css/formulaire.scss',
        'resources/css/espace_utilisateur/editer_infos_profil.scss',
    ])
@endpushonce

@section('content')

<main id="main-content">
    <section>
        <h1><span class="icon-user-edit"></span> Modification des infos du profil</h1>

        <form method="POST">
            @csrf

            @if ($errors->any())
                <div class="erreurs">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="groupe card">

                <h2>Informations personnelles</h2>

                <div style="display:flex; flex-wrap:wrap; column-gap:10px">

                    <label class="input_groupe" style="flex-grow:1;">
                        <p class="titre">Nom <span style="color:var(--couleur_accentuation);">*</span></p>
                        <input type="text" name="nom" class="input" required maxlength="40" value="{{ old('nom', $user->nom) }}"/>
                    </label>

                    <label class="input_groupe" style="flex-grow:1;">
                        <p class="titre">Prénom <span style="color:var(--couleur_accentuation);">*</span></p>
                        <input type="text" name="prenom" class="input" required maxlength="40" value="{{ old('prenom', $user->prenom) }}"/>
                    </label>

                    <label class="input_groupe">
                        <p class="titre">Pronoms</p>
                        <input type="text" name="pronoms" class="input" style="max-width:20ch;" maxlength="20" value="{{ old('pronoms', $user->pronoms) }}"/>
                    </label>

                    <label class="input_groupe">
                        <p class="titre">Date de naissance</p>
                        <input type="date" class="input" style="max-width:25ch; opacity:0.5;" disabled value="{{ $user->date_naissance?->format('Y-m-d') }}"/>
                        <p class="description">Cette information ne peut pas être modifiée.</p>
                    </label>

                    <label class="input_groupe" style="flex-grow:1;">
                        <p class="titre">Autres prénoms</p>
                        <input type="text" name="prenoms" class="input" maxlength="100" value="{{ old('prenoms', $user->prenoms) }}"/>
                    </label>

                </div>

                <label class="input_groupe">
                    <p class="titre">Biographie</p>
                    <p class="description">Vous n'avez pas d'idée ? Indiquez par exemple votre promotion, votre classe, vos passions, vos associations...</p>
                    <textarea name="bio" class="input" maxlength="400" rows="5">{{ old('bio', $user->bio) }}</textarea>
                </label>
            </div>

            <div class="groupe card">
                <h2>Coordonnées</h2>

                <label class="input_groupe">
                    <p class="titre">Adresse e-mail</p>
                    <p class="description">Uniquement à titre informatif, cette adresse ne peut pas être modifiée ici.</p>
                    <input type="email" class="input" style="opacity:0.5;" disabled value="{{ $user->email }}"/>
                </label>

                <label class="input_groupe">
                    <p class="titre">Numéro de téléphone</p>
                    <input type="tel" name="num_tel" class="input" maxlength="30" autocomplete="tel" value="{{ old('num_tel', $user->num_tel) }}"/>
                </label>

                <x-form-field
                    label="Mon adresse :"
                    name="address"
                    description="écrie ta résidence et ton numéro de chambre"
                    autocomplete="street-address"
                    value="{{ old('address', $user->address) }}"
                />
            </div>

            <div class="groupe card">
                <h2>Informations du compte</h2>

                <label class="input_groupe">
                    <p class="titre">Identifiant</p>
                    <p class="description">Uniquement à titre informatif, celui-ci ne peut pas être changé.</p>
                    <input type="text" class="input" style="opacity:0.5; max-width:80ch;" disabled value="{{ $user->uid }}"/>
                </label>

                <label class="input_groupe">
                    <p class="titre">Compte certifié</p>
                    <input
                        type="text"
                        class="input"
                        style="opacity:0.5; max-width:20ch;"
                        disabled
                        value="{{ $user->certifier ? 'Oui' : 'Non' }}"
                    />
                    <p class="description">Cette information est gérée par l'administration.</p>
                </label>

            </div>

            <div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:space-between; align-items:flex-start;">
                <span style="flex-grow:1; flex-basis:20ch;">
                    <span style="color:var(--couleur_accentuation);">*</span>
                    Les champs marqués d'une astérisque sont obligatoires.
                </span>

                <button type="submit" class="bouton primaire" style="margin-left:auto;">
                    MODIFIER
                </button>
            </div>

        </form>
    </section>
</main>

@endsection
