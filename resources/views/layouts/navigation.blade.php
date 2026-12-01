<nav x-data="{
    open: false,
    unreadCount: {{ $unreadMessagesCount ?? 0 }},
    init() {
        @auth
        setInterval(() => {
            fetch('{{ route('messages.unread-count') }}', { credentials: 'same-origin' })
                .then(r => r.ok ? r.json() : null)
                .then(d => { if (d && typeof d.count === 'number') this.unreadCount = d.count; })
                .catch(() => {});
        }, 10000);
        @endauth
    }
}" class="bg-white dark:bg-slate-800 border-b border-slate-100 dark:border-slate-700 sticky top-0 z-50 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ Auth::check() ? route('dashboard') : url('/') }}" class="group flex items-center gap-2.5">
                        <div class="bg-slate-900 text-white p-2 rounded-xl transition-transform duration-300 group-hover:scale-105">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                        </div>
                        <span class="text-lg font-bold text-slate-900 dark:text-white tracking-tight">Bilet Takas</span>
                    </a>
                </div>

                @guest
                <div class="hidden sm:flex items-center gap-4 sm:ms-10">
                    <a href="{{ url('/') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 px-4 py-2 rounded-lg transition-all">Ana Sayfa</a>
                    <a href="{{ url('/#satista-biletler') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 px-4 py-2 rounded-lg transition-all">Satıştaki Biletler</a>
                </div>
                @endguest

                @auth
                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex items-center h-full">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-lg transition-all border-none">
                        {{ __('Kontrol Paneli') }}
                    </x-nav-link>
                    <x-nav-link :href="route('tickets.index')" :active="request()->routeIs('tickets.index')" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-lg transition-all border-none">
                        {{ __('Etkinlikleri Keşfet') }}
                    </x-nav-link>
                    <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.index')" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-lg transition-all border-none">
                        {{ __('Üyeler') }}
                    </x-nav-link>
                    <x-nav-link :href="route('messages.index')" :active="request()->routeIs('messages.*')" class="relative text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-lg transition-all border-none">
                        {{ __('Mesajlarım') }}
                        <span x-show="unreadCount > 0" x-cloak class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 flex items-center justify-center rounded-full bg-red-500 text-white text-xs font-bold" x-text="unreadCount > 99 ? '99+' : unreadCount"></span>
                    </x-nav-link>
                    <!-- Admin Link (Visible only to admin users) -->
                    @if(Auth::user()->role === 'admin')
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-sm font-medium text-purple-600 hover:text-purple-800 px-4 py-2 hover:bg-purple-50 rounded-lg transition-all border-none">
                            {{ __('Yönetim Paneli') }}
                        </x-nav-link>
                    @endif
                </div>
                @endauth
            </div>

            @guest
            <div class="hidden sm:flex items-center gap-3">
                <button type="button" onclick="toggleTheme()" class="p-2 rounded-lg text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" aria-label="Tema değiştir">
                    <span class="dark:hidden"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg></span>
                    <span class="hidden dark:inline"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></span>
                </button>
                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary-500 transition-colors">Giriş Yap</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-slate-900 text-white text-sm font-semibold hover:bg-primary-600 transition-all shadow-sm">Kayıt Ol</a>
                @endif
            </div>
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" type="button" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition" aria-label="Menü">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path><path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" x-cloak></path></svg>
                </button>
            </div>
            @endguest

            @auth
            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <button type="button" onclick="toggleTheme()" class="mr-4 p-2 rounded-lg text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" aria-label="Tema değiştir">
                    <span class="dark:hidden"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg></span>
                    <span class="hidden dark:inline"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></span>
                </button>
                <!-- Sell Button -->
                <a href="{{ route('tickets.create') }}" class="mr-6 bg-slate-900 hover:bg-primary-600 text-white px-5 py-2.5 rounded-full text-sm font-semibold shadow-sm hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Bilet Sat
                </a>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-1 py-1 text-sm leading-4 font-medium rounded-full bg-slate-50 dark:bg-slate-700 hover:bg-slate-100 dark:hover:bg-slate-600 transition ease-in-out duration-150 border border-transparent focus:outline-none focus:ring-2 focus:ring-slate-200 dark:focus:ring-slate-600">
                             <img class="h-8 w-8 rounded-full object-cover border border-slate-200 dark:border-slate-600" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&color=14b8a6&background=ccfbf1" alt="{{ Auth::user()->name }}" />
                            <span class="hidden md:block pr-3 text-slate-700 dark:text-slate-200">{{ Auth::user()->name }}</span>
                            <svg class="hidden md:block w-4 h-4 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-gray-100 dark:border-slate-600">
                            <p class="text-xs text-gray-500 dark:text-slate-400">Oturum açıldı:</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-slate-100 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        
                        <x-dropdown-link :href="route('profile.edit')" class="px-4 py-2 text-sm text-gray-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700">
                            {{ __('Profil Ayarları') }}
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('payout.edit')" class="px-4 py-2 text-sm text-gray-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700">
                             {{ __('Ödeme Bilgileri') }}
                        </x-dropdown-link>

                        <div class="border-t border-gray-100 dark:border-slate-600 my-1"></div>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();" class="px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-slate-700 hover:text-red-700 dark:hover:text-red-300">
                                {{ __('Çıkış Yap') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (auth) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            @endauth
        </div>
    </div>

    @guest
    <!-- Guest mobile menu -->
    <div x-show="open" x-transition class="sm:hidden bg-white dark:bg-slate-800 border-b border-slate-100 dark:border-slate-700 shadow-lg">
        <div class="px-4 py-4 space-y-1">
            <button type="button" onclick="toggleTheme()" class="flex items-center gap-2 w-full py-2 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white">
                <span class="dark:hidden"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg></span>
                <span class="hidden dark:inline"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></span>
                Tema değiştir
            </button>
            <a href="{{ url('/') }}" class="block py-2 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white">Ana Sayfa</a>
            <a href="{{ url('/#satista-biletler') }}" class="block py-2 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white">Satıştaki Biletler</a>
            <a href="{{ route('login') }}" class="block py-2 text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary-500">Giriş Yap</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="block w-full text-center py-3 mt-2 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-primary-600">Kayıt Ol</a>
            @endif
        </div>
    </div>
    @endguest

    @auth
    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white dark:bg-slate-800 border-b border-slate-100 dark:border-slate-700 shadow-xl">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <button type="button" onclick="toggleTheme()" class="flex items-center gap-2 w-full px-3 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700">
                <span class="dark:hidden"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg></span>
                <span class="hidden dark:inline"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></span>
                Tema değiştir
            </button>
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="rounded-lg">
                {{ __('Kontrol Paneli') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('tickets.index')" :active="request()->routeIs('tickets.index')" class="rounded-lg">
                {{ __('Etkinlikleri Keşfet') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.index')" class="rounded-lg">
                {{ __('Üyeler') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('messages.index')" :active="request()->routeIs('messages.*')" class="rounded-lg flex items-center justify-between">
                <span>{{ __('Mesajlarım') }}</span>
                <span x-show="unreadCount > 0" x-cloak class="ml-2 min-w-[20px] h-5 px-1.5 flex items-center justify-center rounded-full bg-red-500 text-white text-xs font-bold" x-text="unreadCount > 99 ? '99+' : unreadCount"></span>
            </x-responsive-nav-link>
            @if(Auth::user()->role === 'admin')
                 <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="rounded-lg text-purple-600">
                    {{ __('Yönetim Paneli') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
            <div class="px-4 flex items-center mb-4">
                 <img class="h-10 w-10 rounded-full object-cover border border-slate-200 dark:border-slate-600 mr-3" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&color=14b8a6&background=ccfbf1" alt="{{ Auth::user()->name }}" />
                <div>
                    <div class="font-medium text-base text-slate-800 dark:text-slate-100">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="space-y-1 px-4">
                <a href="{{ route('tickets.create') }}" class="block w-full text-center bg-slate-900 text-white px-4 py-3 rounded-lg font-medium mb-4">
                    Bilet Sat
                </a>
                
                <x-responsive-nav-link :href="route('profile.edit')" class="rounded-lg">
                    {{ __('Profil') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('payout.edit')" class="rounded-lg">
                    {{ __('Ödeme Ayarları') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();" class="text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-slate-700 hover:text-red-700 dark:hover:text-red-300 rounded-lg">
                        {{ __('Çıkış Yap') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
    @endauth
</nav>
