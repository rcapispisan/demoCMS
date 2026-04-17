@php
    $text = (string) (($block->data['text'] ?? '') ?: '');
@endphp

<div class="block-paragraph">{!! nl2br(e($text)) !!}</div>

