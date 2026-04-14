<x-auth-layout title="Reset Password">
    <h2>Reset password</h2>
    <form method="post" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label>Email</label>
        <input name="email" type="email" value="{{ old('email', $email) }}" required>
        <label>New password</label>
        <input name="password" type="password" required>
        <label>Confirm password</label>
        <input name="password_confirmation" type="password" required>
        <button type="submit">Reset</button>
    </form>
</x-auth-layout>

