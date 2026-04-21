<x-admin-layout title="Create Page">
    <div class="card">
        <form method="post" action="{{ route('admin.pages.store') }}">
            @csrf
            <div class="row">
                <div>
                    <label>Title (navigation label)</label>
                    <input name="title" value="{{ old('title') }}" required>
                </div>
                <div>
                    <label>Page Title</label>
                    <input name="slug" value="{{ old('slug') }}" placeholder="home, about-us, contact">
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Navigation order</label>
                    <input type="number" name="nav_order" value="{{ old('nav_order', 0) }}" min="0">
                </div>
                <div>
                    <label>
                        <input type="checkbox" name="hide_in_navigation" value="1" {{ old('hide_in_navigation') ? 'checked' : '' }}>
                        Hide in navigation
                    </label>
                </div>
            </div>

            <div style="border:1px solid #e5e5e5; border-radius:6px; padding:12px; margin:12px 0; background:#fafafa;">
                <strong>Vertical spacer (optional)</strong>
                <p class="muted" style="margin:4px 0 8px;">Adds invisible space on the new page’s first version—either a single line break or a fixed-height gap. You can add or change spacers later in the editor.</p>
                <label>
                    <input type="checkbox" name="add_initial_spacer" value="1" {{ old('add_initial_spacer') ? 'checked' : '' }}>
                    Add a spacer block when the page is created
                </label>
                <label>Spacer size</label>
                <select name="initial_spacer_size">
                    @php $sz = old('initial_spacer_size', '24'); @endphp
                    <option value="br" {{ $sz === 'br' ? 'selected' : '' }}>Line break only (&lt;br&gt;)</option>
                    <option value="8" {{ $sz === '8' ? 'selected' : '' }}>8 px</option>
                    <option value="12" {{ $sz === '12' ? 'selected' : '' }}>12 px</option>
                    <option value="16" {{ $sz === '16' ? 'selected' : '' }}>16 px</option>
                    <option value="24" {{ $sz === '24' ? 'selected' : '' }}>24 px</option>
                    <option value="32" {{ $sz === '32' ? 'selected' : '' }}>32 px</option>
                    <option value="48" {{ $sz === '48' ? 'selected' : '' }}>48 px</option>
                    <option value="64" {{ $sz === '64' ? 'selected' : '' }}>64 px</option>
                    <option value="96" {{ $sz === '96' ? 'selected' : '' }}>96 px</option>
                    <option value="128" {{ $sz === '128' ? 'selected' : '' }}>128 px</option>
                    <option value="200" {{ $sz === '200' ? 'selected' : '' }}>200 px</option>
                </select>
            </div>

            <button type="submit">Create</button>
        </form>
    </div>
</x-admin-layout>

