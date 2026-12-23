@extends('layouts.app')

@section('titre', 'Associer une carte NFC')

@pushonce('styles')
    @vite([
        'resources/css/formulaire.scss',
        'resources/css/espace_utilisateur/associer_carte_nfc.scss',
    ])
@endpushonce

@section('content')

<main id="main-content">
    <section>
        <h1><span class="icon-nfc"></span> Association d'une carte NFC</h1>

        <p>
            Scannez la carte NFC de l'étudiant pour récupérer automatiquement
            son identifiant et l'associer à son compte.
        </p>

        <form method="POST" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div class="erreurs">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="groupe card">

                <label class="input_groupe">
                    <p class="titre">
                        UID de la carte NFC
                        <span style="color:var(--couleur_accentuation);">*</span>
                    </p>

                    <p class="description">
                        Scannez votre carte NFC pour récupérer automatiquement son UID.
                    </p>

                    <input
                        type="text"
                        name="uid_carte"
                        id="uid_carte"
                        class="input"
                        placeholder="En attente d'un scan..."
                        required
                        autocomplete="off"
                        value="{{ old('uid_carte') }}"
                    />
                </label>

                <div id="statut_scan" class="statut_scan" aria-live="polite">
                    <span class="icon-info-circle"></span>
                    En attente du scan de la carte.
                </div>

                <button
                    type="button"
                    id="bouton_scan"
                    class="bouton secondaire"
                    style="width:100%;"
                >
                    <span class="icon-nfc"></span>
                    SCANNER UNE CARTE NFC
                </button>

                <p class="description">
                    Vous pouvez également saisir manuellement l'UID si vous
                    disposez d'un lecteur NFC compatible.
                </p>

            </div>

            <div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:space-between; align-items:center;">

                <span style="flex-grow:1;">
                    <span style="color:var(--couleur_accentuation);">*</span>
                    Champ obligatoire
                </span>

                <button
                    type="submit"
                    name="action"
                    value="supp"
                    class="bouton secondaire"
                    style="margin-left:auto;"
                    formnovalidate
                >
                    <span class="icon-trash"></span>
                    DÉSYNCHRONISER MA CARTE
                </button>

                <button
                    type="submit"
                    class="bouton primaire"
                    style="margin-left:auto;"
                >
                    ASSOCIER LA CARTE
                </button>

            </div>
        </form>
    </section>
</main>

<script>
    const boutonScan = document.getElementById('bouton_scan');
    const champUid = document.getElementById('uid_carte');
    const statutScan = document.getElementById('statut_scan');

    boutonScan.addEventListener('click', async () => {

        if (!('NDEFReader' in window)) {
            statutScan.innerHTML =
                '<span class="icon-exclamation-circle"></span> ' +
                'La lecture NFC n\'est pas prise en charge par ce navigateur. ' +
                'Vous pouvez saisir l\'UID manuellement.';

            return;
        }

        try {
            const ndef = new NDEFReader();

            await ndef.scan();

            boutonScan.disabled = true;

            statutScan.innerHTML =
                '<span class="icon-spinner"></span> En attente de la carte NFC...';

            ndef.onreading = (event) => {

                const serialNumber = event.serialNumber;

                if (!serialNumber) {
                    statutScan.textContent =
                        'Impossible de récupérer l\'UID de cette carte.';
                    return;
                }

                const uid = serialNumber
                    .split(':')
                    .map(byte => byte.toUpperCase())
                    .join(':');

                champUid.value = uid;

                statutScan.innerHTML =
                    '<span class="icon-check-circle"></span> ' +
                    'Carte détectée ! UID récupéré avec succès.';

                boutonScan.disabled = false;
            };

            ndef.onreadingerror = () => {
                statutScan.textContent =
                    'Erreur lors de la lecture de la carte NFC.';
                boutonScan.disabled = false;
            };

        } catch (error) {
            statutScan.textContent =
                'Impossible de démarrer le scan NFC : ' + error.message;

            boutonScan.disabled = false;
        }
    });
</script>

@endsection
