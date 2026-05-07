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
        @if (($siteTeamMembers ?? collect())->isNotEmpty() && $page->slug === ($lawyersPageSlug ?? 'our-lawyers'))
            @include('public.partials.page-team-lawyers', ['teamMembers' => $siteTeamMembers])
        @endif
        @if ($page->isLawyersTemplate())
            @include('public.partials.page-team-lawyers', ['teamMembers' => $page->teamMembers])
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

                var idx = 0;
                var intervalMs = parseInt(root.getAttribute('data-interval-ms') || '3500', 10);

                function render() {
                    if (slides.length === 0) return;
                    track.style.transform = 'translateX(' + (-idx * 100) + '%)';
                }

                function next() {
                    if (slides.length <= 1) return;
                    idx = (idx + 1) % slides.length;
                    render();
                }

                var timer = null;
                function start() {
                    if (slides.length <= 1) return;
                    stop();
                    timer = setInterval(next, intervalMs);
                }
                function stop() {
                    if (timer) clearInterval(timer);
                    timer = null;
                }

                root.querySelectorAll('[data-carousel-prev]').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        if (slides.length <= 1) return;
                        idx = (idx - 1 + slides.length) % slides.length;
                        render();
                        start();
                    });
                });
                root.querySelectorAll('[data-carousel-next]').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        if (slides.length <= 1) return;
                        idx = (idx + 1) % slides.length;
                        render();
                        start();
                    });
                });

                render();
                start();
            });
        })();
    </script>
</x-public-layout>

