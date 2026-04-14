<x-admin-layout title="Create Page">
    <div class="card">
        <form method="post" action="{{ route('admin.pages.store') }}">
            @csrf
            <div class="row">
                <div>
                    <label>Title</label>
                    <input name="title" value="{{ old('title') }}" required>
                </div>
                <div>
                    <label>Slug (optional)</label>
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

            <button type="submit">Create</button>
        </form>
    </div>
</x-admin-layout>

