@php
    /** @var \App\Models\PageBlock $block */
    $text = trim((string) data_get($block->data, 'text', ''));

    $rendered = '';
    if ($text !== '') {
        // Allow a small safe subset of HTML tags for formatting.
        // We also remove attributes to prevent inline JS (onclick, style, etc.).
        $allowed = '<br><p><h1><h2><h3><strong><em><ul><ol><li>';
        $stripped = strip_tags($text, $allowed);
        $stripped = preg_replace('/<(\/?)(h[1-3]|p|br|strong|em|ul|ol|li)([^>]*)>/i', '<$1$2>', $stripped) ?? $stripped;

        // If the author didn't use any HTML tags, treat it as plain text and preserve newlines.
        $looksLikeHtml = preg_match('/<\s*(h[1-3]|p|br|strong|em|ul|ol|li)\b/i', $stripped) === 1;
        $rendered = $looksLikeHtml ? $stripped : nl2br(e($text));
    }
@endphp

@if ($text !== '')
    <section class="block-banner">
        <div class="block-banner__inner">
            {!! $rendered !!}
        </div>
    </section>
@endif

