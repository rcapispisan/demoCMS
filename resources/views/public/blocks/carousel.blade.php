@php
    $images = $block->data['images'] ?? [];
    if (! is_array($images)) $images = [];
    $intervalMs = (int) (($block->data['interval_ms'] ?? 3500) ?: 3500);
    $fullWidth = filter_var($block->data['full_width'] ?? false, FILTER_VALIDATE_BOOLEAN);
@endphp

<div class="block-carousel @if ($fullWidth) block-carousel--fullwidth @endif">
    <div class="carousel" data-carousel data-interval-ms="{{ $intervalMs }}">
        <div class="carousel-track" data-carousel-track>
            @foreach ($images as $img)
                @php
                    $src = (string) (($img['src'] ?? '') ?: '');
                    $alt = (string) (($img['alt'] ?? '') ?: '');
                    $href = (string) (($img['href'] ?? '') ?: '');
                @endphp
                <div class="carousel-slide" data-carousel-slide>
                    @if ($href)
                        <a href="{{ $href }}"><img src="{{ $src }}" alt="{{ $alt }}"></a>
                    @else
                        <img src="{{ $src }}" alt="{{ $alt }}">
                    @endif
                </div>
            @endforeach
        </div>
        @if (count($images) > 1)
            <button type="button" class="carousel__arrow carousel__arrow--prev" data-carousel-prev aria-label="Previous slide">‹</button>
            <button type="button" class="carousel__arrow carousel__arrow--next" data-carousel-next aria-label="Next slide">›</button>
        @endif
    </div>
</div>

