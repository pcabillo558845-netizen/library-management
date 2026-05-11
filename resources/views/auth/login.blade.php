v<x-guest-layout>

    <div class="auth-card-title">Welcome back</div>
    <p class="auth-card-sub">Sign in to your LibraryMS account</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" style="display:flex;flex-direction:column;gap:1.1rem">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email"
                          :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <div style="display:flex;align-items:center;justify-content:space-between">
                <x-input-label for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="auth-link" style="font-size:.75rem">
                        Forgot password?
                    </a>
                @endif
            </div>
            <x-text-input id="password" type="password" name="password"
                          required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <label style="display:flex;align-items:center;gap:.5rem;font-size:.85rem;color:var(--muted);text-transform:none;letter-spacing:0;font-weight:400;cursor:pointer">
            <input id="remember_me" type="checkbox" name="remember">
            Remember me
        </label>

        <button type="submit" class="auth-submit" style="margin-top:.25rem">
            Sign In →
        </button>
    </form>

    @if (Route::has('register'))
        <div class="auth-footer">
            Don't have an account?
            <a href="{{ route('register') }}" class="auth-link">Create one free</a>
        </div>
    @endif

</x-guest-layout>
