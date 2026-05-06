@php
    $markup = (string) (($block->data['markup'] ?? '') ?: '');
@endphp

<div class="block-markup">{!! \App\Support\PageMarkup::toHtml($markup) !!}</div>
