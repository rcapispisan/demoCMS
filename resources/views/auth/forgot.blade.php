<x-auth-layout title="Forgot Password">
    <h2>Forgot password</h2>
    <form method="post" action="{{ route('password.email') }}">
        @csrf
        <label>Email</label>
        <input name="email" type="email" value="{{ old('email') }}" required>
        <button type="submit">Send reset link</button>
    </form>

    <div style="margin-top: 10px;">
        <a href="{{ route('login') }}">Back to login</a>
    </div>
</x-auth-layout>

