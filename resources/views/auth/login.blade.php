
<x-guest-layout>
    <div class="mb-6">
        <p class="text-xs font-bold tracking-[2px] mb-3" style="color:#8ba93e;">
            WELCOME BACK
        </p>

        <h2 class="text-3xl font-extrabold mb-2"
            style="font-family:'Plus Jakarta Sans',sans-serif;color:#183c2d;">
            Welcome Back!
        </h2>

        <p class="text-sm leading-relaxed" style="color:#849087;">
            Masuk ke akunmu dan lanjutkan perjalanan
            pengembangan potensi bersama NEXORA.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email Address" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@email.com"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-gray-300 shadow-sm"
                    style="color:#789c32;"
                    name="remember"
                >

                <span class="ms-2 text-sm text-gray-600">
                    Remember me
                </span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-sm font-semibold hover:underline"
                    style="color:#789c32;"
                >
                    Forgot password?
                </a>
            @endif

            <x-primary-button
                class="ms-3"
                style="background:#183c2d;"
            >
                Sign In →
            </x-primary-button>
        </div>
    </form>

    <div class="text-center mt-7 text-sm text-gray-500">
        Don't have an account?

        <a
            href="{{ route('register') }}"
            class="font-bold"
            style="color:#789c32;"
        >
            Create Account
        </a>
    </div>

    <div class="text-center mt-6">
        <a href="/" class="text-xs text-gray-400 hover:underline">
            ← Back to Homepage
        </a>
    </div>
</x-guest-layout>
