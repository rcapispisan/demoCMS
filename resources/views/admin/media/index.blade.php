<x-admin-layout title="Media">
    <div class="card">
        <h2>Upload image</h2>
        <p class="muted">Files are stored under <code>storage/app/public/uploads</code> and served at <code>/storage/…</code> (run <code>php artisan storage:link</code> once if links 404).</p>

        <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data">
            @csrf
            <label>Choose file</label>
            <input type="file" name="file" accept="image/*,.svg" required>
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
        @if ($urls === [])
            <p class="muted">No files yet. Upload an image above.</p>
        @else
            <p class="muted">Hover a thumbnail to see <strong>Copy URL</strong>. Click the image to copy the link to your clipboard.</p>
            <div class="media-lib-grid" id="mediaLibGrid">
                @foreach ($urls as $url)
                    <button type="button" class="media-lib-tile" data-copy-url="{{ $url }}" title="Copy URL">
                        <img src="{{ $url }}" alt="" loading="lazy">
                        <span class="media-lib-overlay">Copy URL</span>
                    </button>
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
        })();

        async function copyUploadedUrl() {
            const input = document.getElementById('lastUploadedUrlInput');
            if (!input) return;
            const ok = await copyTextToClipboard(input.value);
            showAdminToast(ok ? 'URL copied to clipboard' : 'Could not copy');
        }
    </script>
</x-admin-layout>
