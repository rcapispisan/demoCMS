@php
    $defaultSlug = config('fajardo.lawyers_page_slug', 'our-lawyers');
@endphp
<x-admin-layout title="Our lawyers">
    <div class="card">
        <h2>Our lawyers</h2>
        <p class="muted">Same idea as <strong>Header</strong> and <strong>Footer</strong>: one roster for the whole site. It appears on the page whose slug you choose below (default <code>{{ $defaultSlug }}</code>), above that page’s blocks.</p>

        @if (! $lawyersTableReady || ! $lawyersSlugColumnReady)
            <p style="color:#b91c1c; margin-top:10px;">Run <code>php artisan migrate --force</code> on this server to create the <code>site_lawyers</code> table and settings column.</p>
        @else
            @error('schema')
                <p style="color:#b91c1c;">{{ $message }}</p>
            @enderror
            @error('lawyers')
                <p style="color:#b91c1c;">{{ $message }}</p>
            @enderror

            <form method="post" action="{{ route('admin.site.lawyers.update') }}" enctype="multipart/form-data" style="margin-top:12px;">
                @csrf

                <label>Page that shows this roster <span class="muted">(must match a page under Pages)</span></label>
                <select name="lawyers_page_slug">
                    <option value="">Default: <code>{{ $defaultSlug }}</code></option>
                    @foreach ($pageChoices as $p)
                        <option value="{{ $p->slug }}" {{ old('lawyers_page_slug', $settings->lawyers_page_slug ?? '') === $p->slug ? 'selected' : '' }}>
                            {{ $p->title }} ({{ $p->slug }})
                        </option>
                    @endforeach
                </select>
                <p class="muted" style="margin:6px 0 16px;">Example: pick <strong>lawyers-team</strong> here if that is the page you use in navigation.</p>

                <strong>People</strong>
                <p class="muted" style="margin:4px 0 10px;">Bio is <strong>HTML</strong> on the public site (e.g. <code>&lt;p&gt;</code>, <code>&lt;ul&gt;</code>, <code>&lt;strong&gt;</code>). Visitors see <em>Click to view</em> on hover, then a full popout with <strong>Close</strong> (only trusted editors should paste HTML).</p>

                <div id="site-lawyer-rows">
                    @foreach ($members as $index => $m)
                        <div class="card site-lawyer-row" style="margin-bottom:12px;background:#fafafa;">
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:8px;">
                                <strong>Person</strong>
                                <div>
                                    <button type="button" onclick="moveSiteLawyerRow(this, -1)">Up</button>
                                    <button type="button" onclick="moveSiteLawyerRow(this, 1)">Down</button>
                                </div>
                            </div>
                            <input type="hidden" name="members[{{ $index }}][id]" value="{{ $m->id }}">
                            <div style="display:flex; gap:14px; flex-wrap:wrap; align-items:flex-start;">
                                @if ($m->photoPublicUrl())
                                    <div style="flex-shrink:0;">
                                        <img src="{{ $m->photoPublicUrl() }}" alt="" style="width:72px;height:72px;object-fit:cover;border-radius:50%;border:1px solid #ddd;">
                                    </div>
                                @endif
                                <div style="flex:1; min-width:200px;">
                                    <div class="row">
                                        <div>
                                            <label>Name</label>
                                            <input name="members[{{ $index }}][name]" value="{{ old('members.'.$index.'.name', $m->name) }}" maxlength="255">
                                        </div>
                                        <div>
                                            <label>Position</label>
                                            <input name="members[{{ $index }}][position]" value="{{ old('members.'.$index.'.position', $m->position) }}" maxlength="255">
                                        </div>
                                    </div>
                                    <label>Replace photo</label>
                                    <input type="file" name="members[{{ $index }}][photo]" accept="image/*,.svg">
                                    <label>Info text</label>
                                    <textarea name="members[{{ $index }}][body_text]" rows="6" maxlength="8000" placeholder="&lt;p&gt;…&lt;/p&gt;">{{ old('members.'.$index.'.body_text', $m->body_text) }}</textarea>
                                    <label style="margin-top:8px; display:block;">
                                        <input type="checkbox" name="members[{{ $index }}][remove]" value="1"> Remove this person
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p style="margin-top:10px;">
                    <button type="button" onclick="addSiteLawyerRow()">Add person</button>
                    <button type="submit">Save</button>
                </p>
            </form>

            <script>
                (function () {
                    let nextLawyerIndex = {{ $members->count() }};

                    function renumberSiteLawyerRows() {
                        const container = document.getElementById('site-lawyer-rows');
                        if (!container) return;
                        const rows = Array.from(container.querySelectorAll('.site-lawyer-row'));
                        rows.forEach(function (row, idx) {
                            row.querySelectorAll('[name^="members["]').forEach(function (input) {
                                const n = input.getAttribute('name');
                                if (!n) return;
                                input.setAttribute('name', n.replace(/members\[\d+]/, 'members[' + idx + ']'));
                            });
                        });
                    }

                    window.moveSiteLawyerRow = function (btn, dir) {
                        const row = btn.closest('.site-lawyer-row');
                        const container = document.getElementById('site-lawyer-rows');
                        if (!row || !container) return;
                        const siblings = Array.from(container.querySelectorAll('.site-lawyer-row'));
                        const idx = siblings.indexOf(row);
                        const nextIdx = idx + dir;
                        if (nextIdx < 0 || nextIdx >= siblings.length) return;
                        if (dir < 0) container.insertBefore(row, siblings[nextIdx]);
                        else container.insertBefore(siblings[nextIdx], row);
                        renumberSiteLawyerRows();
                    };

                    window.addSiteLawyerRow = function () {
                        const i = nextLawyerIndex++;
                        const container = document.getElementById('site-lawyer-rows');
                        if (!container) return;
                        const el = document.createElement('div');
                        el.className = 'card site-lawyer-row';
                        el.style.marginBottom = '12px';
                        el.style.background = '#fafafa';
                        el.innerHTML = `
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:8px;">
                                <strong>Person</strong>
                                <div>
                                    <button type="button" onclick="moveSiteLawyerRow(this, -1)">Up</button>
                                    <button type="button" onclick="moveSiteLawyerRow(this, 1)">Down</button>
                                </div>
                            </div>
                            <div style="display:flex; gap:14px; flex-wrap:wrap; align-items:flex-start;">
                                <div style="flex:1; min-width:200px;">
                                    <div class="row">
                                        <div>
                                            <label>Name</label>
                                            <input name="members[${i}][name]" maxlength="255">
                                        </div>
                                        <div>
                                            <label>Position</label>
                                            <input name="members[${i}][position]" maxlength="255">
                                        </div>
                                    </div>
                                    <label>Photo</label>
                                    <input type="file" name="members[${i}][photo]" accept="image/*,.svg">
                                    <label>Info text</label>
                                    <textarea name="members[${i}][body_text]" rows="6" maxlength="8000" placeholder="HTML bio, e.g. &lt;p&gt;…&lt;/p&gt;"></textarea>
                                    <label style="margin-top:8px; display:block;">
                                        <input type="checkbox" name="members[${i}][remove]" value="1"> Remove this person
                                    </label>
                                </div>
                            </div>`;
                        container.appendChild(el);
                        renumberSiteLawyerRows();
                    };
                    document.addEventListener('DOMContentLoaded', function () {
                        const c = document.getElementById('site-lawyer-rows');
                        if (c && c.querySelectorAll('.site-lawyer-row').length === 0) {
                            addSiteLawyerRow();
                        } else {
                            renumberSiteLawyerRows();
                        }
                    });
                })();
            </script>
        @endif
    </div>
</x-admin-layout>
