@extends('layouts.app')

@section('titre', 'Entités')

@pushonce('styles')
    @vite([
        'resources/css/entite/index_admin.scss',
        'resources/css/jstable.scss',
    ])
@endpushonce

@section('content')

<main id="main-content">
    <section>
        <h1>
            <span class="icon-security-safe" title="page accessible aux administrateurs"></span>
            Entites
        </h1>

        @if ($SU)
            <a href="{{ route('create_entite_SU') }}"
               class="bouton tertiaire icon-security-safe"
               id="bouton-creer">
                Créer une entite
            </a>
        @else
            <a href="{{ route('create_entite', $asso_gerante->uid) }}"
               class="bouton tertiaire icon-security-safe"
               id="bouton-creer">
                Créer une entite
            </a>
        @endif

        <div class="section-content">

            <h2>Entites actuelles :</h2>

            <div id="choix_entite">
                <a href="?" class="bouton secondaire">Tout</a>

                @if ($SU)
                    <a href="?type=independants" class="bouton secondaire">Indépendants</a>
                    <a href="?type=bureau" class="bouton secondaire">Bureaux</a>
                @endif

                @if ($est_bureau || $SU)
                    <a href="?type=comite" class="bouton secondaire">Comités & Clubs</a>
                @endif

                <a href="?type=liste" class="bouton secondaire">Listes</a>
            </div>

            @if(isset($entites_dependantes) && count($entites_dependantes) > 0)

                <div class="table card">
                    <table id="index">
                        <thead>
                            <tr>
                                <th width="35%">Nom</th>
                                <th>Sites</th>

                                @if ($SU)
                                    <th>Affilier</th>
                                @endif

                                <th>Ordre</th>
                                <th>Type</th>
                                <th width="5%">-</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($entites_dependantes as $entite)
                                <tr class="ligne_entite">

                                    <td>
                                        <a class="couleur" href="{{ $entite->lien_relatif() }}">
                                            {{ $entite->name }}
                                        </a>
                                    </td>

                                    <td class="sites">
                                        @foreach ($entite->sites()->get()->pluck('label') as $site)
                                            <span class="site">{{ $site }}</span>
                                        @endforeach
                                    </td>

                                    @if ($SU)
                                        <td>{{ $entite->getParent?->name ?? '' }}</td>
                                    @endif

                                    <td>{{ $entite->display_ordre }}</td>

                                    <td class="type">{{ $entite->type->value }}</td>

                                    <td class="meatballs"
                                        onclick="menu_meatballs(this)"
                                        data-entite-uid="{{ $entite->uid }}"
                                        data-entite-name="{{ $entite->name }}"
                                        data-ordre="{{ $entite->display_ordre }}">
                                        <div></div>
                                        <div></div>
                                        <div></div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- MENU DES TROIS PETITS POINTS --}}
                <ul id="menu_meatballs" class="ombre_grande">

                    <li>
                        <a id="menu_dashboard"
                           url="{{ route('dashboard', ['__UID__']) }}">
                            Dashboard
                        </a>
                    </li>

                    <li>
                        @if (isset($asso_gerante))
                            <a id="menu_ordre"
                                url="{{ route('ordre_entite', [
                                    'entite_uid' => $asso_gerante->uid,
                                    'supp_uid' => '__UID__'
                                ]) }}">
                                    Display priority
                            </a>
                        @else
                            <a id="menu_ordre"
                                url="{{ route('su.ordre_entite', [
                                    'supp_uid' => '__UID__'
                                ]) }}">
                                    Display priority
                            </a>
                        @endif
                    </li>

                    <li>
                        @if (isset($asso_gerante))
                            <a id="menu_supprimer"
                                url="{{ route('delete_entite', [
                                    'entite_uid' => $asso_gerante->uid,
                                    'supp_uid' => '__UID__'
                                ]) }}"
                                style="color: red;">
                                    Supprimer
                            </a>
                        @else
                            <a id="menu_supprimer"
                                url="{{ route('su.delete_entite', [
                                    'supp_uid' => '__UID__'
                                ]) }}"
                                style="color: red;">
                                    Supprimer
                            </a>
                        @endif
                    </li>

                </ul>

            @endif

            {{-- POPUP DE CONFIRMATION --}}
            <div id="info" class="popup">
                <div class="documentation card">

                    <div class="contenu_doc" id="contenu_doc">
                        <h2>Attention !</h2>

                        <p id="message">
                            Vous êtes sur le point de supprimer une entité.
                        </p>

                        <p style="font-style: italic;">
                            Cette action est irréversible.
                        </p>
                    </div>

                    <div style="display:flex;">
                        <div id="gerer"></div>

                        <p class="bouton secondaire info_bouton ombre_petite"
                           style="margin:15px;">
                            Annuler
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </section>
</main>

