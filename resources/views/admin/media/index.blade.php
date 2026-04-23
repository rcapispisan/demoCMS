<x-admin-layout title="Media">
    <div class="card">
        <h2>Upload image</h2>
        <p class="muted">Files are stored under <code>storage/app/public/uploads</code> and served at <code>/storage/…</code> (run <code>php artisan storage:link</code> once if links 404).</p>

        <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" id="mediaUploadForm">
            @csrf
            <label>Choose file</label>
            <input type="file" name="file" accept="image/*,.svg" required id="mediaUploadFile">
            <label>Save as (optional, no extension)</label>
            <input type="text" name="optional_basename" maxlength="120" placeholder="e.g. hero-banner — if taken, a random suffix is added" id="mediaUploadBasename">
            <button type="submit">Upload</button>
        </form>
    </div>

    @if (session('uploaded_url'))
        <div class="card">
            <h2>Last upload URL</h2>
            <label>Copy this into an image block “Image URL” field</label>
            <input id="lastUploadedUrlInput" type="text" readonly value="{{ session('uploaded_url') }}" onclick="this.select()" style="margin-bottom:8px;">
            <button type="button" onclick="copyUploadedUrl()">Copy URL</button>
        </div>
    @endif

    <div class="card">
        <h2>Recent uploads</h2>
        @if ($items === [])
            <p class="muted">No files yet. Upload an image above.</p>
        @else
            <p class="muted">Filter by filename. Hover a thumbnail for <strong>Copy URL</strong>. Click the image to copy the link. Use <strong>Delete</strong> to remove a file from the server.</p>
            <label for="mediaLibSearch" class="muted" style="display:block; margin-bottom:4px;">Search</label>
            <input type="search" id="mediaLibSearch" class="media-lib-search" placeholder="e.g. logo — matches logo, logo123, my-logoxyz…" autocomplete="off">
            <div class="media-lib-grid" id="mediaLibGrid">
                @foreach ($items as $item)
                    <div class="media-lib-item" data-filter="{{ strtolower($item['basename']) }}">
                        <button type="button" class="media-lib-tile" data-copy-url="{{ $item['url'] }}" title="Copy URL">
                            <img src="{{ $item['url'] }}" alt="" loading="lazy">
                            <span class="media-lib-overlay">Copy URL</span>
                        </button>
                        <div class="media-lib-meta">
                            <span class="media-lib-name" title="{{ $item['basename'] }}">{{ $item['basename'] }}</span>
                            <form method="post" action="{{ route('admin.media.destroy') }}" class="media-lib-delete-form" onsubmit="return confirm('Delete {{ e($item['basename']) }} from the server?');">
                                @csrf
                                <input type="hidden" name="path" value="{{ $item['path'] }}">
                                <button type="submit" class="btn-link-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        (function () {
            const root = document.getElementById('mediaLibGrid');
            if (!root) return;

            root.querySelectorAll('[data-copy-url]').forEach(function (btn) {
                btn.addEventListener('click', async function () {
                    const url = btn.getAttribute('data-copy-url') || '';
                    const ok = await copyTextToClipboard(url);
                    if (ok) {
                        showAdminToast('URL copied to clipboard');
                    } else {
                        showAdminToast('Could not copy — select the URL manually');
                    }
                });
            });

            const search = document.getElementById('mediaLibSearch');
            if (search) {
                search.addEventListener('input', function () {
                    const q = (search.value || '').trim().toLowerCase();
                    root.querySelectorAll('.media-lib-item').forEach(function (el) {
                        const f = (el.getAttribute('data-filter') || '').toLowerCase();
                        el.style.display = !q || f.includes(q) ? '' : 'none';
                    });
                });
            }
        })();

        (function () {
            const fileInput = document.getElementById('mediaUploadFile');
            const basenameInput = document.getElementById('mediaUploadBasename');
            if (!fileInput || !basenameInput) return;

            function slugify(s) {
                return (s || '')
                    .toString()
                    .replace(/\.[^/.]+$/, '') // remove extension
                    .trim()
                    .toLowerCase()
                    .replace(/['"]/g, '')
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '')
                    .slice(0, 120);
            }

            fileInput.addEventListener('change', function () {
                const f = fileInput.files && fileInput.files[0];
                if (!f) return;
                if ((basenameInput.value || '').trim() !== '') return; // don't overwrite user edits

                const suggested = slugify(f.name);
                if (suggested) basenameInput.value = suggested;
            });
        })();

        async function copyUploadedUrl() {
            const input = document.getElementById('lastUploadedUrlInput');
            if (!input) return;
            const ok = await copyTextToClipboard(input.value);
            showAdminToast(ok ? 'URL copied to clipboard' : 'Could not copy');
        }
    </script>
</x-admin-layout>
