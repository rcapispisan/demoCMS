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
            <input type="text" readonly value="{{ session('uploaded_url') }}" onclick="this.select()">
        </div>
    @endif

    <div class="card">
        <h2>Recent uploads</h2>
        @if ($urls === [])
            <p class="muted">No files yet. Upload an image above.</p>
        @else
            <p class="muted">Click a row to select the URL, or copy from the field.</p>
            <div style="display:flex; flex-direction:column; gap:10px;">
                @foreach ($urls as $url)
                    <div class="card" style="margin:0;">
                        <div style="display:flex; gap:12px; align-items:flex-start; flex-wrap:wrap;">
                            <img src="{{ $url }}" alt="" style="max-width:120px; max-height:80px; object-fit:contain; border:1px solid #eee;">
                            <div style="flex:1; min-width:200px;">
                                <input type="text" readonly value="{{ $url }}" onclick="this.select()" style="margin:0;">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-admin-layout>
