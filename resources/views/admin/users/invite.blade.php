<x-admin-layout title="Invite user">
    <div class="card">
        <h2>Invite user</h2>
        <form method="post" action="{{ route('admin.users.invite.store') }}">
            @csrf
            <label>Email</label>
            <input name="email" type="email" required placeholder="user@example.com">
            <button type="submit">Send invite</button>
        </form>
        <div class="muted">
            The invite email includes a link to set a password. You can also use “forgot password” to bootstrap a user.
        </div>
    </div>

    <div class="card">
        <h2>Recent invitations</h2>
        <table width="100%" cellpadding="6" cellspacing="0" border="0">
            <thead>
                <tr>
                    <th align="left">Email</th>
                    <th align="left">Accepted</th>
                    <th align="left">Created</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invitations as $inv)
                    <tr>
                        <td>{{ $inv->email }}</td>
                        <td>{{ $inv->accepted_at ? 'yes' : 'no' }}</td>
                        <td>{{ $inv->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin-layout>

