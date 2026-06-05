@php
    $logoSizePercent = old('header_logo_size_percent', $settings->headerLogoSizePercent());
    $logoDims = $settings->header_logo_path ? $settings->headerLogoDimensions() : null;
@endphp
<x-admin-layout title="Site header">
    <div class="card">
        <h2>Header</h2>
        <p class="muted">Upload a logo for the public header (left-aligned, above the menu). Adjust display size with the percentage control — the file itself is not modified.</p>

        <form method="post" action="{{ route('admin.site.header.update') }}" enctype="multipart/form-data">
            @csrf

            {{-- Public header text fields: hidden in admin UI only (inputs still post on save). Remove the `hidden` wrapper to edit again. --}}
            <div hidden aria-hidden="true">
                <label>Top text <span class="muted">(above the logo / title row)</span></label>
                <textarea name="header_top_text" rows="3" maxlength="5000" placeholder="Optional — only shows when saved with text">{{ old('header_top_text', $settings->header_top_text) }}</textarea>

                <label>Main title <span class="muted">(large line next to logo)</span></label>
                <input type="text" name="header_brand_title" maxlength="255" value="{{ old('header_brand_title', $settings->header_brand_title) }}" placeholder="Optional — e.g. firm name in caps">

                <label>Subtitle <span class="muted">(smaller line under main title)</span></label>
                <input type="text" name="header_brand_subtitle" maxlength="500" value="{{ old('header_brand_subtitle', $settings->header_brand_subtitle) }}" placeholder="Optional — e.g. tagline">

                <label>Bottom text <span class="muted">(below logo / title row, above the rule line)</span></label>
                <textarea name="header_bottom_text" rows="3" maxlength="5000" placeholder="Optional — only shows when saved with text">{{ old('header_bottom_text', $settings->header_bottom_text) }}</textarea>
            </div>

            <label>Logo image</label>
            @if ($settings->header_logo_path)
                <p class="muted" style="margin:0 0 6px;">
                    Current:
                    <a href="{{ $settings->headerLogoPublicUrl() }}" target="_blank" rel="noopener">open file</a>
                    @if ($logoDims)
                        — file size <strong>{{ $logoDims['width'] }}×{{ $logoDims['height'] }} px</strong>
                    @endif
                </p>
                <div class="header-logo-admin" style="display:flex; flex-direction:column; align-items:flex-start; gap:10px; width:100%; max-width:100%; margin-bottom:10px;">
                    <div id="header-logo-preview-wrap" style="padding:12px; background:#0c131d; border:1px solid #ddd; max-width:100%;">
                        <img
                            id="header-logo-preview"
                            src="{{ $settings->headerLogoPublicUrl() }}"
                            alt=""
                            @if ($logoDims)
                                data-base-width="{{ $logoDims['width'] }}"
                                data-base-height="{{ $logoDims['height'] }}"
                                width="{{ (int) round($logoDims['width'] * $logoSizePercent / 100) }}"
                                height="{{ (int) round($logoDims['height'] * $logoSizePercent / 100) }}"
                            @endif
                            style="display:block; width:auto; height:auto; max-width:100%; border:0;"
                        >
                    </div>
                    <label style="display:inline-flex; align-items:center; gap:8px; margin:0;">
                        <input type="checkbox" name="remove_header_logo" value="1" {{ old('remove_header_logo') ? 'checked' : '' }}>
                        Remove uploaded logo
                    </label>
                </div>
            @endif
            <input type="file" name="header_logo" accept="image/*,.svg" style="width:auto; max-width:100%;">
            <p class="muted" style="margin-top:4px;">Upload replaces the previous header logo (if any).</p>

            <label for="header_logo_size_percent" style="margin-top:14px;">Display size (% of file pixels)</label>
            <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap; max-width:420px;">
                <input
                    type="number"
                    id="header_logo_size_percent"
                    name="header_logo_size_percent"
                    min="25"
                    max="400"
                    step="1"
                    value="{{ $logoSizePercent }}"
                    style="width:100px; margin:0;"
                >
                <span class="muted">100 = actual size, 50 = half, 200 = double (proportional — nothing cropped)</span>
            </div>
            @error('header_logo_size_percent')
                <p style="color:#b91c1c;">{{ $message }}</p>
            @enderror

            <p style="margin-top:18px;"><button type="submit">Save header</button></p>
        </form>
    </div>

    @if ($settings->header_logo_path && $logoDims)
        <script>
            (function () {
                const input = document.getElementById('header_logo_size_percent');
                const img = document.getElementById('header-logo-preview');
                if (!input || !img) return;
                const baseW = parseInt(img.getAttribute('data-base-width') || '0', 10);
                const baseH = parseInt(img.getAttribute('data-base-height') || '0', 10);
                function updatePreview() {
                    let pct = parseInt(input.value || '100', 10);
                    if (isNaN(pct)) pct = 100;
                    pct = Math.max(25, Math.min(400, pct));
                    if (baseW > 0) {
                        img.width = Math.max(1, Math.round(baseW * pct / 100));
                    }
                    if (baseH > 0) {
                        img.height = Math.max(1, Math.round(baseH * pct / 100));
                    }
                }
                input.addEventListener('input', updatePreview);
                input.addEventListener('change', updatePreview);
            })();
        </script>
    @endif
</x-admin-layout>
