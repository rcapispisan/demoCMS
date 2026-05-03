@php
    /** @var \App\Models\PageBlock $block */
    $sanitizeBannerHtml = static function (string $html): string {
        $allowed = '<br><p><h1><h2><h3><strong><em><ul><ol><li><img>';
        $stripped = strip_tags($html, $allowed);
        $stripped = preg_replace('/<(\/?)(h[1-3]|p|br|strong|em|ul|ol|li)([^>]*)>/i', '<$1$2>', $stripped) ?? $stripped;

        // Rebuild <img> tags with only safe attributes.
        $stripped = preg_replace_callback(
            '/<img\b([^>]*)\/?>/i',
            static function (array $m): string {
                $attrs = $m[1] ?? '';
                $src = '';
                if (preg_match('/src\s*=\s*(\"|\')(.*?)\1/i', $attrs, $sm)) {
                    $src = trim((string) ($sm[2] ?? ''));
                }
                if ($src === '') {
                    return '';
                }
                $lower = strtolower($src);
                if (str_starts_with($lower, 'javascript:') || str_starts_with($lower, 'data:')) {
                    return '';
                }

                $alt = '';
                if (preg_match('/alt\s*=\s*(\"|\')(.*?)\1/i', $attrs, $am)) {
                    $alt = trim((string) ($am[2] ?? ''));
                }

                return '<img src="'.e($src).'" alt="'.e($alt).'" loading="lazy" decoding="async">';
            },
            $stripped
        ) ?? $stripped;

        $looksLikeHtml = preg_match('/<\s*(h[1-3]|p|br|strong|em|ul|ol|li|img)\b/i', $stripped) === 1;

        return $looksLikeHtml
            ? str_replace(["\r\n", "\r", "\n"], '<br>', $stripped)
            : nl2br(e($html));
    };

    $slides = data_get($block->data, 'slides', null);
    if (! is_array($slides) || $slides === []) {
        $legacy = trim((string) data_get($block->data, 'text', ''));
        $slides = $legacy !== '' ? [['html' => $legacy]] : [];
    }

    $slideHtml = [];
    foreach ($slides as $slide) {
        $raw = trim((string) data_get($slide, 'html', ''));
        if ($raw === '') {
            continue;
        }
        $slideHtml[] = $sanitizeBannerHtml($raw);
    }

    $uid = 'banner-'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(8));
@endphp

@if ($slideHtml !== [])
    <section class="block-banner js-banner" data-banner-root="{{ $uid }}">
        <div class="block-banner__inner">
            @foreach ($slideHtml as $idx => $html)
                <div class="block-banner__slide" data-banner-slide style="{{ $idx === 0 ? '' : 'display:none;' }}">
                    {!! $html !!}
                </div>
            @endforeach

            @if (count($slideHtml) > 1)
                <button type="button" class="block-banner__nav block-banner__nav--prev" data-banner-prev aria-label="Previous slide">
                    <span aria-hidden="true">‹</span>
                </button>
                <button type="button" class="block-banner__nav block-banner__nav--next" data-banner-next aria-label="Next slide">
                    <span aria-hidden="true">›</span>
                </button>
            @endif
        </div>
    </section>
@endif

