@extends('layouts.erreur')

@section('code_erreur', '403')

@section('content')
    <x-error-content code="403" title="T'as pas le droit">
        <p>C'est pas super cool d'essayer d'accèder à des trucs privés, tu sais ? Vois directement avec le bureau de l'entite si tu penses que tu devrais y avoir accès.</p>
    </x-error-content>
@endsection
