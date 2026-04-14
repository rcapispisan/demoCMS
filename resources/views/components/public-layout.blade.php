@props(['title' => null, 'navPages' => []])

@php
    $title = $title ?: config('app.name', 'Site');
@endphp

@include('layouts.public', [
    'title' => $title,
    'navPages' => $navPages,
    'slot' => $slot,
])

