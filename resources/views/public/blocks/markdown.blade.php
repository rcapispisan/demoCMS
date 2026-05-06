@php
    /** @var \App\Models\PageBlock $block */
    $markdown = (string) (($block->data['markdown'] ?? '') ?: '');
@endphp

<div class="block-markdown">{!! \App\Support\PageMarkdown::toHtml($markdown) !!}</div>

