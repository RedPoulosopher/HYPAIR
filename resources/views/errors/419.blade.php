@extends('layouts.erreur')

@section('code_erreur', '419')

@section('content')
    <x-error-content code="419" title="Ta session a expiré">
        <p>On sait pas vraiment ce que ça veut dire, déso. Tu peux essayer de rafraîchir la page, sur un malentendu ça marche..</p>
    </x-error-content>
@endsection
