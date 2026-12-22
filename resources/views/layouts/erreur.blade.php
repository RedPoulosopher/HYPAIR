<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HypAIR - Erreur @yield('code_erreur')</title>

    @include('pwa.meta')

    @vite('resources/css/default.scss')
</head>

<body class="dark-theme">
    @include('layouts.theme')

    <div id="wrapper" class="error-page">
        <div id="contenu" class="tres_petit">
            @yield('content')
        </div>
    </div>
</body>

</html>
