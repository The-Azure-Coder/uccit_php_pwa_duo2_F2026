<x-login-layout>
    <x-auth-session-status class="flash-success" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="input-form-group">
            <label for="email">Email address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email')<div class="error-message">{{ $message }}</div>@enderror
        </div>
        <div class="input-form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" autocomplete="current-password" required>
            @error('password')<div class="error-message">{{ $message }}</div>@enderror
        </div>
        <div class="checkbox-form-group">
            <input type="checkbox" name="remember" id="remember" value="1">
            <label for="remember">Remember me</label>
        </div>
        <button type="submit">Sign in to dashboard</button>
        @if (Route::has('password.request'))
            <a class="login-forgot-link" href="{{ route('password.request') }}">Forgot your password?</a>
        @endif
    </form>
</x-login-layout>
