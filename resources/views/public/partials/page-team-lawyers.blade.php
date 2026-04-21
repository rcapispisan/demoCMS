@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\PageTeamMember> $teamMembers */
@endphp
@if ($teamMembers->isNotEmpty())
    <section class="lawyers-team" aria-label="Team">
        <div class="lawyers-team__grid">
            @foreach ($teamMembers as $member)
                @php
                    $photoUrl = $member->photoPublicUrl();
                    $info = trim((string) ($member->body_text ?? ''));
                @endphp
                <article class="lawyer-card" tabindex="0">
                    <div class="lawyer-card__cell">
                        @if ($photoUrl)
                            <img class="lawyer-card__img" src="{{ $photoUrl }}" alt="" width="160" height="160" loading="lazy">
                        @else
                            <div class="lawyer-card__img lawyer-card__img--placeholder" aria-hidden="true"></div>
                        @endif
                        @if ($info !== '')
                            <div class="lawyer-card__popover" role="tooltip">
                                <div class="lawyer-card__popover-inner">{!! nl2br(e($info)) !!}</div>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
