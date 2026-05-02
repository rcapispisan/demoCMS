<x-admin-layout title="Site footer">
    <div class="card">
        <h2>Footer</h2>
        <p class="muted">Single column, left-aligned with the main content. You can use basic HTML for formatting (links, bold, lists). Line breaks are preserved. Add a <strong>Map page slug</strong> so the address row links to that page (put your Google Maps embed in an HTML block on that page).</p>

        <form method="post" action="{{ route('admin.site.footer.update') }}">
            @csrf

            <label>Location / address</label>
            <textarea name="footer_location_text" rows="4" maxlength="5000" placeholder="e.g. 7th floor, Cityland…">{{ old('footer_location_text', $settings->footer_location_text ?? '') }}</textarea>

            <label>Map page <span class="muted">(optional — slug of a published page)</span></label>
            <select name="footer_map_page_slug">
                <option value="">— No link (address not clickable) —</option>
                @foreach ($mapPageChoices as $p)
                    <option value="{{ $p->slug }}" {{ old('footer_map_page_slug', $settings->footer_map_page_slug ?? '') === $p->slug ? 'selected' : '' }}>
                        {{ $p->title }} ({{ $p->slug }})
                    </option>
                @endforeach
            </select>

            <label>Phone</label>
            <textarea name="footer_phone_text" rows="2" maxlength="2000" placeholder="Numbers, one line or several">{{ old('footer_phone_text', $settings->footer_phone_text ?? '') }}</textarea>

            <label>Email</label>
            <textarea name="footer_email_text" rows="2" maxlength="2000" placeholder="Addresses, separated as you like">{{ old('footer_email_text', $settings->footer_email_text ?? '') }}</textarea>

            <label>Copyright / bottom text <span class="muted">(shows last)</span></label>
            <textarea name="footer_top_text" rows="2" maxlength="2000" placeholder="e.g. www.fajardolawoffices.com © Fajardo Law Offices | Copyright 2005-2017">{{ old('footer_top_text', $settings->footer_top_text ?? '') }}</textarea>

            <button type="submit">Save footer</button>
        </form>
    </div>
</x-admin-layout>
