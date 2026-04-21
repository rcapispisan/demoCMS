@props(['name' => 'location'])
@php $n = $name; @endphp
@if ($n === 'location')
    <svg class="footer-contact__svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 21s-6.5-4.2-6.5-10a6.5 6.5 0 1113 0c0 5.8-6.5 10-6.5 10z"/>
        <circle cx="12" cy="11" r="2" fill="none"/>
    </svg>
@elseif ($n === 'phone')
    <svg class="footer-contact__svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
    </svg>
@else
    <svg class="footer-contact__svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2.5" y="5.5" width="19" height="13" rx="2"/>
        <path d="M2.5 8l9.5 6 9.5-6"/>
    </svg>
@endif
