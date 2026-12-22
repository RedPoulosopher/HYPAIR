@extends('layouts.app')

@section('titre', 'Évènement')

@pushonce('styles')
    @vite([
        'resources/css/formulaire.scss',
        'resources/css/evenements/home-evenement.scss',
        'resources/css/documentation-popup.scss',
    ])
@endpushonce

@section('content')
    <main id="main-content">
        <section>
            <h1><span class="icon-security-safe" title="page réservée aux administrateurs"></span>Évènements</h1>
            @if (Session::has('success'))
                <p class="explication">Bienvenue sur la page concernant les évènements !</p>
            @endif
            <div class="section-content">
                @csrf
                <x-form-errors />

                <div class="create-btn-container">
                    <a href="event/create" class="bouton tertiaire ombre_petite administrateur">
                        <span><i class="fa-solid fa-plus"></i>Créer un évènement</span>
                    </a>
                </div>

                <h2>Liste des évènements :</h2>
                @if (count($evenements) != 0)
                    <div class="table card">
                        <table>
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Début</th>
                                    <th>Fin</th>
                                    <th>Lieu</th>
                                    <th>Status</th>
                                    <th>Modifier</th>
                                    <th>Supprimer</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($evenements as $evenement)
                                    <tr>
                                        <td>{{ $evenement['title'] }}</td>
                                        <td>{{ $evenement['started_at'] }}</td>
                                        <td>{{ $evenement['ended_at'] }}</td>
                                        <td>{{ $evenement['lieu'] }}</td>
                                        <td>{{ $evenement['validation_status'] }}</td>
                                        <td>
                                            <a href="event/modifier/{{ $evenement['uid'] }}" class="bouton_action edit-action">
                                                <i class="fa-solid fa-pen-to-square fa-lg"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="bouton_action warning suppression_event">
                                                <i class="fa-solid fa-trash fa-lg"></i>
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="no-content">Aucun évènement n'est prévu pour le moment</p>
                @endif


                <div id="info" class="popup">
                    <div class="documentation card">
                        <div class="contenu_doc" id="contenu_doc">
                            <h2>Attention !</h2>
                            <p id="message">Vous êtes sur le point de supprimer un évènement. </p>
                            <p class="warning-note">Cette action est irréversible.</p>
                        </div>

                        <div class="popup-actions">
                            <div id="gerer"></div>
                            <p class="bouton secondaire info_bouton ombre_petite popup-button">Annuler</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        events = {!! json_encode($evenements) !!}

        const listener_click_retour = document.querySelectorAll('.info_bouton');

        listener_click_retour.forEach((listener_click_retour, index) => {
            listener_click_retour.addEventListener("click", function() {
                refresh();

                document.getElementById("info").classList.remove("visible");
            });
        });


        listener_events(events);

        function listener_events(events) {
            const listener_click_events = document.querySelectorAll('.suppression_event');
            listener_click_events.forEach((listener_click_event, index) => {
                listener_click_event.addEventListener("click", function() {
                    afficher_informations_supplementaires(index, events);
                });
            });
        }

        function afficher_informations_supplementaires(index_event, events) {
            refresh();
            //document.getElementById('info').style.top = event.clientX + "px";
            document.getElementById("gerer").innerHTML += `
            <form method="POST" action="event/suppression/${ events[index_event]['uid']}">
                @csrf
                <button type="submit" name="uid" value=${events[index_event]['uid']} class="bouton ombre_petite administrateur popup-button">Valider</button>
            </form>`;
            document.getElementById("message").innerText += " Voulez-vous vraiment supprimer : « " + events[
                index_event]["title"] + " » ?";

            document.getElementById("info").classList.add("visible");
        }

        // Fin partie BDE

        function refresh() {
            document.getElementById("message").innerText = 'Vous êtes sur le point de supprimer un évènement.';
            document.getElementById("gerer").innerHTML = "";
        }
    </script>

@endsection
