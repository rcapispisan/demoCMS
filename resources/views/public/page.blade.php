@php
    /** @var \App\Models\Page $page */
    /** @var \App\Models\PageVersion $version */
@endphp

<x-public-layout :title="$version->display_title ?: $version->title" :navPages="$navPages" :currentNavSlug="$page->slug">
    <div class="page-content">
        @if (! ($page->hide_page_title ?? false))
            <h1>{{ $version->display_title ?: $version->title }}</h1>
        @endif

        {{-- Template body supports a single [[content]] slot for now --}}
        @php
            $template = '[[content]]';
            $parts = explode('[[content]]', $template);
        @endphp

        {!! $parts[0] !!}
        @php
            $isLawyersPage = $page->slug === ($lawyersPageSlug ?? 'our-lawyers');
            $siteLawyerCategories = $isLawyersPage ? ($lawyerCategories ?? collect()) : collect();
            $useSiteLawyers = $siteLawyerCategories->isNotEmpty();
        @endphp
        @if ($useSiteLawyers)
            @include('public.partials.page-team-lawyers', [
                'lawyerCategories' => $siteLawyerCategories,
                'lawyersPageSlug' => $lawyersPageSlug ?? 'our-lawyers',
                'teamMembers' => collect(),
            ])
        @elseif ($page->isLawyersTemplate() && $page->teamMembers->isNotEmpty())
            @include('public.partials.page-team-lawyers', [
                'lawyerCategories' => collect(),
                'teamMembers' => $page->teamMembers,
            ])
        @endif
        <div class="blocks">
            @foreach ($version->blocks as $block)
                <div class="block">
                    @include('public.blocks.' . $block->type, ['block' => $block])
                </div>
            @endforeach
        </div>
        {!! $parts[1] ?? '' !!}
    </div>

    <script>
        (function () {
            document.querySelectorAll('[data-carousel]').forEach(function(root) {
                var track = root.querySelector('[data-carousel-track]');
                var slides = root.querySelectorAll('[data-carousel-slide]');
                if (!track || slides.length === 0) return;

                var looping = root.getAttribute('data-carousel-loop') === '1';
                var n = parseInt(root.getAttribute('data-carousel-real-count') || '0', 10);
                var intervalMs = parseInt(root.getAttribute('data-interval-ms') || '6000', 10);

                var idx = looping ? 1 : 0;
                var timer = null;
                var jumpLock = false;

                function renderInstant() {
                    track.classList.add('carousel-track--instant');
                    track.style.transform = 'translateX(' + (-idx * 100) + '%)';
                    void track.offsetWidth;
                    track.classList.remove('carousel-track--instant');
                }

                function render() {
                    if (slides.length === 0) return;
                    track.style.transform = 'translateX(' + (-idx * 100) + '%)';
                }

                function next() {
                    if (slides.length <= 1) return;
                    if (looping && n > 1) {
                        idx++;
                        if (idx > n + 1) {
                            idx = n + 1;
                        }
                        render();
                        return;
                    }
                    idx = (idx + 1) % slides.length;
                    render();
                }

                function prev() {
                    if (slides.length <= 1) return;
                    if (looping && n > 1) {
                        idx--;
                        if (idx < 0) {
                            idx = 0;
                        }
                        render();
                        return;
                    }
                    idx = (idx - 1 + slides.length) % slides.length;
                    render();
                }

                function start() {
                    if (slides.length <= 1) return;
                    stop();
                    timer = setInterval(next, intervalMs);
                }
                function stop() {
                    if (timer) clearInterval(timer);
                    timer = null;
                }

                track.addEventListener('transitionend', function (e) {
                    if (!looping || n <= 1 || jumpLock) return;
                    if (e.target !== track || e.propertyName !== 'transform') return;
                    if (idx === n + 1) {
                        jumpLock = true;
                        idx = 1;
                        renderInstant();
                        jumpLock = false;
                    } else if (idx === 0) {
                        jumpLock = true;
                        idx = n;
                        renderInstant();
                        jumpLock = false;
                    }
                });

                root.querySelectorAll('[data-carousel-prev]').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        if (slides.length <= 1) return;
                        prev();
                        start();
                    });
                });
                root.querySelectorAll('[data-carousel-next]').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        if (slides.length <= 1) return;
                        next();
                        start();
                    });
                });

                render();
                start();
            });
        })();
    </script>
</x-public-layout>

