@props(['code', 'title'])

<h1 class="error-code">{{ $code }}</h1>
<h1>{{ $title }}</h1>

{{ $slot }}

<button type="button" class="centre-element bouton primaire error-back" onclick="history.back()">
    <span>Revenir d'où tu viens</span>
</button>
