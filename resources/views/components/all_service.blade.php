@if (Auth::check() && Auth::user()->hasVerifiedEmail() && Auth::user()->sites->pluck('id')->contains(1))
    <x-service nom="Piwigo" destination='https://photos.imt-ne.fr' color=#FF7800
        logo="{{ Vite::Image('piwigo.png')}} ">
    </x-service>
@endif
<x-service nom="PeerTube" destination='https://peertube.imt-ne.fr' color=#727272 logo="{{ Vite::Image('peertube.png') }}"></x-service>
<x-service nom="AIRplace" destination='https://airplace.imt-ne.fr' color=#cc3345 logo="{{ Vite::Image('airplace.png') }}"></x-service>
<x-service nom="Tutoriels"
    destination='https://drive.google.com/drive/folders/1rT5waUh6R_q1ydip7CkxVAwxRNXkTU8i?usp=drive_link'
    color=#4c4372 logo="{{ Vite::Image('tutorial.png') }}">
</x-service>
<x-service nom="Hebergements"
    destination='/hebergements'
    color=#4c4372 logo="{{ Vite::Image('serveur.png') }}">
</x-service>
