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
            <a href="{{ $post->url() }}">{{ $post->title }}</a>
        </h2>

        @if ($post->tags != '')
            <ul class="post-tags">
                @foreach (explode(',', $post->tags) as $tag)
                    <li class="post-tag">{{ trim($tag) }}</li>
                @endforeach
            </ul>
        @endif

        @if ($post->event)
            <a class="post-event" href="/{{ $post->entite->uid }}/entite/evenement/{{ $post->event->slug }}">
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
    <div class="post-body" id="description-{{ $post->uid }}">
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

            // Marque les descriptions qui dépassent la hauteur repliée
            function measure() {
                bodies().forEach((body) => {
                    if (body.classList.contains('is-open')) return;
                    const text = body.querySelector('.post-text');
                    body.classList.toggle('is-clamped', text.scrollHeight > text.clientHeight + 1);
                });
            }

            // Un seul listener pour tous les posts
            document.addEventListener('click', (event) => {
                const trigger = event.target.closest('[data-post-toggle]');
                if (!trigger) return;
                // Ne pas déplier quand on clique sur un lien du contenu
                if (event.target.closest('.post-text a')) return;

                const body = trigger.closest('.post-body');
                const text = body.querySelector('.post-text');
                const isOpen = body.classList.contains('is-open');

                // Rien à déplier si la description tient déjà en entier
                if (!isOpen && !body.classList.contains('is-clamped')) return;

                body.classList.toggle('is-open', !isOpen);
                text.style.maxHeight = isOpen ? null : text.scrollHeight + 'px';
                body.querySelector('.post-more').setAttribute('aria-expanded', String(!isOpen));
            });

            measure();
            window.addEventListener('load', measure);
            window.addEventListener('resize', measure);
        })();
    </script>
@endPushOnce
