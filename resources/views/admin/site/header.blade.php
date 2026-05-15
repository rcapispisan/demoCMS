<x-admin-layout title="Site header">
    <div class="card">
        <h2>Header</h2>
        <p class="muted">Nothing appears on the public site until you enter text or upload a logo. The logo slot shows a small “No logo” placeholder when no image is set (the old automatic <code>/logo.png</code> fallback is disabled).</p>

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
                @php
                    $pvSize = $headerLogoLayoutReady ? max(25, min(200, (int) (old('header_logo_size_percent', $settings->header_logo_size_percent ?? 100)))) : 100;
                    $pvT = $headerLogoLayoutReady ? max(0, min(49, (int) (old('header_logo_crop_top', $settings->header_logo_crop_top ?? 0)))) : 0;
                    $pvR = $headerLogoLayoutReady ? max(0, min(49, (int) (old('header_logo_crop_right', $settings->header_logo_crop_right ?? 0)))) : 0;
                    $pvB = $headerLogoLayoutReady ? max(0, min(49, (int) (old('header_logo_crop_bottom', $settings->header_logo_crop_bottom ?? 0)))) : 0;
                    $pvL = $headerLogoLayoutReady ? max(0, min(49, (int) (old('header_logo_crop_left', $settings->header_logo_crop_left ?? 0)))) : 0;
                    $pvClip = ($pvT + $pvR + $pvB + $pvL) > 0
                        ? "inset({$pvT}% {$pvR}% {$pvB}% {$pvL}%)"
                        : 'none';
                @endphp
                <p class="muted" style="margin:0 0 6px;">Current: <a href="{{ $settings->headerLogoPublicUrl() }}" target="_blank" rel="noopener">view file</a></p>
                <div style="margin-bottom:10px; max-width:100%;">
                    <img
                        src="{{ $settings->headerLogoPublicUrl() }}"
                        alt=""
                        style="display:block; width: min(280px, {{ $pvSize }}%); max-width:100%; height:auto; object-fit:contain; border-radius:0; border:1px solid #ddd; clip-path: {{ $pvClip }};"
                    >
                </div>
                <label>
                    <input type="checkbox" name="remove_header_logo" value="1" {{ old('remove_header_logo') ? 'checked' : '' }}>
                    Remove uploaded logo
                </label>
            @endif
            <input type="file" name="header_logo" accept="image/*,.svg">
            <p class="muted" style="margin-top:4px;">Upload replaces the previous header logo (if any).</p>

            @if ($headerLogoLayoutReady)
                <div class="row" style="margin-top:14px; flex-wrap:wrap; gap:12px;">
                    <div>
                        <label for="header_logo_size_percent">Logo width (% of header)</label>
                        <input id="header_logo_size_percent" type="number" name="header_logo_size_percent" min="25" max="200" step="1" value="{{ old('header_logo_size_percent', $settings->header_logo_size_percent ?? 100) }}" style="max-width:120px;">
                        <p class="muted" style="margin:4px 0 0;">25–200%. Logo is centered; not shown in a circle on the site.</p>
                    </div>
                </div>
                <p class="muted" style="margin:12px 0 6px;"><strong>Crop</strong> — trim each edge (0–49%). Uses CSS <code>clip-path</code> on the public site.</p>
                <div class="row" style="flex-wrap:wrap; gap:12px;">
                    <div>
                        <label for="header_logo_crop_top">Top %</label>
                        <input id="header_logo_crop_top" type="number" name="header_logo_crop_top" min="0" max="49" step="1" value="{{ old('header_logo_crop_top', $settings->header_logo_crop_top ?? 0) }}" style="max-width:90px;">
                    </div>
                    <div>
                        <label for="header_logo_crop_right">Right %</label>
                        <input id="header_logo_crop_right" type="number" name="header_logo_crop_right" min="0" max="49" step="1" value="{{ old('header_logo_crop_right', $settings->header_logo_crop_right ?? 0) }}" style="max-width:90px;">
                    </div>
                    <div>
                        <label for="header_logo_crop_bottom">Bottom %</label>
                        <input id="header_logo_crop_bottom" type="number" name="header_logo_crop_bottom" min="0" max="49" step="1" value="{{ old('header_logo_crop_bottom', $settings->header_logo_crop_bottom ?? 0) }}" style="max-width:90px;">
                    </div>
                    <div>
                        <label for="header_logo_crop_left">Left %</label>
                        <input id="header_logo_crop_left" type="number" name="header_logo_crop_left" min="0" max="49" step="1" value="{{ old('header_logo_crop_left', $settings->header_logo_crop_left ?? 0) }}" style="max-width:90px;">
                    </div>
                </div>
            @else
                <p class="muted" style="margin-top:12px; border:1px solid #fecaca; padding:10px; border-radius:8px; background:#fff7ed;">
                    Run <code>php artisan migrate --force</code> to enable logo size and crop controls.
                </p>
            @endif

            <p style="margin-top:18px;"><button type="submit">Save header</button></p>
        </form>
    </div>
</x-admin-layout>