{{-- JSTABLE --}}
<script type="module">
    import "{{ Vite::asset('resources/js/jstable.min.js') }}"

    const datatable_options = {
        perPage: 15,
        columns: []
    };

    new JSTable("#index", { ...datatable_options });
</script>

{{-- JAVASCRIPT DU MENU --}}
<script>
    let dernier_appui = null;

    const el_menu_meatballs = document.getElementById("menu_meatballs");

    if (el_menu_meatballs) {
        el_menu_meatballs.style.display = "none";
    }

    function menu_meatballs(ceci) {

        // Fermer le menu si on reclique sur le même bouton
        if (dernier_appui === ceci) {
            el_menu_meatballs.style.display = "none";
            dernier_appui = null;
            return;
        }

        dernier_appui = ceci;

        // Récupération des informations de l'entité
        const entite_uid = ceci.dataset.entiteUid;
        const entite_name = ceci.dataset.entiteName;
        const ordre = ceci.dataset.ordre;

        // Positionnement du menu
        const rect = ceci.getBoundingClientRect();

        el_menu_meatballs.style.display = "block";
        el_menu_meatballs.style.position = "fixed";

        el_menu_meatballs.style.top = (event.clientY - el_menu_meatballs.offsetHeight)+120 + "px";
        el_menu_meatballs.style.left = rect.x - el_menu_meatballs.getBoundingClientRect().width + rect.width + "px";

        // Configuration des liens
        for (const element of el_menu_meatballs.querySelectorAll("a")) {

            const url = element.getAttribute("url");

            // Remplacement du placeholder
            const url_finale = url.replace("__UID__", entite_uid);

            // DASHBOARD
            if (element.id === "menu_dashboard") {

                element.href = url_finale;

            }

            // SUPPRESSION
            else if (element.id === "menu_supprimer") {

                element.onclick = function(e) {
                    e.preventDefault();

                    document.getElementById("gerer").innerHTML = `
                        <form method="POST" action="${url_finale}">
                            @csrf

                            <button type="submit"
                                    class="bouton ombre_petite administrateur"
                                    style="margin:15px;">
                                Valider
                            </button>
                        </form>
                    `;

                    document.getElementById("message").innerText =
                        "Voulez-vous vraiment supprimer : « "
                        + entite_name + " » ?";

                    document.getElementById("info").classList.add("visible");
                };

            }

            // MODIFICATION DE L'ORDRE
            else if (element.id === "menu_ordre") {

                element.onclick = function(e) {
                    e.preventDefault();

                    document.getElementById("gerer").innerHTML = `
                        <form method="POST" action="${url_finale}">
                            @csrf

                            <input type="number"
                                   name="ordre"
                                   step="1"
                                   style="width:60px; margin-left:20px"
                                   value="${ordre}">

                            <button type="submit"
                                    class="bouton ombre_petite administrateur"
                                    style="margin:15px;">
                                Valider
                            </button>
                        </form>
                    `;

                    document.getElementById("message").innerText =
                        "Voulez-vous changer l'ordre de « "
                        + entite_name + " » ?";

                    document.getElementById("info").classList.add("visible");
                };

            }
        }
    }

    // Fermeture de la popup
    document.querySelectorAll('.info_bouton').forEach(button => {

        button.addEventListener("click", function() {
            document.getElementById("info").classList.remove("visible");
        });

    });
</script>

@endsection
