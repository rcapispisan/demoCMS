@php
    $tplOld = old('page_template', 'standard');
    $oldTeam = old('team_rows', []);
    $oldTeamKeys = array_keys($oldTeam);
    $nextTeamKey = 0;
    if ($tplOld === 'lawyers') {
        $nextTeamKey = count($oldTeamKeys) > 0 ? (max(array_map('intval', $oldTeamKeys)) + 1) : 1;
    }
@endphp
<x-admin-layout title="Create Page">
    <div class="card">
        <form method="post" action="{{ route('admin.pages.store') }}" enctype="multipart/form-data" id="createPageForm">
            @csrf
            <div class="row">
                <div>
                    <label>Title (navigation label)</label>
                    <input name="title" value="{{ old('title') }}" required>
                </div>
                <div>
                    <label>Page Title</label>
                    <input name="slug" value="{{ old('slug') }}" placeholder="home, about-us, contact">
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Navigation order</label>
                    <input type="number" name="nav_order" value="{{ old('nav_order', 0) }}" min="0">
                </div>
                <div>
                    <label>
                        <input type="checkbox" name="hide_in_navigation" value="1" {{ old('hide_in_navigation') ? 'checked' : '' }}>
                        Hide in navigation
                    </label>
                </div>
            </div>

            <label style="margin-top:8px; display:block;">
                <input type="checkbox" name="hide_page_title" value="1" {{ old('hide_page_title') ? 'checked' : '' }}>
                Hide public page title (<code>&lt;h1&gt;</code>) — use HTML / Markdown blocks for your own heading
            </label>

            <label>Page content type</label>
            <select name="page_template" id="page_template">
                <option value="standard" {{ $tplOld === 'standard' ? 'selected' : '' }}>Standard (content blocks on the next screen)</option>
                <option value="lawyers" {{ $tplOld === 'lawyers' ? 'selected' : '' }}>Lawyers / team (photos + text; line breaks show on the public site; hover or tap photo for text)</option>
            </select>
            <p class="muted" style="margin-top:4px;">Lawyers pages still support blocks below the team grid after you save.</p>

            <div id="lawyers-team-block" style="margin-top:14px; border:1px solid #e5e5e5; border-radius:6px; padding:12px; background:#fafafa; display: {{ $tplOld === 'lawyers' ? 'block' : 'none' }};">
                <strong>Team members</strong>
                <p class="muted" style="margin:4px 0 10px;">Add a row per person. Photo is optional. Bio is <strong>HTML</strong> on the site (use <code>&lt;p&gt;</code>, lists, etc.). Visitors see <em>Click to view</em> then a popout with Close.</p>
                <div id="team-rows">
                    @if ($tplOld === 'lawyers')
                        @if (count($oldTeamKeys) > 0)
                            @foreach ($oldTeamKeys as $tk)
                                @php $tk = (int) $tk; @endphp
                                <div class="card team-row" style="margin-bottom:10px;">
                                    <div style="display:flex; justify-content:space-between; align-items:center;">
                                        <span class="pill">Person</span>
                                        <button type="button" onclick="this.closest('.team-row').remove()">Remove row</button>
                                    </div>
                                    <div class="row">
                                        <div>
                                            <label>Name</label>
                                            <input name="team_rows[{{ $tk }}][name]" value="{{ old('team_rows.'.$tk.'.name') }}" maxlength="255">
                                        </div>
                                        <div>
                                            <label>Position</label>
                                            <input name="team_rows[{{ $tk }}][position]" value="{{ old('team_rows.'.$tk.'.position') }}" maxlength="255">
                                        </div>
                                    </div>
                                    <label>Photo</label>
                                    <input type="file" name="team_rows[{{ $tk }}][photo]" accept="image/*,.svg">
                                    <label>Info text</label>
                                    <textarea name="team_rows[{{ $tk }}][body_text]" rows="6" maxlength="8000" placeholder="HTML bio">{{ old('team_rows.'.$tk.'.body_text') }}</textarea>
                                </div>
                            @endforeach
                        @else
                            <div class="card team-row" style="margin-bottom:10px;">
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <span class="pill">Person</span>
                                    <button type="button" onclick="this.closest('.team-row').remove()">Remove row</button>
                                </div>
                                <div class="row">
                                    <div>
                                        <label>Name</label>
                                        <input name="team_rows[0][name]" maxlength="255">
                                    </div>
                                    <div>
                                        <label>Position</label>
                                        <input name="team_rows[0][position]" maxlength="255">
                                    </div>
                                </div>
                                <label>Photo</label>
                                <input type="file" name="team_rows[0][photo]" accept="image/*,.svg">
                                <label>Info text</label>
                                <textarea name="team_rows[0][body_text]" rows="6" maxlength="8000" placeholder="HTML bio"></textarea>
                            </div>
                        @endif
                    @endif
                </div>
                <button type="button" onclick="addTeamRow()">Add person</button>
            </div>

            <div style="border:1px solid #e5e5e5; border-radius:6px; padding:12px; margin:12px 0; background:#fafafa;">
                <strong>Vertical spacer (optional)</strong>
                <p class="muted" style="margin:4px 0 8px;">Adds invisible space on the new page’s first version—either a single line break or a fixed-height gap. You can add or change spacers later in the editor.</p>
                <label>
                    <input type="checkbox" name="add_initial_spacer" value="1" {{ old('add_initial_spacer') ? 'checked' : '' }}>
                    Add a spacer block when the page is created
                </label>
                <label>Spacer size</label>
                <select name="initial_spacer_size">
                    @php $sz = old('initial_spacer_size', '24'); @endphp
                    <option value="br" {{ $sz === 'br' ? 'selected' : '' }}>Line break only (&lt;br&gt;)</option>
                    <option value="8" {{ $sz === '8' ? 'selected' : '' }}>8 px</option>
                    <option value="12" {{ $sz === '12' ? 'selected' : '' }}>12 px</option>
                    <option value="16" {{ $sz === '16' ? 'selected' : '' }}>16 px</option>
                    <option value="24" {{ $sz === '24' ? 'selected' : '' }}>24 px</option>
                    <option value="32" {{ $sz === '32' ? 'selected' : '' }}>32 px</option>
                    <option value="48" {{ $sz === '48' ? 'selected' : '' }}>48 px</option>
                    <option value="64" {{ $sz === '64' ? 'selected' : '' }}>64 px</option>
                    <option value="96" {{ $sz === '96' ? 'selected' : '' }}>96 px</option>
                    <option value="128" {{ $sz === '128' ? 'selected' : '' }}>128 px</option>
                    <option value="200" {{ $sz === '200' ? 'selected' : '' }}>200 px</option>
                </select>
            </div>

            <button type="submit">Create</button>
        </form>
    </div>

    <script>
        (function () {
            let teamRowCounter = {{ (int) $nextTeamKey }};
            const tplSelect = document.getElementById('page_template');
            const lawyersBlock = document.getElementById('lawyers-team-block');
            const teamRows = document.getElementById('team-rows');

            function syncLawyersBlock() {
                if (!tplSelect || !lawyersBlock) return;
                const on = tplSelect.value === 'lawyers';
                lawyersBlock.style.display = on ? 'block' : 'none';
                if (on && teamRows && teamRows.querySelectorAll('.team-row').length === 0) {
                    addTeamRow();
                }
            }

            window.addTeamRow = function () {
                const i = teamRowCounter++;
                const wrap = document.getElementById('team-rows');
                const el = document.createElement('div');
                el.className = 'card team-row';
                el.style.marginBottom = '10px';
                el.innerHTML = `
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span class="pill">Person</span>
                            <button type="button" onclick="this.closest('.team-row').remove()">Remove row</button>
                        </div>
                        <div class="row">
                            <div>
                                <label>Name</label>
                                <input name="team_rows[${i}][name]" maxlength="255">
                            </div>
                            <div>
                                <label>Position</label>
                                <input name="team_rows[${i}][position]" maxlength="255">
                            </div>
                        </div>
                        <label>Photo</label>
                        <input type="file" name="team_rows[${i}][photo]" accept="image/*,.svg">
                        <label>Info text</label>
                        <textarea name="team_rows[${i}][body_text]" rows="6" maxlength="8000" placeholder="HTML bio"></textarea>`;
                wrap.appendChild(el);
            };

            if (tplSelect) {
                tplSelect.addEventListener('change', syncLawyersBlock);
                document.addEventListener('DOMContentLoaded', syncLawyersBlock);
            }
        })();
    </script>
</x-admin-layout>
