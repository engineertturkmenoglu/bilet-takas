<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if (session('error'))
        <div class="mb-4 rounded-lg border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/30 px-4 py-4 text-sm text-red-800 dark:text-red-200">
            <p class="font-bold">Giriş yapılamadı – Hesabınız yasaklanmış</p>
            <p class="mt-2">{{ session('error') }}</p>
            @if (session('ban_reason'))
                <p class="mt-3 font-semibold text-red-900 dark:text-red-100">Ban sebebi:</p>
                <p class="mt-0.5 text-red-700 dark:text-red-300">{{ session('ban_reason') }}</p>
            @endif
            @if (session('ban_days_remaining') !== null && session('ban_days_remaining') !== '')
                @if (session('ban_days_remaining') > 0)
                    <p class="mt-3 font-semibold text-red-900">
                        {{ session('ban_days_remaining') }} gün daha yasaklısınız.
                        @if (session('ban_until_date'))
                            Yasağın bitişi: {{ session('ban_until_date') }}
                        @endif
                    </p>
                @else
                    <p class="mt-3 text-red-700 dark:text-red-300">Yasağınız bugün sona eriyor ({{ session('ban_until_date') }}).</p>
                @endif
            @elseif (session('ban_until_date'))
                <p class="mt-3 text-red-700 dark:text-red-300">Yasağın bitişi: {{ session('ban_until_date') }}</p>
            @else
                <p class="mt-3 font-semibold text-red-900 dark:text-red-100">Sınırsız ban uygulanmıştır.</p>
            @endif
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" x-data="{ loading: false }" @submit="loading = true">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('E-posta Adresi')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Şifre')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 dark:border-slate-500 text-slate-900 dark:text-primary-500 shadow-sm focus:ring-slate-900 dark:focus:ring-primary-500 bg-white dark:bg-slate-700" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-slate-200">{{ __('Beni Hatırla') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-slate-200 hover:text-gray-900 dark:hover:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-slate-800 focus:ring-primary-500 transition-colors" href="{{ route('password.request') }}">
                    {{ __('Şifrenizi mi unuttunuz?') }}
                </a>
            @endif

            <x-primary-button class="ms-3 disabled:opacity-50" ::disabled="loading">
                <span x-show="!loading">{{ __('Giriş Yap') }}</span>
                <span x-show="loading" class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    {{ __('Giriş Yapılıyor...') }}
                </span>
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
