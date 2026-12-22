@extends('layouts.erreur')

@section('code_erreur', '401')

@section('content')
    <x-error-content code="401" title="Pourquoi t'es pas connecté ?">
        <p>Si tu veux venir ici, tu dois être connecté. On prend la sécurité très au serieux, on déconne pas. Alors va au plus vite <a href="connexion" class="couleur">te connecter</a>.</p>
    </x-error-content>
@endsection
