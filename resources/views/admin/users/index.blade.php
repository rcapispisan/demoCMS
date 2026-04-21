<x-admin-layout title="Users">
    <div class="card">
        <a href="{{ route('admin.users.create') }}">Create user</a>
    </div>

    <div class="card">
        <h2>Users</h2>
        <table width="100%" cellpadding="6" cellspacing="0" border="0">
            <thead>
                <tr>
                    <th align="left">Email</th>
                    <th align="left">Created</th>
                    <th align="left"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->email }}</td>
                        <td class="muted">{{ $user->created_at?->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user) }}">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 12px;">
            {{ $users->links() }}
        </div>
    </div>
</x-admin-layout>

