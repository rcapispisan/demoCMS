<x-auth-layout title="Accept Invitation">
    <h2>Accept invitation</h2>
    <div style="margin-bottom: 10px;">
        Invited email: <strong>{{ $email }}</strong>
    </div>

    <form method="post" action="{{ route('invite.accept.store', ['token' => $token]) }}">
        @csrf
        <label>Your name</label>
        <input name="name" value="{{ old('name') }}" required>
        <label>Password</label>
        <input name="password" type="password" required>
        <label>Confirm password</label>
        <input name="password_confirmation" type="password" required>
        <button type="submit">Create account</button>
    </form>
</x-auth-layout>

