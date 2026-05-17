@php
    /** @var \App\Models\SiteLawyer $lawyer */
    $name = trim((string) ($lawyer->name ?? ''));
    $position = trim((string) ($lawyer->position ?? ''));
    $photoUrl = $lawyer->photoPublicUrl();
    $bioHtml = $lawyer->bodyHtml();
@endphp

<x-public-layout :title="$title" :navPages="$navPages" :currentNavSlug="$lawyersPageSlug">
    <div class="page-content lawyer-profile">
        <p class="lawyer-profile__back">
            <a href="{{ $rosterUrl }}">&larr; Back to Our Lawyers</a>
        </p>

        <header class="lawyer-profile__header">
            @if ($photoUrl)
                <img class="lawyer-profile__photo" src="{{ $photoUrl }}" alt="{{ $name !== '' ? $name : 'Lawyer photo' }}" width="200" height="200">
            @endif
            <div class="lawyer-profile__intro">
                @if ($name !== '')
                    <h1>{{ $name }}</h1>
                @endif
                @if ($position !== '')
                    <p class="lawyer-profile__position">{{ $position }}</p>
                @endif
                @if ($lawyer->category)
                    <p class="lawyer-profile__category muted">{{ $lawyer->category->name }}</p>
                @endif
            </div>
        </header>

        @if ($bioHtml !== '')
            <div class="lawyer-profile__body blocks">
                {!! $bioHtml !!}
            </div>
        @endif
    </div>
</x-public-layout>
