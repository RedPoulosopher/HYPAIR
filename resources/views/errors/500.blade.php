@extends('layouts.erreur')

@section('code_erreur', '500')

@section('content')
    <x-error-content code="500" title="Oups, c'est pas normal">
        <p>{{ $exception->getMessage() }}</p>
        <p>Désolé, on ne sait vraiment pas ce qu'il s'est passé. <a href="https://air.imt-ne.fr/contact" class="couleur">contacte nous</a> en précisant ce que tu as fait pour arriver là..</p>
    </x-error-content>
@endsection
