@extends('layouts.erreur')

@section('code_erreur', '405')

@section('content')
    <x-error-content code="405" title="Mince, cette entite n'existe pas">
        <p>Si tu veux créer ton club ou ton comité, tu peux le faire en demandant au BDx concerné. S'il s'agit d'une erreur, tu peux <a href="/contact" class="couleur">nous contacter</a>.</p>
    </x-error-content>
@endsection
