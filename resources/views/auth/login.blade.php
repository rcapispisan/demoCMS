<x-auth-layout title="Login">
    <h2>Login</h2>
    <form method="post" action="{{ route('login.store') }}">
        @csrf
        <label>Email</label>
        <input name="email" type="email" value="{{ old('email') }}" required>
        <label>Password</label>
        <input name="password" type="password" required>
        <label>
            <input type="checkbox" name="remember" value="1"> Remember me
        </label>
        <div style="margin-top: 10px;">
            <button type="submit">Login</button>
        </div>
    </form>

    <div style="margin-top: 10px;">
        <a href="{{ route('password.request') }}">Forgot password?</a>
    </div>
</x-auth-layout>

