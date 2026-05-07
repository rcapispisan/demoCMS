@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\PageTeamMember|\App\Models\SiteLawyer> $teamMembers */
@endphp
@if ($teamMembers->isNotEmpty())
    <section class="lawyers-team" aria-label="Team" data-lawyers-team>
        <div class="lawyers-team__grid">
            @foreach ($teamMembers as $member)
                @php
                    $photoUrl = $member->photoPublicUrl();
                    $name = trim((string) ($member->name ?? ''));
                    $position = trim((string) ($member->position ?? ''));
                    $raw = trim((string) ($member->body_text ?? ''));
                    $hasDetail = $raw !== '';
                    if ($hasDetail && ! preg_match('/<[a-z][^>]*>/i', $raw)) {
                        $html = nl2br(e($raw));
                    } else {
                        $html = $raw;
                    }
                    $dialogId = 'lawyer-dialog-'.$member->getTable().'-'.$member->getKey();
                @endphp
                <article class="lawyer-card">
                    <div class="lawyer-card__cell">
                        @if ($hasDetail)
                            <button type="button" class="lawyer-card__trigger" aria-haspopup="dialog" aria-controls="{{ $dialogId }}" aria-label="Open profile details">
                                @if ($photoUrl)
                                    <img class="lawyer-card__img" src="{{ $photoUrl }}" alt="" width="160" height="160" loading="lazy">
                                @else
                                    <div class="lawyer-card__img lawyer-card__img--placeholder" aria-hidden="true"></div>
                                @endif
                                <span class="lawyer-card__hint">Click to view</span>
                            </button>
                            @if ($name !== '' || $position !== '')
                                <div class="lawyer-card__meta" aria-hidden="false">
                                    @if ($name !== '')<div class="lawyer-card__name">{{ $name }}</div>@endif
                                    @if ($position !== '')<div class="lawyer-card__position">{{ $position }}</div>@endif
                                </div>
                            @endif
                            <dialog id="{{ $dialogId }}" class="lawyer-dialog" aria-modal="true">
                                <div class="lawyer-dialog__chrome">
                                    <button type="button" class="lawyer-dialog__close" aria-label="Close">&times;</button>
                                    <div class="lawyer-dialog__body blocks">
                                        @if ($name !== '')
                                            <h1>{{ $name }}</h1>
                                        @endif
                                        @if ($position !== '')
                                            <h3><i>{{ $position }}</i></h3>
                                        @endif
                                        {!! $html !!}
                                    </div>
                                </div>
                            </dialog>
                        @else
                            <div class="lawyer-card__static" aria-hidden="false">
                                @if ($photoUrl)
                                    <img class="lawyer-card__img" src="{{ $photoUrl }}" alt="" width="160" height="160" loading="lazy">
                                @else
                                    <div class="lawyer-card__img lawyer-card__img--placeholder" aria-hidden="true"></div>
                                @endif
                            </div>
                            @if ($name !== '' || $position !== '')
                                <div class="lawyer-card__meta" aria-hidden="false">
                                    @if ($name !== '')<div class="lawyer-card__name">{{ $name }}</div>@endif
                                    @if ($position !== '')<div class="lawyer-card__position">{{ $position }}</div>@endif
                                </div>
                            @endif
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    <script>
        (function () {
            document.querySelectorAll('[data-lawyers-team]').forEach(function (root) {
                root.querySelectorAll('.lawyer-card__trigger').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var id = btn.getAttribute('aria-controls');
                        var d = id && document.getElementById(id);
                        if (d && typeof d.showModal === 'function') {
                            d.showModal();
                        }
                    });
                });
                root.querySelectorAll('.lawyer-dialog').forEach(function (dialog) {
                    dialog.querySelectorAll('.lawyer-dialog__close').forEach(function (c) {
                        c.addEventListener('click', function () {
                            dialog.close();
                        });
                    });
                    dialog.addEventListener('click', function (ev) {
                        if (ev.target === dialog) {
                            dialog.close();
                        }
                    });
                });
            });
        })();
    </script>
@endif
