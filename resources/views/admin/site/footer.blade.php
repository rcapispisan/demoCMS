<x-admin-layout title="Site footer">
    <div class="card">
        <h2>Footer</h2>
        <p class="muted">Three columns of HTML. Choose whether visitors see all three columns or a single full-width column. Alignment applies to the footer content.</p>

        <form method="post" action="{{ route('admin.site.footer.update') }}">
            @csrf

            <fieldset style="border:1px solid #ddd;border-radius:6px;padding:12px;margin:12px 0;">
                <legend><strong>Column layout</strong></legend>
                <p class="muted" style="margin-top:0;">Pick <strong>All three columns</strong> for the usual grid, or one numbered option for a single full-width column (only that column’s content is shown).</p>
                @php $lay = old('footer_column_layout', $settings->footer_column_layout); @endphp
                <label><input type="radio" name="footer_column_layout" value="all" {{ $lay === 'all' ? 'checked' : '' }}> All three columns</label>
                <label><input type="radio" name="footer_column_layout" value="1" {{ $lay === '1' ? 'checked' : '' }}> Single column — column 1 only</label>
                <label><input type="radio" name="footer_column_layout" value="2" {{ $lay === '2' ? 'checked' : '' }}> Single column — column 2 only</label>
                <label><input type="radio" name="footer_column_layout" value="3" {{ $lay === '3' ? 'checked' : '' }}> Single column — column 3 only</label>
            </fieldset>

            <label>Footer alignment</label>
            @php $al = old('footer_alignment', $settings->footer_alignment); @endphp
            <select name="footer_alignment">
                <option value="left" {{ $al === 'left' ? 'selected' : '' }}>Left</option>
                <option value="center" {{ $al === 'center' ? 'selected' : '' }}>Center</option>
                <option value="right" {{ $al === 'right' ? 'selected' : '' }}>Right</option>
            </select>

            <label>Column 1 HTML</label>
            <textarea name="footer_column_1" rows="10" maxlength="20000" placeholder="HTML…">{{ old('footer_column_1', $settings->footer_column_1) }}</textarea>

            <label>Column 2 HTML</label>
            <textarea name="footer_column_2" rows="10" maxlength="20000">{{ old('footer_column_2', $settings->footer_column_2) }}</textarea>

            <label>Column 3 HTML</label>
            <textarea name="footer_column_3" rows="10" maxlength="20000">{{ old('footer_column_3', $settings->footer_column_3) }}</textarea>

            <button type="submit">Save footer</button>
        </form>
    </div>
</x-admin-layout>
