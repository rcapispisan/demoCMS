@php
    /** @var \App\Models\PageBlock $block */
    $text = trim((string) data_get($block->data, 'text', ''));
@endphp

@if ($text !== '')
    <section class="block-banner">
        <div class="block-banner__inner">
            {!! nl2br(e($text)) !!}
        </div>
    </section>
@endif

