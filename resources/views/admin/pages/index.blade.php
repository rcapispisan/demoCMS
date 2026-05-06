<x-admin-layout title="Pages">
    <div class="card">
        <a href="{{ route('admin.pages.create') }}">Create new page</a>
    </div>

    <div class="card">
        <h2>Pages</h2>
        <table width="100%" cellpadding="6" cellspacing="0" border="0">
            <thead>
                <tr>
                    <th align="left">Order</th>
                    <th align="left">Title (navigation label)</th>
                    <th align="left">Page Title</th>
                    <th align="left">Nav</th>
                    <th align="left"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pages as $page)
                    <tr>
                        <td>{{ $page->nav_order }}</td>
                        <td>{{ $page->title }}</td>
                        <td><span class="pill">{{ $page->slug }}</span></td>
                        <td>
                            @if ($page->hide_in_navigation)
                                <span class="pill">hidden</span>
                            @else
                                <span class="pill">visible</span>
                            @endif
                        </td>
                        <td style="white-space:nowrap;">
                            <a href="{{ route('admin.pages.edit', $page) }}">Edit / Versions</a>
                            <form method="post" action="{{ route('admin.pages.destroy', $page) }}" style="display:inline;" onsubmit="return confirm('Delete this page and all its versions? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="margin-left:8px; background:#fee2e2; border-color:#fecaca; color:#991b1b;">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin-layout>

