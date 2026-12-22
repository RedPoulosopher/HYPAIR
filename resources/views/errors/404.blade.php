@extends('layouts.erreur')

@section('code_erreur', '404')

@section('content')
    <x-error-content code="404" title="On a rien trouvé">
        <p>Les meilleurs ingénieurs de la MDE se sont penchés sur le sujet, mais rien ne correspond à ce que tu as demandé. Déso pas déso</p>
    </x-error-content>
@endsection
