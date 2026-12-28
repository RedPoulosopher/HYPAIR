{{-- resources/views/calendrier/index.blade.php --}}
@extends('layouts.app')

@section('titre', 'Calendrier')

@pushonce('styles')
    @vite([
        'resources/css/evenements/calendrier.scss',
        'resources/css/documentation-popup.scss',
        'resources/css/components/switch-campus.scss',
    ])
@endpushonce

@pushonce('start-scripts')
    <script src="https://code.jquery.com/jquery-latest.min.js"></script>
@endpushonce

@section('content')
    @php
        /*
         * Le calendrier conserve le rendu et le fonctionnement JavaScript
         * du fichier 1. Les événements utilisent maintenant les champs du fichier 2.
         */
        $siteId = is_object($site) ? ($site->id ?? $site->uid ?? '') : $site;
        $entiteId = is_object($entite ?? null) ? ($entite->uid ?? $entite->id ?? '') : ($entite ?? '');
    @endphp

    <main id="main-content">
        @if (Auth::check())
            <x-switch-campus :campus="$site" />

            <div id="boutons">
                <p id="fleche-gauche" class="icon-container" role="button" tabindex="0"
                   aria-label="Mois précédent">
                    <i class="fa-solid fa-arrow-left fa-xl"></i>
                </p>

                <h1 id="date" style="text-align:center;"></h1>

                <p id="fleche-droite" class="icon-container" role="button" tabindex="0"
                   aria-label="Mois suivant">
                    <i class="fa-solid fa-arrow-right fa-xl"></i>
                </p>
            </div>

            <div id="calendrier"></div>

            {{-- Popup unique : son contenu est rempli au clic sur un événement --}}
            <div id="info" class="popup">
                <div class="petit">
                    <div class="documentation card">
                        <span id="retour" class="info_bouton" tabindex="0" role="button"
                              aria-label="Fermer">
                            <i class="fa-solid fa-xmark fa-xl"></i>
                        </span>

                        <div class="contenu_doc" id="contenu_doc">
                            <h1 id="titre"></h1>
                            <div id="description"></div>
                            <p id="organisateur"><em>Organisateur :</em> </p>
                            <p id="tags"><em>Tags :</em> </p>
                            <p id="lieu"><em>Lieu :</em> </p>
                            <p id="heure_debut"><em>Heure de début :</em> </p>
                            <p id="heure_fin"><em>Heure de fin :</em> </p>
                        </div>

                        <div id="gerer" style="display:flex;"></div>
                    </div>
                </div>
            </div>
        @else
            <p class="should-be-connected no-content">
                Vous devez être connecté pour consulter le calendrier
            </p>
        @endif
    </main>

    @if (Auth::check())
        <script>
            // Données initiales : les champs correspondent désormais au fichier 2.
            const events = @json($events ?? []);
            const evenements_prives = @json($evenements_prives ?? []);
            // Ces deux listes sont mises à jour à chaque changement de mois.
            let evenementsPublicsActuels = events;
            let evenementsPrivesActuels = evenements_prives;
            const siteId = @json($siteId);
            const entiteId = @json($entiteId);

            const elCalendrier = document.getElementById('calendrier');
            const jours = ['Lun.', 'Mar.', 'Mer.', 'Jeu.', 'Ven.', 'Sam.', 'Dim.'];
            const nomsMois = [
                'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
                'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
            ];

            const responsive = window.matchMedia('(max-width: 768px)');

            let aujourdhui = new Date();
            let mois = aujourdhui.getMonth();
            let annee = aujourdhui.getFullYear();
            const jourActuel = aujourdhui.getDate();
            const moisActuel = mois;
            const anneeActuelle = annee;
            let moisCourant = true;
            let nombreJours = 0;
            let indexJourDebut = 0;

            // Convertit les dates Laravel/ISO en dates JavaScript.
            function dateEvenement(valeur) {
                if (!valeur) return null;
                const date = new Date(valeur);
                return Number.isNaN(date.getTime()) ? null : date;
            }

            function idMois(date) {
                return date.getFullYear() * 12 + date.getMonth();
            }

            function capitalizeFirstLetter(value) {
                return String(value).charAt(0).toUpperCase() + String(value).slice(1);
            }

            function testMoisCourant() {
                moisCourant = mois === moisActuel && annee === anneeActuelle;
            }

            function afficherMoisAnnee() {
                document.getElementById('date').textContent = `${nomsMois[mois]} ${annee}`;
            }

            function creationCalendrier() {
                elCalendrier.innerHTML = '';

                if (responsive.matches) {
                    // Affichage mobile conservé : une ligne par jour.
                    for (let jour = 1; jour <= nombreJours; jour++) {
                        const nomJour = jours[(indexJourDebut + jour - 1) % 7];
                        const cellule = document.createElement('div');
                        cellule.className = 'jour card' + (moisCourant && jour === jourActuel ? ' today' : '');
                        jourDeLaSemaine =(indexJourDebut + jour - 1) % 7
                        if((jourDeLaSemaine==5 || jourDeLaSemaine==6) && !(moisCourant && jour === jourActuel)){
                            cellule.classList.add("weekend")
                        }
                        cellule.innerHTML =
                            `<div style="margin-left:10px; flex:1 1 auto;">${nomJour}<br>${jour}</div>` +
                            `<div class="num_jour" num_jour="${jour}"></div>`;
                        if (moisCourant && jour === jourActuel) cellule.id = 'today';
                        elCalendrier.appendChild(cellule);
                    }
                } else {
                    // En-têtes des jours.
                    jours.forEach(jour => {
                        const entete = document.createElement('div');
                        entete.className = 'nom_jour';
                        entete.textContent = jour;
                        elCalendrier.appendChild(entete);
                    });

                    // Cases vides avant le premier jour du mois.
                    for (let i = 0; i < indexJourDebut; i++) {
                        const cellule = document.createElement('div');
                        cellule.className = 'jour desactive';
                        elCalendrier.appendChild(cellule);
                    }

                    // Jours du mois.
                    for (let jour = 1; jour <= nombreJours; jour++) {
                        const cellule = document.createElement('div');
                        cellule.className = 'jour' + (moisCourant && jour === jourActuel ? ' today' : '');
                        cellule.setAttribute('num_jour', jour);
                        cellule.innerHTML = `<div class="num-jour">${jour}</div>`;
                        jourDeLaSemaine =(indexJourDebut + jour - 1) % 7
                        if(jourDeLaSemaine==5 || jourDeLaSemaine==6){
                            cellule.classList.add("weekend")
                        }
                        if (moisCourant && jour === jourActuel) cellule.id = 'today';
                        elCalendrier.appendChild(cellule);
                    }

                    // Cases vides après le dernier jour.
                    const casesRestantes = (7 - ((indexJourDebut + nombreJours) % 7)) % 7;
                    for (let i = 0; i < casesRestantes; i++) {
                        const cellule = document.createElement('div');
                        cellule.className = 'jour desactive';
                        elCalendrier.appendChild(cellule);
                    }
                }

                // Surlignage du jour courant.
                const today = document.getElementById('today');
                if (today) {
                    today.style.cssText =
                        'border:1px solid var(--couleur_accentuation);' +
                        'box-shadow:0 0 7px;' +
                        'background-color:rgba(127,127,127,0.30)';
                }
            }

            function remplissage() {
                nombreJours = new Date(annee, mois + 1, 0).getDate();

                // Lundi = 0, dimanche = 6, sans dépendre du fuseau horaire.
                const premierJour = new Date(Date.UTC(annee, mois, 1))
                    .toLocaleString('fr-FR', { weekday: 'short', timeZone: 'UTC' });
                const jourCourt = capitalizeFirstLetter(premierJour);
                indexJourDebut = jours.findIndex(jour => jour === jourCourt);

                // Certains navigateurs peuvent retourner une abréviation légèrement différente.
                if (indexJourDebut < 0) {
                    indexJourDebut = (new Date(annee, mois, 1).getDay() + 6) % 7;
                }

                creationCalendrier();
                afficherMoisAnnee();
            }

            function obtenirValeur(evenement, cle, defaut = '') {
                let a = evenement?.[cle] ?? defaut
                if(a==null){
                    return defaut;
                }else{
                    return a;
                }
            }

            function ajouterEvenementDansJour(jour, evenement) {
                const cellule = elCalendrier.querySelector(`[num_jour="${jour}"]`);
                if (!cellule) return;

                const uid = obtenirValeur(evenement, 'uid');
                if (!uid) return;

                const validation = obtenirValeur(evenement, 'validation_status');
                const estAnnule = validation === 'ANNULE';
                const estProposition = validation === 'PROPOSITION';
                const couleur = obtenirValeur(evenement, 'color_custom', obtenirValeur(evenement, 'color_1', '#8ecae6'));

                const element = document.createElement('div');
                element.id = `event-${uid}`;
                element.className = 'evenement' +
                    ((estAnnule || estProposition) ? ' non_valide' : '');
                element.dataset.eventUid = uid;

                if (!estProposition && !estAnnule) {
                    element.style.backgroundColor = couleur;
                }

                element.textContent = obtenirValeur(evenement, 'title', 'Événement');
                cellule.appendChild(element);
            }

            function eventDansCalendrier(listeEvenements) {
                const debutMois = new Date(annee, mois, 1);
                const finMois = new Date(annee, mois, nombreJours);

                (listeEvenements || []).forEach(evenement => {
                    const debut = dateEvenement(evenement.started_at);
                    const fin = dateEvenement(evenement.ended_at) || debut;
                    if (!debut || !fin) return;

                    // L'événement ne concerne pas le mois affiché.
                    if (idMois(debut) > idMois(finMois) || idMois(fin) < idMois(debutMois)) {
                        return;
                    }

                    const premierJour = idMois(debut) < idMois(debutMois) ? 1 : debut.getDate();
                    let dernierJour = idMois(fin) > idMois(finMois) ? nombreJours : fin.getDate();

                    // Si l'événement se termine avant 8h, il n'occupe pas ce dernier jour.
                    if (
                        fin.toDateString() !== debut.toDateString() &&
                        fin.getHours() < 8 &&
                        idMois(fin) === idMois(finMois)
                    ) {
                        dernierJour--;
                    }

                    for (let jour = premierJour; jour <= dernierJour; jour++) {
                        ajouterEvenementDansJour(jour, evenement);
                    }
                });
            }

            function afficherEvenements(listePublique, listePrivee) {
                eventDansCalendrier(listePublique);
                eventDansCalendrier(listePrivee);
                installerListenersEvenements();
            }

            function scrollToToday() {
                const today = document.getElementById('today');
                if (!today) return;

                const y = today.getBoundingClientRect().top -
                    elCalendrier.getBoundingClientRect().top - 15;

                elCalendrier.scroll({ top: y, behavior: 'smooth' });
            }

            function scrollToTop() {
                elCalendrier.scroll({ top: 0, behavior: 'smooth' });
            }

            function chargerMois() {
                remplissage();

                const url = entiteId
                    ? `/calendrier/index_mois_json/${annee}-${mois}`
                    : `/calendrier/index_mois_json_general/${annee}-${mois}/${siteId}`;

                // Les événements initiaux sont déjà présents. Pour les changements de mois,
                // on recharge les données avec les mêmes endpoints que l'ancien calendrier.
                if (window.jQuery) {
                    jQuery.ajax({
                        type: 'GET',
                        url: url,
                        success: data => {
                            evenementsPublicsActuels = data.events || [];
                            evenementsPrivesActuels = data.evenements_prives || [];
                            // Reconstruit la grille avant de placer les événements du mois reçu.
                            remplissage();
                            afficherEvenements(evenementsPublicsActuels, evenementsPrivesActuels);
                            if (moisCourant) scrollToToday();
                            else scrollToTop();
                        },
                        error: error => console.error('Erreur de chargement du calendrier :', error)
                    });
                }

                if (moisCourant) scrollToToday();
                else scrollToTop();
            }

            function trouverEvenement(uid) {
                const toutesLesDonnees = [
                    ...(evenementsPublicsActuels || []),
                    ...(evenementsPrivesActuels || [])
                ];
                return toutesLesDonnees.find(evenement => String(evenement.uid) === String(uid));
            }

            function afficherInformationsSupplementaires(evenement) {
                if (!evenement) return;

                refresh();

                document.getElementById('titre').textContent = obtenirValeur(evenement, 'title');
                document.getElementById('description').textContent =
                    obtenirValeur(evenement, 'description');

                const organisateur = obtenirValeur(
                    evenement,
                    'name',
                    obtenirValeur(evenement, 'entite_uid', '')
                );
                document.getElementById('organisateur').innerHTML =
                    '<em>Organisateur :</em> ';
                document.getElementById('organisateur').append(
                    document.createTextNode(organisateur)
                );

                const tags = obtenirValeur(evenement, 'tags');
                const tagsElement = document.getElementById('tags');
                tagsElement.style.display = tags ? 'block' : 'none';
                if (tags) {
                    tagsElement.innerHTML = '<em>Tags :</em> ';
                    tagsElement.append(document.createTextNode(
                        String(tags).split(',').map(tag => `#${tag.trim()}`).join(' ')
                    ));
                }

                const lieu = obtenirValeur(evenement, 'lieu');
                const lieuElement = document.getElementById('lieu');
                lieuElement.style.display = lieu ? 'block' : 'none';
                if (lieu) {
                    lieuElement.innerHTML = '<em>Lieu :</em> ';
                    lieuElement.append(document.createTextNode(lieu));
                }

                const debut = dateEvenement(evenement.started_at);
                const fin = dateEvenement(evenement.ended_at);

                document.getElementById('heure_debut').textContent =
                    `Heure de début : ${debut ? debut.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }) : 'Non précisée'}`;

                document.getElementById('heure_fin').textContent =
                    `Heure de fin : ${fin ? fin.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }) : 'Non précisée'}`;

                const entiteUid = obtenirValeur(evenement, 'entite_uid');
                const uid = obtenirValeur(evenement, 'uid');
                if (entiteUid && uid) {
                    const lien = document.createElement('a');
                    lien.href = `/${encodeURIComponent(entiteUid)}/entite/evenement/${encodeURIComponent(uid)}`;
                    lien.className = 'secondaire bouton bouton_action';
                    lien.style.cssText =
                        'margin-top:10px;background-color:var(--light-grey);' +
                        'color:var(--couleur_police_primaire);border:none;';
                    lien.textContent = 'Détails';
                    document.getElementById('gerer').appendChild(lien);
                }

                document.getElementById('info').classList.add('visible');
            }

            function installerListenersEvenements() {
                document.querySelectorAll('.evenement').forEach(element => {
                    // Évite d'empiler plusieurs listeners après un changement de mois.
                    if (element.dataset.listenerInstalled === '1') return;
                    element.dataset.listenerInstalled = '1';

                    element.addEventListener('click', () => {
                        const uid = element.dataset.eventUid;
                        let evenement = trouverEvenement(uid);

                        // Les données du mois courant peuvent provenir de l'appel AJAX.
                        if (!evenement) {
                            const toutesLesDonnees = [
                                ...(evenementsPublicsActuels || []),
                                ...(evenementsPrivesActuels || [])
                            ];
                            evenement = toutesLesDonnees.find(item => String(item.uid) === String(uid));
                        }

                        afficherInformationsSupplementaires(evenement);
                    });
                });
            }

            function refresh() {
                document.getElementById('gerer').innerHTML = '';
                document.getElementById('titre').textContent = '';
                document.getElementById('description').textContent = '';
                document.getElementById('organisateur').innerHTML = '<em>Organisateur :</em> ';
                document.getElementById('tags').innerHTML = '<em>Tags :</em> ';
                document.getElementById('tags').style.display = 'block';
                document.getElementById('lieu').innerHTML = '<em>Lieu :</em> ';
                document.getElementById('lieu').style.display = 'block';
                document.getElementById('heure_debut').textContent = 'Heure de début : ';
                document.getElementById('heure_fin').textContent = 'Heure de fin : ';
            }

            function changerMois(delta) {
                mois += delta;

                if (mois < 0) {
                    mois = 11;
                    annee--;
                } else if (mois > 11) {
                    mois = 0;
                    annee++;
                }

                testMoisCourant();
                chargerMois();
            }

            document.getElementById('fleche-gauche').addEventListener('click', () => changerMois(-1));
            document.getElementById('fleche-droite').addEventListener('click', () => changerMois(1));

            // Navigation clavier sur les flèches.
            ['fleche-gauche', 'fleche-droite'].forEach(id => {
                document.getElementById(id).addEventListener('keydown', event => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        changerMois(id === 'fleche-gauche' ? -1 : 1);
                    }
                });
            });

            // Fermeture de la popup.
            function fermerPopup() {
                document.getElementById('info').classList.remove('visible');
            }

            document.getElementById('retour').addEventListener('click', fermerPopup);
            document.getElementById('retour').addEventListener('keydown', event => {
                if (event.key === 'Enter' || event.key === ' ') fermerPopup();
            });

            document.getElementById('info').addEventListener('click', event => {
                if (event.target === document.getElementById('info')) fermerPopup();
            });

            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') fermerPopup();
            });

            // Recrée la grille lorsque l'on passe du format mobile au format desktop.
            if (responsive.addEventListener) {
                responsive.addEventListener('change', () => {
                    remplissage();
                    // Les événements initiaux sont réaffichés après reconstruction de la grille.
                    afficherEvenements(evenementsPublicsActuels, evenementsPrivesActuels);
                    if (moisCourant) scrollToToday();
                });
            } else {
                responsive.addListener(() => {
                    remplissage();
                    afficherEvenements(evenementsPublicsActuels, evenementsPrivesActuels);
                });
            }

            // Premier affichage : données fournies par Laravel.
            testMoisCourant();
            remplissage();
            afficherEvenements(events, evenements_prives);
            if (moisCourant) scrollToToday();
        </script>
    @endif
@endsection
