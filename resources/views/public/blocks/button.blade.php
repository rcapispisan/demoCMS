@php
    /** @var \App\Models\PageBlock $block */
    $label = trim((string) data_get($block->data, 'label', ''));
    $href = trim((string) data_get($block->data, 'href', ''));
    $openNewTab = (bool) (data_get($block->data, 'open_new_tab', false) ?: false);
@endphp

@if ($label !== '' && $href !== '')
    <div class="block-button-wrap">
        <a class="block-button" href="{{ $href }}" @if ($openNewTab) target="_blank" rel="noopener noreferrer" @endif>
            {{ $label }}
        </a>
    </div>
@endif
