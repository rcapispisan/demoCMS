<x-admin-layout title="Site header">
    <div class="card">
        <h2>Header</h2>
        <p class="muted">Nothing appears on the public site until you enter text or upload a logo. The logo slot shows a small “No logo” placeholder when no image is set (the old automatic <code>/logo.png</code> fallback is disabled).</p>

        <form method="post" action="{{ route('admin.site.header.update') }}" enctype="multipart/form-data">
            @csrf

            <label>Top text <span class="muted">(above the logo / title row)</span></label>
            <textarea name="header_top_text" rows="3" maxlength="5000" placeholder="Optional — only shows when saved with text">{{ old('header_top_text', $settings->header_top_text) }}</textarea>

            <label>Logo image</label>
            @if ($settings->header_logo_path)
                <p class="muted" style="margin:0 0 6px;">Current: <a href="{{ $settings->headerLogoPublicUrl() }}" target="_blank" rel="noopener">view file</a></p>
                <div style="margin-bottom:10px;">
                    <img src="{{ $settings->headerLogoPublicUrl() }}" alt="" style="max-height:64px;border-radius:8px;border:1px solid #ddd;">
                </div>
                <label>
                    <input type="checkbox" name="remove_header_logo" value="1" {{ old('remove_header_logo') ? 'checked' : '' }}>
                    Remove uploaded logo
                </label>
            @endif
            <input type="file" name="header_logo" accept="image/*,.svg">
            <p class="muted" style="margin-top:4px;">Upload replaces the previous header logo (if any).</p>

            <label>Main title <span class="muted">(large line next to logo)</span></label>
            <input type="text" name="header_brand_title" maxlength="255" value="{{ old('header_brand_title', $settings->header_brand_title) }}" placeholder="Optional — e.g. firm name in caps">

            <label>Subtitle <span class="muted">(smaller line under main title)</span></label>
            <input type="text" name="header_brand_subtitle" maxlength="500" value="{{ old('header_brand_subtitle', $settings->header_brand_subtitle) }}" placeholder="Optional — e.g. tagline">

            <label>Bottom text <span class="muted">(below logo / title row, above the rule line)</span></label>
            <textarea name="header_bottom_text" rows="3" maxlength="5000" placeholder="Optional — only shows when saved with text">{{ old('header_bottom_text', $settings->header_bottom_text) }}</textarea>

            <button type="submit">Save header</button>
        </form>
    </div>
</x-admin-layout>
