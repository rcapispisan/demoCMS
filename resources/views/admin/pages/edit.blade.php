@php
    /** @var \App\Models\Page $page */
    /** @var \App\Models\PageVersion|null $currentVersion */
    /** @var list<array{path: string, url: string, basename: string}> $mediaItems */
    $mediaItems = $mediaItems ?? [];
    $mediaUrls = collect($mediaItems)->pluck('url')->values()->all();
@endphp

<x-admin-layout :title="'Edit: ' . $page->title">
    <div class="card">
        <div class="muted">
            Page Title: <span class="pill">{{ $page->slug }}</span>
            @if (! empty($pageTemplateEnabled))
                @if ($page->isLawyersTemplate())
                    <span class="pill" style="margin-left:8px;">Lawyers / team</span>
                @else
                    <span class="pill" style="margin-left:8px;">Standard</span>
                @endif
            @endif
        </div>
    </div>

    @if (! empty($pageTemplateEnabled))
        <div class="card">
            <h2>Page content type</h2>
            <p class="muted" style="margin-top:4px;">The team grid is <strong>not</strong> a block here — it appears in the <strong>Team listing</strong> section below when this page is set to <strong>Lawyers / team</strong>.</p>
            @error('page_template')
                <p style="color:#b91c1c;">{{ $message }}</p>
            @enderror
            <form method="post" action="{{ route('admin.pages.template.update', $page) }}" style="margin-top:10px;">
                @csrf
                <label for="page_template_select">Content type</label>
                <select name="page_template" id="page_template_select" style="max-width:420px;">
                    <option value="standard" {{ old('page_template', $page->page_template ?? 'standard') === 'standard' ? 'selected' : '' }}>Standard (blocks only in the section below)</option>
                    <option value="lawyers" {{ old('page_template', $page->page_template ?? 'standard') === 'lawyers' ? 'selected' : '' }}>Lawyers / team (team photos + text above the blocks)</option>
                </select>
                <p style="margin-top:10px;"><button type="submit">Save content type</button></p>
            </form>
        </div>
    @else
        <div class="card" style="border-color:#fecaca;">
            <strong>Page types unavailable</strong>
            <p class="muted" style="margin:8px 0 0;">Run <code>php artisan migrate --force</code> on this server to add <code>page_template</code> and team tables. Until then, all pages behave as standard block pages.</p>
        </div>
    @endif

    @if ($page->isLawyersTemplate())
        <div class="card">
            <h2>Team listing</h2>
            <p class="muted" style="margin-top:4px;">Saved separately from page versions. Bio is <strong>HTML</strong> on the site; visitors see <em>Click to view</em> on hover, then a popout with Close.</p>
            @error('team')
                <p style="color:#b91c1c;">{{ $message }}</p>
            @enderror
            <form method="post" action="{{ route('admin.pages.team.update', $page) }}" enctype="multipart/form-data" style="margin-top:12px;">
                @csrf
                <div id="team-member-rows">
                    @foreach ($page->teamMembers as $index => $m)
                        <div class="card team-member-row" style="margin-bottom:12px;background:#fafafa;">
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
                    <button type="button" onclick="addTeamMemberRow()">Add person</button>
                    <button type="submit">Save team listing</button>
                </p>
            </form>
        </div>
    @endif

    <div class="card">
        <h2>Save new version (no edit/delete; every save is a new version)</h2>
        <form method="post" action="{{ route('admin.pages.versions.store', $page) }}" id="pageForm">
            @csrf

            <datalist id="media-src-suggestions">
                @foreach ($mediaUrls as $u)
                    <option value="{{ $u }}"></option>
                @endforeach
            </datalist>

            <div class="row">
                <div>
                    <label>Title (navigation label)</label>
                    <input name="title" value="{{ old('title', $page->title) }}" required>
                </div>
                <div>
                    <label>Display title (optional)</label>
                    <input name="display_title" value="{{ old('display_title', $currentVersion?->display_title) }}">
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Navigation order</label>
                    <input type="number" name="nav_order" value="{{ old('nav_order', $page->nav_order) }}" min="0">
                </div>
                <div>
                    <label>
                        <input type="checkbox" name="hide_in_navigation" value="1" {{ old('hide_in_navigation', $page->hide_in_navigation) ? 'checked' : '' }}>
                        Hide in navigation
                    </label>
                </div>
            </div>

            <label style="margin-top:8px; display:block;">
                <input type="checkbox" name="hide_page_title" value="1" {{ old('hide_page_title', $page->hide_page_title) ? 'checked' : '' }}>
                Hide public page title (<code>&lt;h1&gt;</code>) — use HTML / Markdown blocks for your own heading
            </label>

            <div class="card" style="background:#fafafa;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <strong>Blocks</strong>
                    <div>
                        <button type="button" onclick="addBlock('paragraph')">Add paragraph</button>
                        <button type="button" onclick="addBlock('image')">Add image</button>
                        <button type="button" onclick="addBlock('carousel')">Add carousel</button>
                        <button type="button" onclick="addBlock('banner')">Add banner</button>
                        <button type="button" onclick="addBlock('button')">Add button</button>
                        <button type="button" onclick="addBlock('markdown')">Add markdown</button>
                        <button type="button" onclick="addBlock('html')">Add html</button>
                        <button type="button" onclick="addBlock('spacer')">Add spacer</button>
                    </div>
                </div>
                <div class="muted">Reorder with up/down. Carousel images are JSON for now.</div>
                <div id="blocks"></div>
            </div>

            <button type="submit">Save as new version</button>
        </form>
    </div>

    <div class="card" style="border-color:#fecaca;">
        <h2>Danger zone</h2>
        <p class="muted" style="margin-top:4px;">
            This deletes the page and <strong>all versions/history</strong>. To confirm, type the page title exactly:
            <strong>{{ $page->title }}</strong>
        </p>
        @error('confirm_title')
            <p style="color:#b91c1c; margin:8px 0 0;">{{ $message }}</p>
        @enderror
        <form method="post" action="{{ route('admin.pages.destroy', $page) }}" style="margin-top:10px;">
            @csrf
            @method('DELETE')
            <label>Type page title to confirm</label>
            <input name="confirm_title" value="{{ old('confirm_title') }}" placeholder="{{ $page->title }}" autocomplete="off">
            <p style="margin-top:10px;">
                <button type="submit" style="background:#fee2e2; border-color:#fecaca; color:#991b1b;">Delete page</button>
            </p>
        </form>
    </div>

    <div class="card">
        <h2>Undo (switch current version)</h2>
        <form method="post" action="{{ route('admin.pages.versions.setCurrent', $page) }}">
            @csrf
            <select name="page_version_id" required>
                @foreach ($versions as $v)
                    <option value="{{ $v->id }}" {{ $page->current_version_id === $v->id ? 'selected' : '' }}>
                        #{{ $v->id }} — {{ $v->created_at }} — {{ $v->title }}
                    </option>
                @endforeach
            </select>
            <button type="submit">Set current version</button>
        </form>
    </div>

    <div id="mediaPickerBackdrop" class="media-picker-backdrop" onclick="if (event.target === this) closeMediaPicker()">
        <div class="card media-picker-panel" onclick="event.stopPropagation()">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
                <strong id="mediaPickerTitle">Choose an upload</strong>
                <button type="button" onclick="closeMediaPicker()">Close</button>
            </div>
            <p class="muted" id="mediaPickerHint" style="margin:8px 0 0;">Click a thumbnail to use this image.</p>
            <label for="mediaPickerSearch" class="muted" style="display:block; margin-top:10px;">Filter by filename</label>
            <input type="search" id="mediaPickerSearch" class="media-picker-search" placeholder="e.g. logo" autocomplete="off">
            <div id="mediaPickerGrid" class="media-picker-grid"></div>
        </div>
    </div>

    @include('partials.admin-wysiwyg')

    <script>
        const existingBlocks = @json(($currentVersion?->blocks ?? collect())->map(fn($b) => ['type' => $b->type, 'data' => $b->data])->values());
        const mediaIndexUrl = @json(route('admin.media.index'));
        const mediaUrls = @json($mediaUrls);
        const mediaItems = @json($mediaItems);

        let mediaPickerMode = 'image';
        let mediaPickerTargetInput = null;
        let mediaPickerCarouselTextarea = null;
        let mediaPickerWysiwygCore = null;
        let mediaPickerWysiwygTextarea = null;

        const imageMediaExtensions = /\.(jpe?g|png|gif|webp|svg)$/i;

        function wysiwygInsertImage(target, url) {
            const safeUrl = (url || '').replace(/"/g, '&quot;');
            const html = '<img src="' + safeUrl + '" alt="" style="max-width:100%;height:auto;">';
            if (target && typeof target.insertHTML === 'function') {
                target.insertHTML(html);
                return true;
            }
            return false;
        }

        window.openAdminWysiwygMediaPicker = function (core) {
            mediaPickerMode = 'wysiwyg';
            mediaPickerTargetInput = null;
            mediaPickerCarouselTextarea = null;
            mediaPickerWysiwygCore = core;
            mediaPickerWysiwygTextarea = null;
            renderMediaPickerGrid();
            document.getElementById('mediaPickerBackdrop').classList.add('show');
        };

        window.openHtmlBlockMediaPicker = function (btn) {
            const card = btn.closest('.card');
            const ta = card ? card.querySelector('textarea[data-field="html"]') : null;
            if (!ta) return;

            mediaPickerMode = 'wysiwyg';
            mediaPickerTargetInput = null;
            mediaPickerCarouselTextarea = null;
            mediaPickerWysiwygCore = typeof window.getAdminWysiwygInsertTarget === 'function'
                ? window.getAdminWysiwygInsertTarget(ta)
                : null;
            mediaPickerWysiwygTextarea = mediaPickerWysiwygCore ? null : ta;

            if (typeof window.initAdminWysiwyg === 'function') {
                window.initAdminWysiwyg(card);
            }

            renderMediaPickerGrid();
            document.getElementById('mediaPickerBackdrop').classList.add('show');
        };

        function escapeHtml(str) {
            return (str || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]));
        }

        function blockTemplate(type, data) {
            data = data || {};

            if (type === 'paragraph') {
                return `
                    <div class="card">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span class="pill">paragraph</span>
                            <div>
                                <button type="button" onclick="moveBlock(this, -1)">Up</button>
                                <button type="button" onclick="moveBlock(this, 1)">Down</button>
                                <button type="button" onclick="removeBlock(this)">Remove</button>
                            </div>
                        </div>
                        <textarea data-field="text" placeholder="Paragraph text...">${escapeHtml(data.text || '')}</textarea>
                        <input type="hidden" data-type value="paragraph">
                    </div>
                `;
            }

            if (type === 'image') {
                const openNewTab = !!data.open_new_tab;
                return `
                    <div class="card">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span class="pill">image</span>
                            <div>
                                <button type="button" onclick="moveBlock(this, -1)">Up</button>
                                <button type="button" onclick="moveBlock(this, 1)">Down</button>
                                <button type="button" onclick="removeBlock(this)">Remove</button>
                            </div>
                        </div>
                        <label>Image URL</label>
                        <div class="muted" style="margin:0 0 4px;">Paste a URL, pick a suggestion, use <strong>Choose…</strong>, or <a href="${mediaIndexUrl}" target="_blank" rel="noopener">open Media</a> to upload more.</div>
                        <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin:0 0 10px;">
                            <input data-field="src" list="media-src-suggestions" value="${escapeHtml(data.src || '')}" placeholder="/storage/uploads/… or https://…" style="flex:1; min-width:220px; margin:0;">
                            <button type="button" onclick="openMediaPicker(this)">Choose…</button>
                        </div>
                        <label>Alt</label>
                        <input data-field="alt" value="${escapeHtml(data.alt || '')}">
                        <label>Link (optional)</label>
                        <input data-field="href" value="${escapeHtml(data.href || '')}" placeholder="https://...">
                        <label style="margin-top:8px; display:block;">
                            <input type="checkbox" data-field="open_new_tab" value="1" ${openNewTab ? 'checked' : ''}>
                            Open link in new tab
                        </label>
                        <input type="hidden" data-type value="image">
                    </div>
                `;
            }

            if (type === 'carousel') {
                const fullWidth = !!data.full_width;
                return `
                    <div class="card">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span class="pill">carousel</span>
                            <div>
                                <button type="button" onclick="moveBlock(this, -1)">Up</button>
                                <button type="button" onclick="moveBlock(this, 1)">Down</button>
                                <button type="button" onclick="removeBlock(this)">Remove</button>
                            </div>
                        </div>
                        <label>Interval ms</label>
                        <input data-field="interval_ms" value="${escapeHtml(String(data.interval_ms || 6000))}">
                        <label style="margin-top:8px; display:block;">
                            <input type="checkbox" data-field="full_width" value="1" ${fullWidth ? 'checked' : ''}>
                            Span full viewport width (otherwise stays in the centered content column)
                        </label>
                        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap;">
                            <label style="margin:0;">Images JSON (array of {src,alt,href})</label>
                            <button type="button" onclick="openCarouselMediaPicker(this)">Add image from uploads…</button>
                        </div>
                        <textarea data-field="images_json" placeholder='[{"src":"/img/a.jpg","alt":"A","href":""}]'>${escapeHtml(JSON.stringify(data.images || [], null, 2))}</textarea>
                        <input type="hidden" data-type value="carousel">
                    </div>
                `;
            }

            if (type === 'spacer') {
                const sz = String(data.size || '24');
                const sel = v => (sz === v ? ' selected' : '');
                return `
                    <div class="card">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span class="pill">spacer</span>
                            <div>
                                <button type="button" onclick="moveBlock(this, -1)">Up</button>
                                <button type="button" onclick="moveBlock(this, 1)">Down</button>
                                <button type="button" onclick="removeBlock(this)">Remove</button>
                            </div>
                        </div>
                        <p class="muted" style="margin:0 0 8px;">Adds vertical space on the public page (empty gap or a single line break).</p>
                        <label>Spacer size</label>
                        <select data-field="spacer_size">
                            <option value="br"${sel('br')}>Line break only (&lt;br&gt;)</option>
                            <option value="8"${sel('8')}>8 px</option>
                            <option value="12"${sel('12')}>12 px</option>
                            <option value="16"${sel('16')}>16 px</option>
                            <option value="24"${sel('24')}>24 px</option>
                            <option value="32"${sel('32')}>32 px</option>
                            <option value="48"${sel('48')}>48 px</option>
                            <option value="64"${sel('64')}>64 px</option>
                            <option value="96"${sel('96')}>96 px</option>
                            <option value="128"${sel('128')}>128 px</option>
                            <option value="200"${sel('200')}>200 px</option>
                        </select>
                        <input type="hidden" data-type value="spacer">
                    </div>
                `;
            }

            if (type === 'banner') {
                return `
                    <div class="card">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span class="pill">banner</span>
                            <div>
                                <button type="button" onclick="moveBlock(this, -1)">Up</button>
                                <button type="button" onclick="moveBlock(this, 1)">Down</button>
                                <button type="button" onclick="removeBlock(this)">Remove</button>
                            </div>
                        </div>
                        <div class="muted">Centered text on a blue panel (matches the site header mid-blue). Line breaks are supported.</div>
                        <textarea data-field="text" placeholder="Banner text...">${escapeHtml(data.text || '')}</textarea>
                        <input type="hidden" data-type value="banner">
                    </div>
                `;
            }

            if (type === 'button') {
                const openNewTab = !!data.open_new_tab;
                return `
                    <div class="card">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span class="pill">button</span>
                            <div>
                                <button type="button" onclick="moveBlock(this, -1)">Up</button>
                                <button type="button" onclick="moveBlock(this, 1)">Down</button>
                                <button type="button" onclick="removeBlock(this)">Remove</button>
                            </div>
                        </div>
                        <label>Button text</label>
                        <input data-field="label" value="${escapeHtml(data.label || '')}" placeholder="READ MORE">
                        <label>Link URL</label>
                        <input data-field="href" value="${escapeHtml(data.href || '')}" placeholder="https://... or /some-page">
                        <label style="margin-top:8px; display:block;">
                            <input type="checkbox" data-field="open_new_tab" value="1" ${openNewTab ? 'checked' : ''}>
                            Open link in new tab
                        </label>
                        <input type="hidden" data-type value="button">
                    </div>
                `;
            }

            if (type === 'markdown') {
                return `
                    <div class="card">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span class="pill">markdown</span>
                            <div>
                                <button type="button" onclick="moveBlock(this, -1)">Up</button>
                                <button type="button" onclick="moveBlock(this, 1)">Down</button>
                                <button type="button" onclick="removeBlock(this)">Remove</button>
                            </div>
                        </div>
                        <div class="muted" style="margin:0 0 8px;">Markdown (safe subset). Blank line = new paragraph. <strong>**bold**</strong>, <em>*italic*</em> or <em>_italic_</em>, <code style="font-size:12px;">[label](https://…)</code> links, lines starting with <code style="font-size:12px;">- </code> for bullets. Optional: [[p]]…[[/p]] and [[br]].</div>
                        <textarea data-field="markdown" rows="10" maxlength="24000" placeholder="Intro paragraph.\n\nSecond **paragraph** with a [link](https://example.com).">${escapeHtml(data.markdown || '')}</textarea>
                        <input type="hidden" data-type value="markdown">
                    </div>
                `;
            }

            // html
            return `
                <div class="card">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span class="pill">html</span>
                        <div>
                            <button type="button" onclick="moveBlock(this, -1)">Up</button>
                            <button type="button" onclick="moveBlock(this, 1)">Down</button>
                            <button type="button" onclick="removeBlock(this)">Remove</button>
                        </div>
                    </div>
                    <div class="muted">Visual editor — optional: [[p]]...[[/p]] and [[br]] placeholders</div>
                    <div style="display:flex; justify-content:flex-end; margin:0 0 6px;">
                        <button type="button" onclick="openHtmlBlockMediaPicker(this)">Insert image from uploads…</button>
                    </div>
                    <textarea class="wysiwyg-html-block" data-field="html">${escapeHtml(data.html || '')}</textarea>
                    <input type="hidden" data-type value="html">
                </div>
            `;
        }

        function addBlock(type, data) {
            const el = document.createElement('div');
            el.innerHTML = blockTemplate(type, data);
            const card = el.firstElementChild;
            document.getElementById('blocks').appendChild(card);
            if (typeof window.initAdminWysiwyg === 'function') {
                window.initAdminWysiwyg(card);
            }
        }

        function closeMediaPicker() {
            const bd = document.getElementById('mediaPickerBackdrop');
            if (bd) bd.classList.remove('show');
            mediaPickerTargetInput = null;
            mediaPickerCarouselTextarea = null;
            mediaPickerWysiwygCore = null;
            mediaPickerWysiwygTextarea = null;
        }

        function truncatePickerFilename(name, maxLen) {
            const s = (name || '').toString();
            if (s.length <= maxLen) return s;
            return s.slice(0, maxLen) + '...';
        }

        function filterMediaPicker() {
            const el = document.getElementById('mediaPickerSearch');
            const q = (el && el.value || '').trim().toLowerCase();
            document.querySelectorAll('#mediaPickerGrid .media-picker-item').forEach(function (node) {
                const f = (node.getAttribute('data-filter') || '').toLowerCase();
                node.style.display = !q || f.includes(q) ? '' : 'none';
            });
        }

        function renderMediaPickerGrid() {
            const grid = document.getElementById('mediaPickerGrid');
            const title = document.getElementById('mediaPickerTitle');
            const hint = document.getElementById('mediaPickerHint');
            const searchEl = document.getElementById('mediaPickerSearch');
            if (!grid) return;

            if (searchEl) searchEl.value = '';

            if (title) {
                if (mediaPickerMode === 'carousel') {
                    title.textContent = 'Add slide from uploads';
                } else if (mediaPickerMode === 'wysiwyg') {
                    title.textContent = 'Insert image into HTML block';
                } else {
                    title.textContent = 'Choose an upload';
                }
            }
            if (hint) {
                if (mediaPickerMode === 'carousel') {
                    hint.textContent = 'Click a thumbnail to append { src, alt, href } to your carousel JSON. Use the search box to filter by filename.';
                } else if (mediaPickerMode === 'wysiwyg') {
                    hint.textContent = 'Click a thumbnail to insert an image at the cursor in the HTML block. Use the search box to filter by filename.';
                } else {
                    hint.textContent = 'Click a thumbnail to fill the Image URL field. Use the search box to filter by filename.';
                }
            }

            grid.innerHTML = '';

            const items = mediaPickerMode === 'wysiwyg'
                ? mediaItems.filter(function (item) {
                    const bn = (item.basename || '').toString();
                    return imageMediaExtensions.test(bn);
                })
                : mediaItems;

            if (!items.length) {
                const p = document.createElement('p');
                p.className = 'muted';
                if (mediaPickerMode === 'wysiwyg') {
                    p.textContent = 'No image uploads yet. Open Media to upload images, then refresh this page.';
                } else {
                    p.appendChild(document.createTextNode('No uploads yet. Open '));
                    const a = document.createElement('a');
                    a.href = mediaIndexUrl;
                    a.target = '_blank';
                    a.rel = 'noopener';
                    a.textContent = 'Media';
                    p.appendChild(a);
                    p.appendChild(document.createTextNode(', upload files, then '));
                    const s = document.createElement('strong');
                    s.textContent = 'refresh this page';
                    p.appendChild(s);
                    p.appendChild(document.createTextNode('.'));
                }
                grid.appendChild(p);
                return;
            }

            items.forEach(function (item) {
                const wrap = document.createElement('div');
                wrap.className = 'media-picker-item';
                const bn = (item.basename || '').toString();
                wrap.setAttribute('data-filter', bn.toLowerCase());

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'media-picker-tile';
                const img = document.createElement('img');
                img.src = item.url;
                img.alt = '';
                btn.appendChild(img);
                btn.addEventListener('click', function () {
                    pickMediaUrl(item.url);
                });
                wrap.appendChild(btn);

                const cap = document.createElement('div');
                cap.className = 'media-picker-caption';
                cap.textContent = truncatePickerFilename(bn, 20);
                cap.title = bn;
                wrap.appendChild(cap);

                grid.appendChild(wrap);
            });
        }

        function openMediaPicker(btn) {
            mediaPickerMode = 'image';
            mediaPickerCarouselTextarea = null;
            mediaPickerWysiwygCore = null;
            mediaPickerWysiwygTextarea = null;
            const card = btn.closest('.card');
            mediaPickerTargetInput = card.querySelector('input[data-field="src"]');
            renderMediaPickerGrid();
            document.getElementById('mediaPickerBackdrop').classList.add('show');
        }

        function openCarouselMediaPicker(btn) {
            mediaPickerMode = 'carousel';
            mediaPickerTargetInput = null;
            mediaPickerWysiwygCore = null;
            mediaPickerWysiwygTextarea = null;
            const card = btn.closest('.card');
            mediaPickerCarouselTextarea = card.querySelector('textarea[data-field="images_json"]');
            renderMediaPickerGrid();
            document.getElementById('mediaPickerBackdrop').classList.add('show');
        }

        function pickMediaUrl(url) {
            if (mediaPickerMode === 'wysiwyg') {
                if (mediaPickerWysiwygCore && wysiwygInsertImage(mediaPickerWysiwygCore, url)) {
                    closeMediaPicker();
                    showAdminToast('Image inserted');
                    return;
                }
                if (mediaPickerWysiwygTextarea) {
                    const safeUrl = (url || '').replace(/"/g, '&quot;');
                    const html = '<img src="' + safeUrl + '" alt="" style="max-width:100%;height:auto;">';
                    mediaPickerWysiwygTextarea.value = (mediaPickerWysiwygTextarea.value || '') + html;
                    closeMediaPicker();
                    showAdminToast('Image HTML appended');
                    return;
                }
            }
            if (mediaPickerMode === 'carousel' && mediaPickerCarouselTextarea) {
                let arr = [];
                try {
                    arr = JSON.parse(mediaPickerCarouselTextarea.value || '[]');
                } catch (e) {
                    arr = [];
                }
                if (!Array.isArray(arr)) arr = [];
                arr.push({ src: url, alt: '', href: '' });
                mediaPickerCarouselTextarea.value = JSON.stringify(arr, null, 2);
                closeMediaPicker();
                showAdminToast('Slide added to carousel JSON');
                return;
            }
            if (mediaPickerTargetInput) {
                mediaPickerTargetInput.value = url;
                closeMediaPicker();
                showAdminToast('Image URL set');
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeMediaPicker();
        });

        document.getElementById('mediaPickerSearch')?.addEventListener('input', filterMediaPicker);

        function removeBlock(btn) {
            btn.closest('.card').remove();
        }

        function moveBlock(btn, dir) {
            const card = btn.closest('.card');
            const parent = card.parentElement;
            const siblings = Array.from(parent.children);
            const idx = siblings.indexOf(card);
            const nextIdx = idx + dir;
            if (nextIdx < 0 || nextIdx >= siblings.length) return;
            if (dir < 0) parent.insertBefore(card, siblings[nextIdx]);
            else parent.insertBefore(siblings[nextIdx], card);
        }

        function serializeBlocks() {
            const cards = Array.from(document.querySelectorAll('#blocks > .card'));
            const blocks = cards.map(card => {
                const type = card.querySelector('[data-type]').value;
                const data = {};

                if (type === 'paragraph') data.text = card.querySelector('[data-field="text"]').value;
                if (type === 'image') {
                    data.src = card.querySelector('[data-field="src"]').value;
                    data.alt = card.querySelector('[data-field="alt"]').value;
                    data.href = card.querySelector('[data-field="href"]').value;
                    data.open_new_tab = !!card.querySelector('[data-field="open_new_tab"]')?.checked;
                }
                if (type === 'carousel') {
                    data.interval_ms = parseInt(card.querySelector('[data-field="interval_ms"]').value || '6000', 10);
                    data.full_width = !!card.querySelector('[data-field="full_width"]')?.checked;
                    try {
                        data.images = JSON.parse(card.querySelector('[data-field="images_json"]').value || '[]');
                    } catch (e) {
                        data.images = [];
                    }
                }
                if (type === 'banner') data.text = card.querySelector('[data-field="text"]').value;
                if (type === 'button') {
                    data.label = card.querySelector('[data-field="label"]').value;
                    data.href = card.querySelector('[data-field="href"]').value;
                    data.open_new_tab = !!card.querySelector('[data-field="open_new_tab"]')?.checked;
                }
                if (type === 'markdown') data.markdown = card.querySelector('[data-field="markdown"]').value;
                if (type === 'html') data.html = card.querySelector('[data-field="html"]').value;
                if (type === 'spacer') data.size = card.querySelector('[data-field="spacer_size"]').value;

                return { type, data };
            });

            // clear old hidden inputs
            document.querySelectorAll('input[name^="blocks["]').forEach(n => n.remove());

            const form = document.getElementById('pageForm');
            blocks.forEach((b, i) => {
                const typeInput = document.createElement('input');
                typeInput.type = 'hidden';
                typeInput.name = `blocks[${i}][type]`;
                typeInput.value = b.type;
                form.appendChild(typeInput);

                Object.keys(b.data || {}).forEach(key => {
                    const val = b.data[key];
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `blocks[${i}][data][${key}]`;
                    input.value = (typeof val === 'object') ? JSON.stringify(val) : String(val ?? '');
                    form.appendChild(input);
                });
            });
        }

        document.getElementById('pageForm').addEventListener('submit', function() {
            if (typeof window.syncAdminWysiwyg === 'function') {
                window.syncAdminWysiwyg();
            }
            serializeBlocks();
        });

        function loadExistingBlocks() {
            existingBlocks.forEach(function (b) {
                addBlock(b.type, b.data);
            });
            if (typeof window.initAdminWysiwyg === 'function') {
                window.initAdminWysiwyg(document.getElementById('blocks'));
            }
            if (typeof window.flushAdminWysiwygPending === 'function') {
                window.flushAdminWysiwygPending();
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', loadExistingBlocks);
        } else {
            loadExistingBlocks();
        }
    </script>

    @if ($page->isLawyersTemplate())
        <script>
            (function () {
                let nextTeamMemberIndex = {{ $page->teamMembers->count() }};
                window.addTeamMemberRow = function () {
                    const i = nextTeamMemberIndex++;
                    const container = document.getElementById('team-member-rows');
                    if (!container) return;
                    const el = document.createElement('div');
                    el.className = 'card team-member-row';
                    el.style.marginBottom = '12px';
                    el.style.background = '#fafafa';
                    el.innerHTML = `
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
                                <textarea name="members[${i}][body_text]" rows="6" maxlength="8000" placeholder="&lt;p&gt;…&lt;/p&gt;"></textarea>
                                <label style="margin-top:8px; display:block;">
                                    <input type="checkbox" name="members[${i}][remove]" value="1"> Remove this person
                                </label>
                            </div>
                        </div>`;
                    container.appendChild(el);
                };
                document.addEventListener('DOMContentLoaded', function () {
                    const c = document.getElementById('team-member-rows');
                    if (c && c.querySelectorAll('.team-member-row').length === 0) {
                        addTeamMemberRow();
                    }
                });
            })();
        </script>
    @endif
</x-admin-layout>

