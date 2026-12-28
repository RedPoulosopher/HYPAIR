{{-- COMPONENT des posts de la page d'accueil --}}

@pushOnce('styles')
    @vite('resources/css/components/post-card.css')
@endPushOnce

<article class="post" id="post-{{ $post->uid }}" data-post-id="{{ $post->uid }}"
    data-entite-uid="{{ $post->entite->uid }}">

    {{-- EN-TÊTE : logo, auteur, collaborateurs, date --}}
    <header class="post-head">
        <a href="{{ $post->entite->lien_relatif() }}" class="post-avatar">
            <img src="{{ $post->entite->getLogo?->url() }}" alt="Logo {{ $post->entite->nom }}" loading="lazy">
        </a>

        <div class="post-author">
            <a href="{{ $post->entite->lien_relatif() }}" class="post-author-name">{{ $post->entite->name }}</a>

            <p class="post-meta">
                @if ($post->entite_collab->isNotEmpty())
                    avec {{ $post->entite_collab->pluck('name')->join(', ', ' et ') }}
                @endif
                @if(isset($post->published_at) && $post->published_at<now())
                    <time datetime="{{ $post->published_at->toIso8601String() }}">
                        {{ $post->published_at->diffForHumans() }}
                    </time>
                @else
                    <time datetime="">
                        pas publiée
                    </time>
                @endif
            </p>
        </div>
    </header>

    {{-- TITRE + TAGS --}}
    <div class="post-main">
        <h2 class="post-title">
            <a href="">{{ $post->title }}</a>
        </h2>

        @if ($post->tags != '')
            <ul class="post-tags">
                @foreach (explode(',', $post->tags) as $tag)
                    <li class="post-tag">{{ trim($tag) }}</li>
                @endforeach
            </ul>
        @endif

        @if ($post->event)
            <a class="post-event" href="/{{ $post->event->entite->uid }}/entite/evenement/{{ $post->event->uid }}">
                <i class="fa-solid fa-link"></i>
                Rattaché à l'évènement « {{ $post->event->title }} »
            </a>
        @endif
    </div>

    {{-- IMAGE --}}
    @isset($post->banner)
        <figure class="post-banner">
            <img src="{{ $post->banner->url() }}" alt="" loading="lazy">
        </figure>
    @endisset

    {{-- DESCRIPTION : cliquer sur le début (…) pour la déplier --}}
    <div class="post-body {{ $open ? 'is-open' : '' }}" id="description-{{ $post->uid }}">
        <div class="post-text" data-post-toggle>
            {!! Str::markdown(strip_tags($post->content ?? ''), [
                'renderer' => ['soft_break' => "<br>\n"],
            ]) !!}
        </div>

        <button type="button" class="post-more" data-post-toggle aria-expanded="false"
            aria-controls="description-{{ $post->uid }}">… voir plus</button>

        <button type="button" class="post-less" data-post-toggle aria-expanded="true"
            aria-controls="description-{{ $post->uid }}">Voir moins</button>
    </div>

</article>

@pushOnce('end-scripts')
<script>
    (() => {
        const bodies = () => document.querySelectorAll('.post-body');

        function measure() {
            bodies().forEach((body) => {
                const text = body.querySelector('.post-text');
                if (!text) return;

                if (body.classList.contains('is-open')) {
                    body.classList.remove('is-clamped');
                    return;
                }

                body.classList.toggle(
                    'is-clamped',
                    text.scrollHeight > text.clientHeight + 1
                );
            });
        }

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-post-toggle]');
            if (!trigger) return;

            if (event.target.closest('.post-text a')) return;

            const body = trigger.closest('.post-body');
            if (!body) return;

            const text = body.querySelector('.post-text');
            if (!text) return;

            const isOpen = body.classList.contains('is-open');

            if (!isOpen && !body.classList.contains('is-clamped')) return;

            if (isOpen) {
                // Refermer
                body.classList.remove('is-open');
                text.style.maxHeight = null;

                // Recalculer après application du CSS
                requestAnimationFrame(() => {
                    measure();
                });

            } else {
                // Déplier
                body.classList.add('is-open');
                body.classList.remove('is-clamped');
                text.style.maxHeight = 'none';
            }

            trigger.setAttribute('aria-expanded', String(!isOpen));
        });

        function init() {
            measure();

            bodies().forEach((body) => {
                if (body.classList.contains('is-open')) {
                    const text = body.querySelector('.post-text');
                    if (text) text.style.maxHeight = 'none';
                }
            });
        }

        init();

        window.addEventListener('load', init);
        window.addEventListener('resize', measure);

    })();
</script>
@endPushOnce
