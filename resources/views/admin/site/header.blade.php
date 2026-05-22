<x-admin-layout title="Site header">
    <div class="card">
        <h2>Header</h2>
        <p class="muted">Upload a logo for the public header (above the menu, left-aligned with page content). If no logo is set, visitors see a small “No logo” placeholder.</p>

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
                @php $logoDims = $settings->headerLogoDimensions(); @endphp
                <p class="muted" style="margin:0 0 6px;">
                    Current:
                    <a href="{{ $settings->headerLogoPublicUrl() }}" target="_blank" rel="noopener">open file in new tab</a>
                    @if ($logoDims)
                        — stored size <strong>{{ $logoDims['width'] }}×{{ $logoDims['height'] }} px</strong> (this is what the site uses; not resized by the CMS)
                    @endif
                </p>
                <div style="margin-bottom:10px; padding:8px; background:#f4f4f6; border:1px solid #ddd; display:inline-block; max-width:100%;">
                    <img
                        src="{{ $settings->headerLogoPublicUrl() }}"
                        alt=""
                        @if ($logoDims)
                            width="{{ $logoDims['width'] }}"
                            height="{{ $logoDims['height'] }}"
                        @endif
                        style="display:block; width:auto; height:auto; max-width:100%; border:0;"
                    >
                </div>
                <label>
                    <input type="checkbox" name="remove_header_logo" value="1" {{ old('remove_header_logo') ? 'checked' : '' }}>
                    Remove uploaded logo
                </label>
            @endif
            <input type="file" name="header_logo" accept="image/*,.svg">
            <p class="muted" style="margin-top:4px;">Upload replaces the previous header logo (if any). The public site shows the file at its real pixel size (no stretching). Use the size you want on the page (e.g. 500×200).</p>

            <p style="margin-top:18px;"><button type="submit">Save header</button></p>
        </form>
    </div>
</x-admin-layout>
