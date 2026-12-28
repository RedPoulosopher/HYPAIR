@extends('layouts.app')

@section('titre', 'Accès du contrôleur')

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
            <h1>
                <span class="icon-security-safe" title="page accessible aux administrateurs"></span>
                Accès : {{ $controller->name }}
            </h1>
            <?php
                $dernierEtat = $controller->dernierEtat;
                $dernierReleve = $controller->dernierReleve;
                $state = $controller->dernierEtat;
                $ouverture = $state?->ouverture;
                $is_key_inside = $state?->is_key_inside;
            ?>
            @if($dernierEtat->online)
                 @if($ouverture)
                    <div class="warning rouge">
                        <span class="fa-solid fa-triangle-exclamation"></span>
                        Attention : la badgeuse n'est pas au mur.
                    </div>
                    @if (!$is_key_inside)
                        <div class="warning rouge">
                            <span class="fa-solid fa-triangle-exclamation"></span>
                            Attention : la clé est actuellement manquante.
                        </div>
                    @endif
                @elseif (!$is_key_inside)
                    @if (!is_null($controller->dernierReleve) && is_null($controller->dernierReleve?->heure_retour))
                        <div class="warning jaune">
                            <span class="fa-solid fa-triangle-exclamation"></span>
                            Attention : {{ $controller->dernierReleve?->user->nom . " " . $controller->dernierReleve?->user->prenom }} à la clé.
                        </div>
                    @else
                        <div class="warning rouge">
                            <span class="fa-solid fa-triangle-exclamation"></span>
                            Attention : la clé est volée.
                        </div>
                    @endif
                @endif
            @else
                <div class="warning rouge">
                    <span class="fa-solid fa-triangle-exclamation"></span>
                    Attention : OFFLINE.
                </div>
            @endif
            <div>
                @if(isset($entite))
                    <a href="{{ route('entite.controller-acces.index',$entite->uid) }}" class="bouton tertiaire">Retour</a>
                    <a href="{{ route('entite.controller-acces.historique',[$entite->uid,$controller->id]) }}" class="bouton tertiaire">Historique</a>
                @else
                    <a href="{{ route('controller-acces.index') }}" class="bouton tertiaire">Retour</a>
                    <a href="{{ route('controller-acces.historique',$controller->id) }}" class="bouton tertiaire">Historique</a>
                @endif
            </div>

            @if (session('success'))
                <p class="explication">{{ session('success') }}</p>
            @endif

            @if ($errors->any())
                <div class="erreurs">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="section-content">
                <h2>Ajouter un utilisateur :</h2>
                @if(isset($entite))
                    <form method="POST" action="{{ route('entite.controller-acces.users.add', [$entite,$controller]) }}">
                @else
                    <form method="POST" action="{{ route('controller-acces.users.add', $controller) }}">
                @endif
                    @csrf
                    <div class="groupe card">
                        <label class="input_groupe">
                            <p class="titre">Nom de la personne :</p>
                            <p class="description">Commencez à taper le nom puis sélectionnez dans la liste.</p>
                            <input id="user_name" type="text" name="user_name" required class="input"
                                value="{{ old('user_name') }}" list="users-list" autocomplete="off" />
                            <input id="user_uid" type="text" name="user_uid" required class="input"
                                value="{{ old('user_uid') }}" autocomplete="off" style="display: none" />
                            <datalist id="users-list">
                                @foreach ($listUsers as $user)
                                    <option value="{{ $user->prenom }} {{ $user->nom }}" data-uid="{{ $user->uid }}">
                                        {{ $user->prenom }} {{ $user->nom }}
                                    </option>
                                @endforeach
                            </datalist>
                        </label>

                        <div style="display:flex;justify-content: flex-end;">
                            <button type="submit" class="bouton primaire valider_role">AJOUTER</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="section-content">
                <h2>Faire sortir la clé à distance:</h2>
                @if(isset($entite))
                    <form method="POST" action="{{ route('entite.controller-acces.distance', [$entite,$controller]) }}">
                @else
                    <form method="POST" action="{{ route('controller-acces.distance', $controller) }}">
                @endif
                    @csrf
                    <div class="groupe card">
                        <label class="input_groupe">
                            <p class="titre">Justificatif :</p>
                            <p class="description"></p>
                            <input type="text" name="justificatif" required class="input" value="" autocomplete="off" />
                        </label>

                        <div style="display:flex;justify-content: flex-end;">
                            <button type="submit" class="bouton primaire valider_role">ACTIVER</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="section-content">
                <h2>Utilisateurs ayant accès :</h2>

                @if ($users->count() > 0)
                    <div class="table card">
                        <table id="index">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Ajouté par</th>
                                    <th width="20%">Retirer</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr class="ligne_membre">
                                        <td>{{ $user->prenom . " " . $user->nom }}</td>
                                        <?php
                                            $admin_add = App\Models\User::where("uid",$user->pivot->add_by_user)->first();
                                        ?>
                                        <td>{{ $admin_add->prenom . " " . $admin_add->nom }}</td>
                                        <td class="icons">
                                            <a class="warning fa-solid fa-trash fa-lg" title="Retirer l'accès"
                                                user_uid="{{ $user->uid }}"
                                                user_name="{{ $user->prenom . ' ' . $user->nom }}"
                                                onclick="demander_suppression_acces(this)">
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="no-content">Aucun utilisateur n'a accès à ce contrôleur.</p>
                @endif
            </div>

            <div id="info" class="popup">
                <div class="documentation card">
                    <div class="contenu_doc" id="contenu_doc">
                        <h2>Attention !</h2>
                        <p id="message">Vous êtes sur le point de retirer un accès.</p>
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
        // Remplit le champ caché avec l'uid correspondant au nom choisi
        document.getElementById('user_name').addEventListener('input', function () {
            const uidInput = document.getElementById('user_uid');
            uidInput.value = '';

            document.querySelectorAll('#users-list option').forEach(option => {
                if (option.value === this.value) {
                    uidInput.value = option.dataset.uid;
                }
            });
        });

        // Popup de confirmation pour retirer un accès
        function demander_suppression_acces(el) {
            @php
                $removeUrl = isset($entite)
                    ? route('entite.controller-acces.users.remove', [$entite, $controller, '__UID__'])
                    : route('controller-acces.users.remove', [$controller, '__UID__']);
            @endphp

            const baseUrl = @json($removeUrl);
            const action = baseUrl.replace('__UID__', encodeURIComponent(el.getAttribute('user_uid')));


            document.getElementById("gerer").innerHTML = `
            <form method="POST" action="${action}">
                @csrf
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="bouton ombre_petite administrateur" style="margin:15px;">Valider</button>
            </form>`;

            document.getElementById("message").innerText =
                "Voulez-vous vraiment retirer l'accès à " + el.getAttribute('user_name') + " ?";

            document.getElementById("info").classList.add("visible");
        }

        function retour() {
            document.getElementById("info").classList.remove("visible");
        }
    </script>
@endsection
