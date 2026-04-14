@php
    $src = (string) (($block->data['src'] ?? '') ?: '');
    $alt = (string) (($block->data['alt'] ?? '') ?: '');
    $href = (string) (($block->data['href'] ?? '') ?: '');
@endphp

<div style="margin: 12px 0;">
    @if ($href)
        <a href="{{ $href }}">
            <img src="{{ $src }}" alt="{{ $alt }}">
        </a>
    @else
        <img src="{{ $src }}" alt="{{ $alt }}">
    @endif
</div>

