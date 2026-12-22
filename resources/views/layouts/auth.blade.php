@extends('layouts.vide')

@pushonce('styles')
    @vite(['resources/css/formulaire.scss'])
@endpushonce

@section('content')
    <main id="main-content">
        <section>
            <h1>@yield('titre')</h1>

            <p class="explication">@yield('intro')</p>

            @yield('auth-content')
        </section>
    </main>
@endsection
