@php
    $text = (string) (($block->data['text'] ?? '') ?: '');
@endphp

<div>{!! nl2br(e($text)) !!}</div>

