
@push('styles')
    @vite(['resources/css/evenements/event.scss'])
@endpush

<a href="/{{ $event->entite_uid }}/entite/evenement/{{ $event->uid }}" class="event-card card">
  <h4>{{ $event->title }} <span>• {{ $event->entite->name }}</span></h4>

@php
    \Carbon\Carbon::setLocale('fr');
    $start = $event->started_at;
    $end = $event->ended_at;
    $accent = $event->entite->color_1 ?: '#cc3345';

    // Date lisible : « samedi 14 mars 2026 » + horaires
    $multiDay = $start && $end && !$start->isSameDay((clone $end)->modify('-3 hours'));

    $isPast = ($end ?? $start)?->isPast();
    $isLive = $start && $end && now()->between($start, $end);
@endphp

                        <div class="event-info">
                            <div class="event-date-badge" aria-hidden="true">
                                <span class="month">{{ $start->translatedFormat('M') }}</span>
                                <span class="day">{{ $start->format('d') }}</span>
                            </div>
                            <div>
                                <p class="event-info-label">Date</p>
                                @if ($multiDay)
                                    <p class="event-info-value">
                                        Du {{ $start->translatedFormat('j F') }}
                                        au {{ $end->translatedFormat('j F Y') }}
                                    </p>
                                    <p class="event-info-sub">
                                        {{ $start->format('H\hi') }} → {{ $end->format('H\hi') }}
                                    </p>
                                @else
                                    <p class="event-info-value">{{ $start->translatedFormat('l j F Y') }}</p>
                                    <p class="event-info-sub">
                                        {{ $start->format('H\hi') }}@if ($end) – {{ $end->format('H\hi') }}@endif
                                    </p>
                                @endif
                            </div>
                        </div>
@if ($multiDay)
    <p>
        Du {{ $start->translatedFormat('j F') }}
        au {{ $end->translatedFormat('j F Y') }}
    </p>
    <p>
        {{ $start->format('H\hi') }} → {{ $end->format('H\hi') }}
    </p>
@else
    <p>{{ $start->translatedFormat('l j F Y') }}</p>
    <p>
        {{ $start->format('H\hi') }}@if ($end) – {{ $end->format('H\hi') }}@endif
    </p>
@endif
</a>
