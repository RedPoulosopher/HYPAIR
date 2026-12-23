@if (Auth::check() && Auth::user()->hasVerifiedEmail() && Auth::user()->sites->pluck('id')->contains(1))
    <x-service nom="Piwigo" destination="https://photos.imt-ne.fr/?xauth=ecvsybafyyhv" color="#FF7800"
        logo="{{ Vite::Image('services/piwigo.png') }}" />
    <x-service nom="PeerTube" destination="https://peertube.imt-ne.fr" color="#727272"
        logo="{{ Vite::Image('services/peertube.png') }}" />
    <x-service nom="AIRplace" destination="https://airplace.imt-ne.fr" color="#cc3345"
        logo="{{ Vite::Image('services/airplace.png') }}" />
@endif
<x-service nom="Tutoriels"
    destination="https://drive.google.com/drive/folders/1rT5waUh6R_q1ydip7CkxVAwxRNXkTU8i?usp=drive_link"
    color="#4c4372" logo="{{ Vite::Image('services/tutorial.png') }}" />
<x-service nom="Hebergements" destination="/hebergements" color="#4c4372"
    logo="{{ Vite::Image('services/serveur.png') }}" />
