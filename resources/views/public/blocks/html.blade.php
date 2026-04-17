@php
    $html = (string) (($block->data['html'] ?? '') ?: '');
@endphp

<div class="block-html">{!! \App\Http\Controllers\PublicPageController::renderHtmlBlock($html) !!}</div>

