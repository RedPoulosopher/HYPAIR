@extends('layouts.app')

@section('titre', 'Membres')

@pushonce('styles')
    @vite([
        'resources/css/jstable.scss',
        'resources/css/formulaire.scss',
        'resources/css/documentation-popup.scss',
        'resources/css/membre/index_admin.scss',
    ])
@endpushonce

@section('content')

    <main id="main-content">
        <section>
            <h1><span class="icon-security-safe" title="page accessible aux administrateurs"></span> Gestion des adherants</h1>

		    <div>
                <a href="{{ route("index_card",[$entite->uid]) }}" class="bouton tertiaire" id="bouton-creer">Retour</a>
            </div>

            <div class="section-content">

                <div class="card-preview">
                    @include("components.card_view_model", [
                        $cardModel,
                        "card_username" => "Nombre de possesseurs : " . count($cardModel?->userCards)
                    ])
                </div>

                <h2>Ajouter un membre :</h2>
                <form method="POST" action="{{ route("list_users_card",[$entite->uid,$cardModel->uid]) }}">
                    @csrf
                    <div class="groupe card">
                        <label class="input_groupe">
                            <p class="titre">Nom du membre :</p>
                            <p class="description">Rentrer le nom de la personne.</p>
                            <input id="user_name" type="text" name="user_name" required class="input"
                                value="{{ old('user_name') ?? '' }}" list="users-list" autocomplete="off" />
                            <input id="user_uid" type="text" name="user_uid" required class="input"
                                value="{{ old('user_uid') ?? '' }}" autocomplete="off" style="display: none"/>
                            <datalist id="users-list">
                                @foreach($listUsers as $user)
                                    <option value="{{ $user->prenom }} {{ $user->nom }}" data-uid="{{ $user->uid }}">
                                        {{ $user->prenom . " " . $user->nom}}</option>
                                @endforeach
                            </datalist>
                        </label>
                        <div style="display:flex;justify-content: flex-end;">
                            <button type="submit" class="bouton primaire valider_role"> Ajouter</button>
                        </div>
                    </div>
                </form>
            </div>


            <div class="section-content">
                <h2>Membres actuels :</h2>
                @if (!is_null($cardModel->userCards) && count($cardModel->userCards) > 0)
                    <div class="table card">
                        <table id="index">
                            <thead>
                                <tr>
                                    <th width="20%">Prénom</th>
                                    <th>Nom</th>
                                    <th>Ajouter par</th>
                                    <th>Modifier</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cardModel->userCards as $card)
                                    <tr class="ligne_membre">
                                        <td>{{ $card->user['prenom'] }}</td>
                                        <td>{{ $card->user['nom'] }}</td>
                                        <td>{{!is_null($card->admin) ? $card->admin['nom'] . " " . $card->admin['prenom'] : "?"}}</span></td>
                                        <td class="icons">
                                            <a class="warning fa-solid fa-trash fa-lg" title="Supprimer"
                                                user_uid="{{ $card->user['uid'] }}"
                                                user_name="{{ $card->user['prenom'] . " " . $card->user['nom'] }}"
                                                onclick="demander_suppression_membre(this)">
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div id="info" class="popup">
                <div class="documentation card">
                    <div class="contenu_doc" id="contenu_doc">
                        <h2>Attention !</h2>
                        <p id="message">Vous êtes sur le point de supprimer un rôle. </p>
                    </div>

                    <div style="display:flex;">
                        <div id="gerer"></div>
                        <p class="bouton secondaire info_bouton ombre_petite" style="margin:15px;" onclick="retour()">Annuler</p>
                    </div>

                </div>
            </div>
        </section>
    </main>


    <script>
        // Affichage des droits du rôle
        document.getElementById('user_name').addEventListener('input', function () {
            const value = this.value;
            const options = document.querySelectorAll('#users-list option');
            const uidInput = document.getElementById('user_uid');

            uidInput.value = '';

            options.forEach(option => {
                if (option.value === value) {
                    uidInput.value = option.dataset.uid;
                }
            });
        });

        // Bouton suppresion
        function demander_suppression_membre(membre) {
            document.getElementById("gerer").innerHTML = `
            <form method="POST" action="{{ route("del_user_card",[$entite->uid,$cardModel->uid]) }}">
                @csrf
                <input name="user_uid" value="${membre.getAttribute('user_uid')}" style="display:none">
                <input name="type" value="supp" style="display:none">
                <button type="submit" class="bouton ombre_petite administrateur" style="margin:15px;">Valider</button>
            </form>`;
            document.getElementById("message").innerText = " Voulez-vous vraiment retirer sa carte à " + membre.getAttribute('user_name') + " ?";

            document.getElementById("info").classList.add("visible");
        }

        function retour(){
            document.getElementById("info").classList.remove("visible");
        }
    </script>
@endsection
