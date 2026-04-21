<x-admin-layout title="Site header">
    <div class="card">
        <h2>Header</h2>
        <p class="muted">Logo (optional), top text, and bottom text. Firm name lines stay as shown for now; your texts appear above and below that block.</p>

        <form method="post" action="{{ route('admin.site.header.update') }}" enctype="multipart/form-data">
            @csrf

            <label>Top text <span class="muted">(above logo / name row)</span></label>
            <textarea name="header_top_text" rows="3" maxlength="5000" placeholder="Optional line above the logo and firm name…">{{ old('header_top_text', $settings->header_top_text) }}</textarea>

            <label>Logo image</label>
            @if ($settings->header_logo_path)
                <p class="muted" style="margin:0 0 6px;">Current: <a href="{{ $settings->headerLogoPublicUrl() }}" target="_blank" rel="noopener">view file</a></p>
                <div style="margin-bottom:10px;">
                    <img src="{{ $settings->headerLogoPublicUrl() }}" alt="" style="max-height:64px;border-radius:8px;border:1px solid #ddd;">
                </div>
            @endif
            <input type="file" name="header_logo" accept="image/*,.svg">
            <p class="muted" style="margin-top:4px;">Upload replaces the previous header logo. Falls back to <code>/logo.png</code> or the default mark if none.</p>

            <label>Bottom text <span class="muted">(below logo / name row, above the rule line)</span></label>
            <textarea name="header_bottom_text" rows="3" maxlength="5000" placeholder="Optional line under the firm name…">{{ old('header_bottom_text', $settings->header_bottom_text) }}</textarea>

            <button type="submit">Save header</button>
        </form>
    </div>
</x-admin-layout>
