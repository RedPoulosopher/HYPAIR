{{-- créer un model de carte avec un form (entity_name,subtitle,color...,image_logo,image_background, check poste --}}
@extends('layouts.app')
@section('titre', 'Créer une carte')
@pushonce('styles')
    @vite([
        'resources/css/formulaire.scss',
        'resources/css/documentation.scss',
		'resources/css/simpleMDE.scss',
    ])
@endpushonce

@section('content')
<?php
    function couleur_opposee($couleur){
        $couleur = ltrim($couleur, '#');
        $couleur = substr($couleur, 0, 6);
        $r = dechex(255 - hexdec(substr($couleur,0,2)));
        $r = (strlen($r) > 1) ? $r : '0'.$r;
        $g = dechex(255 - hexdec(substr($couleur,2,2)));
        $g = (strlen($g) > 1) ? $g : '0'.$g;
        $b = dechex(255 - hexdec(substr($couleur,4,2)));
        $b = (strlen($b) > 1) ? $b : '0'.$b;
        return "#".$r.$g.$b."ff";
    }
?>



</form>

{{-- Formulaire indépendant de suppression --}}
@if(isset($cardModel))
    <form
        id="delete-card-model-form"
        action="{{ route('delete_card', [$entite->uid,$cardModel->uid]) }}"
        method="POST"
    >
        @csrf
        @method('DELETE')
    </form>
@endif

<main id="main-content">
        <section>
            @if (!isset($cardModel))
                <h1><span class="icon-security-safe" title="page accessible aux administrateurs"></span> Créer une carte</h1>
            @else
                <h1><span class="icon-security-safe" title="page accessible aux administrateurs"></span> Modifier une carte</h1>
            @endif
            <div class="section-content">
                @if (Session::has('success'))
                    <p class="explication">L'entite a été créée correctement ! Elle est disponible.</p>
                @endif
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
                        @if(isset($cardModel))
                            <input name="card_model_uid" value="{{ $cardModel->uid }}" style="display: none"/>
                            @include("components.card_view_model",["card"=>$cardModel,"card_username"=>"Nom Prénom"])
                        @else
                            @include("components.card_view",["card"=>null])
                        @endif


                        <label class="input_groupe">
                            <p class="titre">* Nom de la carte :</p>

                            <input
                                class="input"
                                type="text"
                                id="nom"
                                name="title"
                                value="{{ old('title', $cardModel->title ?? $entite->name) }}"
                                required
                                autocomplete="off"
                            >
                        </label>

                        {{-- Sous-titre --}}
                        <label class="input_groupe">
                            <p class="titre">* Sous-titre :</p>

                            <input
                                class="input"
                                type="text"
                                id="subtitle"
                                name="subtitle"
                                value="{{ old('subtitle', $cardModel->subtitle ?? 'Carte adhérant') }}"
                                required
                                autocomplete="off"
                            >
                        </label>

                        <label class="input_groupe">
                            <p class="titre">* Couleur 1 :</p>
                            <input type="color" class="input" name="couleur1" class="input" required id="couleur1" value="{{$cardModel?->color_1 ?? old('couleur1') ?? $entite->color_1 ?? '#ffffffff'}}">
                        </label>

                        <label class="input_groupe">
                            <p class="titre">* Couleur 2 :</p>
                            <input type="color" class="input" name="couleur2" class="input" required id="couleur2" value="{{$cardModel?->color_2 ?? old('couleur2') ?? $entite->color_2 ?? '#000000ff'}}">
                        </label>

                        <label class="input_groupe">
                            <p class="titre">* Couleur du texte 1 :</p>
                            <input type="color" class="input" id="couleur_text1" name="couleur_text1" required value="{{$cardModel?->font_color_1 ?? old('couleur_text1') ?? couleur_opposee($entite->color_1) ?? '#000000ff'}}">
                        </label>

                        <label class="input_groupe">
                            <p class="titre">* Couleur du texte 2 :</p>
                            <input type="color" class="input" id="couleur_text2" name="couleur_text2" required value="{{$cardModel?->font_color_2 ?? old('couleur_text2') ?? couleur_opposee($entite->color_2) ?? '#000000ff'}}">
                        </label>

                        <x-image_file :nameGrpFile="'Logo'" :alea="'logo'" :urlImg="isset($cardModel) ? ($cardModel?->getLogo?->url() ?? '') : ($entite?->getLogo?->url() ?? '')" :displayMode="2"/>

                        <x-image_file :nameGrpFile="'Arrière Plan'" :alea="'background'" :urlImg="isset($cardModel) ? ($cardModel?->getBackground?->url() ?? '') : ''" :displayMode="1" :suppMode="1"/>


                        <span>* Les champs marqués d'une astérisque sont obligatoires</span>
                    </div>

                    <div class="groupe card">
                        <h2>Paramètres: </h2>
                        <label class="input_groupe">
                            <input type="checkbox" name="active" value="1"
                                {{ old('active', $cardModel?->active ?? true) ? 'checked' : '' }}>
                            Carte active
                        </label>
                    </div>


                    <div class="actions-card" style="display: flex; justify-content: flex-end; gap: 10px;">

                        {{-- Bouton supprimer uniquement en modification --}}
                        @if(isset($cardModel))
                            <button
                                type="submit"
                                form="delete-card-model-form"
                                class="bouton danger ombre_petite"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette carte ? Cette action est irréversible.')"
                            >
                                <span>SUPPRIMER</span>
                            </button>
                        @endif

                        {{-- Bouton créer / modifier --}}
                        <button type="submit" class="bouton primaire ombre_petite">
                            <span>{{ !isset($cardModel) ? 'CRÉER' : 'MODIFIER' }}</span>
                        </button>

                    </div>
                </form>
            </div>
        </section>
    </main>

<script>
    @if(!isset($cardModel))
        document.getElementById('image-logo info-card').src = "{{ $entite->getLogo?->url() }}";
        document.getElementById('user_name info-card').textContent = 'Nom Prénom'
        document.getElementById('title info-card').textContent = document.getElementById('nom').value;
        document.getElementById('subtitle info-card').textContent = document.getElementById('subtitle').value;
        document.querySelector('.bg-svg rect').setAttribute('fill', document.getElementById('couleur1').value);
        document.querySelector('.bg-svg path').setAttribute('fill', document.getElementById('couleur2').value);
    @endif

    document.getElementById('nom').addEventListener('input', function() {
        document.getElementById('title info-card').textContent = this.value;
    });
    document.getElementById('subtitle').addEventListener('input', function() {
        document.getElementById('subtitle info-card').textContent = this.value;
    });
    document.getElementById('couleur1').addEventListener('input', function() {
        document.querySelector('.bg-svg rect').setAttribute('fill', this.value);

        document.getElementById('svg info-card').style='';
        document.getElementById('svg info-card').parentElement.style="";
    });
    document.getElementById('couleur2').addEventListener('input', function() {
        document.querySelector('.bg-svg path').setAttribute('fill', this.value);

        document.getElementById('svg info-card').style='';
        document.getElementById('svg info-card').parentElement.style="";
    });
    Array.from(document.getElementById("brand-text info-card").children).forEach(el => {
        el.style.color = document.getElementById('couleur_text1').value;
    });
    document.getElementById('couleur_text1').addEventListener('input', function() {
        Array.from(document.getElementById("brand-text info-card").children).forEach(el => {
            el.style.color = this.value;
        });
    });
    Array.from(document.getElementById("member-info info-card").children).forEach(el => {
        el.style.color = document.getElementById('couleur_text2').value;
    });
    document.getElementById('couleur_text2').addEventListener('input', function() {
        Array.from(document.getElementById("member-info info-card").children).forEach(el => {
            el.style.color = this.value;
        });
    });
    document.getElementById('original_input_file_logo').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-logo info-card').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
    document.getElementById('original_input_file_background').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('svg info-card').style.display = 'none';
                document.getElementById('svg info-card').parentElement.style.backgroundImage = `url('${e.target.result}')`;
            };
            reader.readAsDataURL(file);
        } else {
            document.getElementById('svg info-card').style.display = '';
            document.getElementById('svg info-card').parentElement.style.backgroundImage = '';
        }
    });
</script>
@endsection
