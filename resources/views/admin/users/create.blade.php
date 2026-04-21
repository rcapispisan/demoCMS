<x-admin-layout title="Create user">
    <div class="card">
        <h2>Create user</h2>
        <form method="post" action="{{ route('admin.users.store') }}">
            @csrf

            <label>Email</label>
            <input name="email" type="email" required value="{{ old('email') }}" placeholder="user@example.com">

            <div class="row">
                <div>
                    <label>Password</label>
                    <input name="password" type="password" required minlength="10">
                    <div class="muted">Minimum 10 characters</div>
                </div>
                <div>
                    <label>Confirm password</label>
                    <input name="password_confirmation" type="password" required minlength="10">
                </div>
            </div>

            <button type="submit">Create</button>
            &nbsp;
            <a href="{{ route('admin.users.index') }}">Cancel</a>
        </form>
    </div>
</x-admin-layout>

