
@extends('layouts.app')

@section('titre', 'Modifier un utilisateur')

@pushonce('styles')
    @vite([
        'resources/css/formulaire.scss',
        'resources/css/espace_utilisateur/editer_infos_profil.scss',
    ])
@endpushonce

@section('content')

<main id="main-content">
    <section>
        <h1>
            <span class="icon-security-safe" title="Page accessible aux administrateurs"></span>
            Modification d'un utilisateur
        </h1>

        <div style="margin-bottom: 25px">
            <a href="{{ route("impersonation.index") }}" class="bouton tertiaire">Retour</a>
        </div>


        <form method="POST"
              action="{{ route('impersonation.user.update', $user->uid) }}"
              enctype="multipart/form-data">

            @csrf

            @if ($errors->any())
                <div class="erreurs">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- PHOTOS --}}
            <div class="groupe card">
                <h2>Photos</h2>

                <div style="display:flex; flex-wrap:wrap; gap:30px">

                    {{-- PHOTO DE PROFIL --}}
                    <div class="input_groupe" style="flex:1; min-width:250px">
                        <p class="titre">Photo de profil</p>

                        @if ($user->profilePicture)
                            <img src="{{ $user->profilePicture?->url() }}"
                                alt="Photo de profil"
                                style="width:150px; height:150px; object-fit:cover; border-radius:50%; margin-bottom:10px">
                        @else
                            <p class="description">Aucune photo de profil.</p>
                        @endif
                    </div>

                    {{-- PHOTO D'IDENTITE --}}
                    <div class="input_groupe" style="flex:1; min-width:250px">
                        <p class="titre">Photo d'identité</p>

                        @if ($user->idPhoto)
                            <img src="{{ $user->idPhoto?->url() }}"
                                alt="Photo d'identité"
                                style="width:150px; max-height:200px; object-fit:contain; margin-bottom:10px">
                        @else
                            <p class="description">Aucune photo d'identité.</p>
                        @endif
                    </div>

                </div>
            </div>

            {{-- INFORMATIONS PERSONNELLES --}}
            <div class="groupe card">
                <h2>Informations personnelles</h2>

                <div style="display:flex; flex-wrap:wrap; gap:10px">

                    <label class="input_groupe" style="flex-grow:1">
                        <p class="titre">Nom *</p>
                        <input type="text" name="nom" class="input"
                            required maxlength="40"
                            value="{{ old('nom', $user->nom) }}">
                    </label>

                    <label class="input_groupe" style="flex-grow:1">
                        <p class="titre">Prénom *</p>
                        <input type="text" name="prenom" class="input"
                            required maxlength="40"
                            value="{{ old('prenom', $user->prenom) }}">
                    </label>

                    <label class="input_groupe">
                        <p class="titre">Pronoms</p>
                        <input type="text" name="pronoms" class="input"
                            maxlength="20"
                            value="{{ old('pronoms', $user->pronoms) }}">
                    </label>

                    <label class="input_groupe">
                        <p class="titre">Date de naissance</p>
                        <input
                            type="date"
                            name="date_naissance"
                            class="input"
                            value="{{ old('date_naissance', $user->date_naissance?->format('Y-m-d')) }}"
                        >
                    </label>

                    <label class="input_groupe" style="flex-grow:1">
                        <p class="titre">Autres prénoms</p>
                        <input type="text" name="prenoms" class="input"
                            maxlength="100"
                            value="{{ old('prenoms', $user->prenoms) }}">
                    </label>

                </div>

                <label class="input_groupe">
                    <p class="titre">Biographie</p>
                    <textarea name="bio" class="input"
                        maxlength="400" rows="5">{{ old('bio', $user->bio) }}</textarea>
                </label>
            </div>

            {{-- COORDONNEES --}}
            <div class="groupe card">
                <h2>Coordonnées</h2>

                <label class="input_groupe">
                    <p class="titre">Adresse e-mail</p>
                    <input type="email" name="email" class="input"
                        value="{{ old('email', $user->email) }}">
                </label>

                <label class="input_groupe">
                    <p class="titre">Numéro de téléphone</p>
                    <input type="tel" name="num_tel" class="input"
                        maxlength="30"
                        value="{{ old('num_tel', $user->num_tel) }}">
                </label>

                <label class="input_groupe">
                    <p class="titre">Adresse postale</p>
                    <input type="text" name="address" class="input"
                        maxlength="255"
                        value="{{ old('address', $user->address) }}">
                </label>
            </div>

            {{-- INFORMATIONS DU COMPTE --}}
            <div class="groupe card">
                <h2>Informations du compte</h2>

                <label class="input_groupe">
                    <p class="titre">Identifiant (UID)</p>
                    <input type="text" class="input" disabled
                        value="{{ $user->uid }}">
                </label>
                <input type="hidden" name="user_uid" value="{{ $user->uid }}">

                <label class="input_groupe">
                    <p class="titre">UID de la carte</p>
                    <input type="text" name="uid_carte_etu" class="input"
                        value="{{ old('uid_carte_etu', $user->uid_carte_etu) }}">
                </label>

                <label class="input_groupe">
                    <p class="titre">Compte certifié</p>
                    <select name="certifier" class="input">
                        <option value="1" @selected(old('certifier', $user->certifier) == 1)>Oui</option>
                        <option value="0" @selected(old('certifier', $user->certifier) == 0)>Non</option>
                    </select>
                </label>
            </div>

            {{-- CAMPUS --}}
            <div class="groupe card">
                <h2>Campus</h2>

                {{-- À adapter selon la relation et la structure de tes campus --}}
                @foreach ($campus as $campus_item)
                    <label style="display:flex; align-items:center; gap:10px; margin-bottom:10px">
                        <input type="checkbox"
                            name="campus[]"
                            value="{{ $campus_item->id }}"
                            @checked(
                                in_array(
                                    $campus_item->id,
                                    old('campus', $user->sites->pluck('id')->toArray())
                                )
                            )>
                        {{ $campus_item->label }}
                    </label>
                @endforeach
            </div>

            {{-- VALIDATION --}}
            <div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:space-between; align-items:center">
                <span style="flex-grow:1">
                    <span style="color:var(--couleur_accentuation)">*</span>
                    Champs obligatoires.
                </span>

                <button type="submit" class="bouton primaire">
                    ENREGISTRER LES MODIFICATIONS
                </button>
            </div>

        </form>

        <form action="{{ route('impersonation.connect') }}" method="POST">
            @csrf
            <div class="form-group" style="display: none">
                <input
                    type="text"
                    name="user_uid"
                    value="{{$user->uid}}"
                    required
                >
            </div>

            <button type="submit" class="bouton primaire">
                Se connecter
            </button>
        </form>
    </section>
</main>

@endsection
