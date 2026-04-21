@php
    /** @var \App\Models\Page $page */
    /** @var \App\Models\PageVersion|null $currentVersion */
    /** @var list<array{path: string, url: string, basename: string}> $mediaItems */
    $mediaItems = $mediaItems ?? [];
    $mediaUrls = collect($mediaItems)->pluck('url')->values()->all();
@endphp

<x-admin-layout :title="'Edit: ' . $page->title">
    <div class="card">
        <div class="muted">Page Title: <span class="pill">{{ $page->slug }}</span></div>
    </div>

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

            <div class="card" style="background:#fafafa;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <strong>Blocks</strong>
                    <div>
                        <button type="button" onclick="addBlock('paragraph')">Add paragraph</button>
                        <button type="button" onclick="addBlock('image')">Add image</button>
                        <button type="button" onclick="addBlock('carousel')">Add carousel</button>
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

    <script>
        const existingBlocks = @json(($currentVersion?->blocks ?? collect())->map(fn($b) => ['type' => $b->type, 'data' => $b->data])->values());
        const mediaIndexUrl = @json(route('admin.media.index'));
        const mediaUrls = @json($mediaUrls);
        const mediaItems = @json($mediaItems);

        let mediaPickerMode = 'image';
        let mediaPickerTargetInput = null;
        let mediaPickerCarouselTextarea = null;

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
                        <input type="hidden" data-type value="image">
                    </div>
                `;
            }

            if (type === 'carousel') {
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
                        <input data-field="interval_ms" value="${escapeHtml(String(data.interval_ms || 3500))}">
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
                    <div class="muted">Placeholders supported: [[p]]...[[/p]] and [[br]]</div>
                    <textarea data-field="html" placeholder="&lt;div&gt;...&lt;/div&gt;">${escapeHtml(data.html || '')}</textarea>
                    <input type="hidden" data-type value="html">
                </div>
            `;
        }

        function addBlock(type, data) {
            const el = document.createElement('div');
            el.innerHTML = blockTemplate(type, data);
            document.getElementById('blocks').appendChild(el.firstElementChild);
        }

        function closeMediaPicker() {
            const bd = document.getElementById('mediaPickerBackdrop');
            if (bd) bd.classList.remove('show');
            mediaPickerTargetInput = null;
            mediaPickerCarouselTextarea = null;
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
                title.textContent = mediaPickerMode === 'carousel' ? 'Add slide from uploads' : 'Choose an upload';
            }
            if (hint) {
                hint.textContent = mediaPickerMode === 'carousel'
                    ? 'Paste a URL, pick a suggestion, use Choose…, or open Media to upload more. Click a thumbnail to append { src, alt, href } to your carousel JSON. Use the search box to filter by filename.'
                    : 'Paste a URL, pick a suggestion, use Choose…, or open Media to upload more. Click a thumbnail to fill the Image URL field. Use the search box to filter by filename.';
            }

            grid.innerHTML = '';
            if (!mediaItems.length) {
                const p = document.createElement('p');
                p.className = 'muted';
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
                grid.appendChild(p);
                return;
            }

            mediaItems.forEach(function (item) {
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
            const card = btn.closest('.card');
            mediaPickerTargetInput = card.querySelector('input[data-field="src"]');
            renderMediaPickerGrid();
            document.getElementById('mediaPickerBackdrop').classList.add('show');
        }

        function openCarouselMediaPicker(btn) {
            mediaPickerMode = 'carousel';
            mediaPickerTargetInput = null;
            const card = btn.closest('.card');
            mediaPickerCarouselTextarea = card.querySelector('textarea[data-field="images_json"]');
            renderMediaPickerGrid();
            document.getElementById('mediaPickerBackdrop').classList.add('show');
        }

        function pickMediaUrl(url) {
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
                }
                if (type === 'carousel') {
                    data.interval_ms = parseInt(card.querySelector('[data-field="interval_ms"]').value || '3500', 10);
                    try {
                        data.images = JSON.parse(card.querySelector('[data-field="images_json"]').value || '[]');
                    } catch (e) {
                        data.images = [];
                    }
                }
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
            serializeBlocks();
        });

        existingBlocks.forEach(b => addBlock(b.type, b.data));
    </script>
</x-admin-layout>

