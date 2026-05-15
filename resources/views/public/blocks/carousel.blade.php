@php
    $images = $block->data['images'] ?? [];
    if (! is_array($images)) {
        $images = [];
    }
    $intervalMs = (int) (($block->data['interval_ms'] ?? 6000) ?: 6000);
    /* Older versions saved the previous UI default (3500 ms); treat as unset so autoplay is not stuck fast. */
    if ($intervalMs === 3500) {
        $intervalMs = 6000;
    }
    $fullWidth = filter_var($block->data['full_width'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $n = count($images);
    $slideRows = [];
    if ($n > 1) {
        $slideRows[] = array_merge($images[$n - 1], ['_clone' => 'start']);
    }
    foreach ($images as $img) {
        $slideRows[] = array_merge($img, ['_clone' => null]);
    }
    if ($n > 1) {
        $slideRows[] = array_merge($images[0], ['_clone' => 'end']);
    }
@endphp

<div class="block-carousel @if ($fullWidth) block-carousel--fullwidth @endif">
    <div
        class="carousel"
        data-carousel
        data-interval-ms="{{ $intervalMs }}"
        @if ($n > 1)
            data-carousel-loop="1"
            data-carousel-real-count="{{ $n }}"
        @endif
    >
        <div class="carousel-track" data-carousel-track>
            @foreach ($slideRows as $row)
                @php
                    $clone = $row['_clone'] ?? null;
                    $src = (string) (($row['src'] ?? '') ?: '');
                    $alt = (string) (($row['alt'] ?? '') ?: '');
                    $href = (string) (($row['href'] ?? '') ?: '');
                @endphp
                <div
                    class="carousel-slide"
                    data-carousel-slide
                    @if ($clone)
                        aria-hidden="true"
                        data-carousel-clone="{{ $clone }}"
                    @endif
                >
                    @if ($href)
                        <a href="{{ $href }}"><img src="{{ $src }}" alt="{{ $alt }}"></a>
                    @else
                        <img src="{{ $src }}" alt="{{ $alt }}">
                    @endif
                </div>
            @endforeach
        </div>
        @if ($n > 1)
            <button type="button" class="carousel__arrow carousel__arrow--prev" data-carousel-prev aria-label="Previous slide">
                <svg class="carousel__arrow-icon" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
            </button>
            <button type="button" class="carousel__arrow carousel__arrow--next" data-carousel-next aria-label="Next slide">
                <svg class="carousel__arrow-icon" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/></svg>
            </button>
        @endif
    </div>
</div>
