@props(['title' => null, 'navPages' => [], 'currentNavSlug' => null])

@php
    $title = $title ?: config('app.name', 'Site');
@endphp

@include('layouts.public', [
    'title' => $title,
    'navPages' => $navPages,
    'currentNavSlug' => $currentNavSlug,
    'slot' => $slot,
])

