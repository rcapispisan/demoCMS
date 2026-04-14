@php
    $images = $block->data['images'] ?? [];
    if (! is_array($images)) $images = [];
    $intervalMs = (int) (($block->data['interval_ms'] ?? 3500) ?: 3500);
@endphp

<div style="margin: 16px 0;">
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
    </div>
    <div class="carousel-controls">
        <button type="button" data-carousel-prev>Left</button>
        <button type="button" data-carousel-next>Right</button>
    </div>
</div>

