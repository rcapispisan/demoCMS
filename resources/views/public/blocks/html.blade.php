@php
    $html = (string) (($block->data['html'] ?? '') ?: '');
@endphp

<div>{!! \App\Http\Controllers\PublicPageController::renderHtmlBlock($html) !!}</div>

