@php
    $size = (string) (($block->data['size'] ?? '') ?: '24');
@endphp
@if ($size === 'br')
    <div class="block-spacer block-spacer--br" aria-hidden="true"><br></div>
@else
    @php
        $h = max(1, min(400, (int) $size));
    @endphp
    <div class="block-spacer" style="height: {{ $h }}px;" aria-hidden="true"></div>
@endif
