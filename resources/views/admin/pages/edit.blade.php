@php
    /** @var \App\Models\Page $page */
    /** @var \App\Models\PageVersion|null $currentVersion */
    /** @var list<string> $mediaUrls */
    $mediaUrls = $mediaUrls ?? [];
@endphp

<x-admin-layout :title="'Edit: ' . $page->title">
    <div class="card">
        <div class="muted">Slug: <span class="pill">{{ $page->slug }}</span></div>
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
                    <label>Title (nav label)</label>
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

    <script>
        const existingBlocks = @json(($currentVersion?->blocks ?? collect())->map(fn($b) => ['type' => $b->type, 'data' => $b->data])->values());
        const mediaIndexUrl = @json(route('admin.media.index'));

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
                        <div class="muted" style="margin:0 0 4px;">Paste a URL, pick a recent upload from the list, or <a href="${mediaIndexUrl}" target="_blank" rel="noopener">open Media</a> to upload and copy.</div>
                        <input data-field="src" list="media-src-suggestions" value="${escapeHtml(data.src || '')}" placeholder="/storage/uploads/… or https://…">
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
                        <label>Images JSON (array of {src,alt,href})</label>
                        <textarea data-field="images_json" placeholder='[{"src":"/img/a.jpg","alt":"A","href":""}]'>${escapeHtml(JSON.stringify(data.images || [], null, 2))}</textarea>
                        <input type="hidden" data-type value="carousel">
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

