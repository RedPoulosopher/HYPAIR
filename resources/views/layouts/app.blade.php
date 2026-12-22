<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="HypAIR est le site associatif de l'IMT Nord Europe développé par l'AIR. Il regroupe l'ensemble des informations dont vous avez besoin en tant qu'étudiant !">
    @if ($__env->yieldContent('titre'))
        <title>HypAIR - @yield('titre')</title>
    @else
        <title>HypAIR</title>
    @endif

    @include('pwa.meta')

    @stack('opengraph')

    @vite([
        'resources/css/default.scss',
        'resources/css/importants/layout-without-sidebar.scss',
        'resources/css/components/select-popup.scss',
        'resources/css/components/pwa-popup.scss',
    ])

    @stack('styles')
</head>

<body>
    @include('layouts.theme')
    @stack('start-scripts')

    <x-pwa-popup />

    @php
        // Code pour gérer le login utilisateur
        if (Auth::check()) {
            $user = Auth::user();
            $user['chemin_photo_de_profil'] = $user->profilePicture?->url();
        }
    @endphp

    {{-- Barre de navigation --}}
    <x-navbar />
    @if (Auth::check())
        @if (Auth::user()->sites->isEmpty())
            <x-select-promo-campus-popup />
        @else
            <x-notification-popup />
        @endif
    @endif

    {{-- Contenu de la page --}}
    <div id="content">
        @yield('content')

        <x-footer />
    </div>

    <script src="https://kit.fontawesome.com/1087e6f14a.js" crossorigin="anonymous"></script>
    @stack('end-scripts')
</body>

</html>
