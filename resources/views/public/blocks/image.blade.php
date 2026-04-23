@php
    $src = (string) (($block->data['src'] ?? '') ?: '');
    $alt = (string) (($block->data['alt'] ?? '') ?: '');
    $href = (string) (($block->data['href'] ?? '') ?: '');
    $openNewTab = (bool) (($block->data['open_new_tab'] ?? false) ?: false);
@endphp

<div class="block-image">
    @if ($href)
        <a href="{{ $href }}" @if ($openNewTab) target="_blank" rel="noopener noreferrer" @endif>
            <img src="{{ $src }}" alt="{{ $alt }}">
        </a>
    @else
        <img src="{{ $src }}" alt="{{ $alt }}">
    @endif
</div>

