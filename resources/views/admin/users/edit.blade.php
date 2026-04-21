<x-admin-layout title="Edit user">
    <div class="card">
        <h2>Edit user</h2>
        <form method="post" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <label>Email</label>
            <input name="email" type="email" required value="{{ old('email', $user->email) }}">

            <div class="card" style="background: #fafafa;">
                <strong>Change password (optional)</strong>
                <div class="muted">Leave blank to keep current password.</div>
                <div class="row" style="margin-top: 8px;">
                    <div>
                        <label>New password</label>
                        <input name="password" type="password" minlength="10">
                    </div>
                    <div>
                        <label>Confirm new password</label>
                        <input name="password_confirmation" type="password" minlength="10">
                    </div>
                </div>
            </div>

            <button type="submit">Save</button>
            &nbsp;
            <a href="{{ route('admin.users.index') }}">Back</a>
        </form>
    </div>

    <div class="card">
        <h2>Danger zone</h2>
        <form method="post" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?');">
            @csrf
            @method('DELETE')
            <button type="submit" style="background:#b00020;color:#fff;border:0;padding:8px 12px;border-radius:6px;">
                Delete user
            </button>
        </form>
        <div class="muted">You can’t delete the account you’re currently logged in as.</div>
    </div>
</x-admin-layout>

