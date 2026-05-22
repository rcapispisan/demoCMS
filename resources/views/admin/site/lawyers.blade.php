@php
    $defaultSlug = config('fajardo.lawyers_page_slug', 'our-lawyers');
@endphp
<x-admin-layout title="Our lawyers">
    <div class="card">
        <h2>Our lawyers</h2>
        <p class="muted">One roster for the whole site, grouped by category. Shown on the page slug you choose below (default <code>{{ $defaultSlug }}</code>). Each lawyer has their own profile page (no popout). Every category heading appears on the public page; assign each person to a category so they show under that heading.</p>

        @if (! $lawyersTableReady || ! $lawyersSlugColumnReady || ! ($lawyersCategoriesReady ?? false))
            <p style="color:#b91c1c; margin-top:10px;">Run <code>php artisan migrate --force</code> on this server for lawyer categories and profile URLs.</p>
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
                <p class="muted" style="margin:6px 0 20px;">Profile URLs: <code>/{{ $settings->lawyersPageSlug() ?? $defaultSlug }}/person-slug</code></p>

                <strong>Categories</strong>
                <p class="muted" style="margin:4px 0 10px;">e.g. Partners, Associates, Of Counsel. These headings appear on the public Our Lawyers page.</p>

                <div id="site-lawyer-category-rows">
                    @foreach ($categories as $cIndex => $cat)
                        <div class="card site-lawyer-category-row" style="margin-bottom:10px;background:#f8fafc;">
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:8px;">
                                <strong>Category</strong>
                                <div>
                                    <button type="button" onclick="moveSiteLawyerCategoryRow(this, -1)">Up</button>
                                    <button type="button" onclick="moveSiteLawyerCategoryRow(this, 1)">Down</button>
                                </div>
                            </div>
                            <input type="hidden" name="categories[{{ $cIndex }}][id]" value="{{ $cat->id }}">
                            <label>Name</label>
                            <input name="categories[{{ $cIndex }}][name]" value="{{ old('categories.'.$cIndex.'.name', $cat->name) }}" maxlength="255" style="max-width:320px;">
                            <label style="margin-top:8px; display:block;">
                                <input type="checkbox" name="categories[{{ $cIndex }}][remove]" value="1"> Remove category
                            </label>
                        </div>
                    @endforeach
                </div>
                <p style="margin:8px 0 20px;">
                    <button type="button" onclick="addSiteLawyerCategoryRow()">Add category</button>
                </p>

                <strong>People</strong>
                <p class="muted" style="margin:4px 0 10px;">Bio appears on each lawyer’s profile page. Assign each person to a category.</p>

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
                                    <label>Category</label>
                                    <select name="members[{{ $index }}][category_id]" style="max-width:280px; margin-bottom:10px;">
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ (int) old('members.'.$index.'.category_id', $m->category_id) === (int) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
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
                                    @if ($m->slug)
                                        <p class="muted" style="margin:6px 0 0; font-size:12px;">Profile: <code>/{{ $settings->lawyersPageSlug() ?? $defaultSlug }}/{{ $m->slug }}</code></p>
                                    @endif
                                    <label>Replace photo</label>
                                    <input type="file" name="members[{{ $index }}][photo]" accept="image/*,.svg">
                                    <label>Info text</label>
                                    <textarea name="members[{{ $index }}][body_text]" rows="6" maxlength="8000">{{ old('members.'.$index.'.body_text', $m->body_text) }}</textarea>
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
                    const lawyerCategories = @json($categories->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values());
                    let nextLawyerIndex = {{ $members->count() }};
                    let nextCategoryIndex = {{ $categories->count() }};

                    function categorySelectHtml(selectedId) {
                        return lawyerCategories.map(function (c) {
                            const sel = String(selectedId) === String(c.id) ? ' selected' : '';
                            return '<option value="' + c.id + '"' + sel + '>' + escapeHtml(c.name) + '</option>';
                        }).join('');
                    }

                    function escapeHtml(s) {
                        return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');
                    }

                    function renumberRows(containerId, rowClass, fieldPrefix) {
                        const container = document.getElementById(containerId);
                        if (!container) return;
                        container.querySelectorAll('.' + rowClass).forEach(function (row, idx) {
                            row.querySelectorAll('[name^="' + fieldPrefix + '["]').forEach(function (input) {
                                const n = input.getAttribute('name');
                                if (!n) return;
                                input.setAttribute('name', n.replace(new RegExp(fieldPrefix + '\\[\\d+\\]'), fieldPrefix + '[' + idx + ']'));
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
                        renumberRows('site-lawyer-rows', 'site-lawyer-row', 'members');
                    };

                    window.moveSiteLawyerCategoryRow = function (btn, dir) {
                        const row = btn.closest('.site-lawyer-category-row');
                        const container = document.getElementById('site-lawyer-category-rows');
                        if (!row || !container) return;
                        const siblings = Array.from(container.querySelectorAll('.site-lawyer-category-row'));
                        const idx = siblings.indexOf(row);
                        const nextIdx = idx + dir;
                        if (nextIdx < 0 || nextIdx >= siblings.length) return;
                        if (dir < 0) container.insertBefore(row, siblings[nextIdx]);
                        else container.insertBefore(siblings[nextIdx], row);
                        renumberRows('site-lawyer-category-rows', 'site-lawyer-category-row', 'categories');
                    };

                    window.addSiteLawyerCategoryRow = function () {
                        const i = nextCategoryIndex++;
                        const container = document.getElementById('site-lawyer-category-rows');
                        if (!container) return;
                        const el = document.createElement('div');
                        el.className = 'card site-lawyer-category-row';
                        el.style.marginBottom = '10px';
                        el.style.background = '#f8fafc';
                        el.innerHTML = `
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:8px;">
                                <strong>Category</strong>
                                <div>
                                    <button type="button" onclick="moveSiteLawyerCategoryRow(this, -1)">Up</button>
                                    <button type="button" onclick="moveSiteLawyerCategoryRow(this, 1)">Down</button>
                                </div>
                            </div>
                            <label>Name</label>
                            <input name="categories[${i}][name]" maxlength="255" style="max-width:320px;">
                            <label style="margin-top:8px; display:block;">
                                <input type="checkbox" name="categories[${i}][remove]" value="1"> Remove category
                            </label>`;
                        container.appendChild(el);
                        renumberRows('site-lawyer-category-rows', 'site-lawyer-category-row', 'categories');
                    };

                    window.addSiteLawyerRow = function () {
                        const i = nextLawyerIndex++;
                        const container = document.getElementById('site-lawyer-rows');
                        if (!container) return;
                        const defaultCatId = lawyerCategories.length ? lawyerCategories[0].id : '';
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
                                    <label>Category</label>
                                    <select name="members[${i}][category_id]" style="max-width:280px; margin-bottom:10px;">${categorySelectHtml(defaultCatId)}</select>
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
                                    <textarea name="members[${i}][body_text]" rows="6" maxlength="8000" placeholder="&lt;p&gt;…&lt;/p&gt;"></textarea>
                                    <label style="margin-top:8px; display:block;">
                                        <input type="checkbox" name="members[${i}][remove]" value="1"> Remove this person
                                    </label>
                                </div>
                            </div>`;
                        container.appendChild(el);
                        renumberRows('site-lawyer-rows', 'site-lawyer-row', 'members');
                    };

                    document.addEventListener('DOMContentLoaded', function () {
                        const catContainer = document.getElementById('site-lawyer-category-rows');
                        if (catContainer && catContainer.querySelectorAll('.site-lawyer-category-row').length === 0) {
                            addSiteLawyerCategoryRow();
                        }
                    });
                })();
            </script>
        @endif
    </div>
</x-admin-layout>
