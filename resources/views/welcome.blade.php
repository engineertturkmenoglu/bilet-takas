<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Bilet Takas') }}</title>
        <script>
            (function() {
                const stored = localStorage.getItem('theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (stored === 'dark' || (!stored && prefersDark)) document.documentElement.classList.add('dark');
                else document.documentElement.classList.remove('dark');
            })();
        </script>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 font-sans min-h-screen flex flex-col transition-colors duration-200">
        
        <!-- Navbar -->
        <nav x-data="{ open: false }" class="absolute w-full z-50 top-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20 sm:h-24">
                    <div class="flex-shrink-0">
                        <a href="{{ url('/') }}" class="flex items-center gap-2 sm:gap-3 group">
                            <div class="bg-white dark:bg-slate-800 p-1.5 sm:p-2 rounded-xl shadow-lg shadow-primary-900/10 group-hover:scale-105 transition-transform duration-300">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                            </div>
                            <span class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Bilet Takas</span>
                        </a>
                    </div>
                    <div class="hidden md:flex items-center gap-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary-500 transition-colors">Kontrol Paneli</a>
                            @else
                                <button type="button" onclick="typeof toggleTheme === 'function' && toggleTheme()" class="p-2 rounded-lg text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" aria-label="Tema değiştir">
                                    <span class="dark:hidden"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg></span>
                                    <span class="hidden dark:inline"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></span>
                                </button>
                                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary-500 transition-colors">Giriş Yap</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-slate-900 text-white text-sm font-semibold hover:bg-primary-600 transition-all shadow-lg hover:shadow-primary-600/30 transform hover:-translate-y-0.5">Kayıt Ol</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                    <!-- Mobil menü butonu -->
                    <div class="flex items-center md:hidden">
                        <button @click="open = !open" type="button" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition" aria-label="Menü">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" x-cloak></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <!-- Mobil açılır menü -->
                <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="md:hidden bg-white/95 dark:bg-slate-800/95 backdrop-blur border-b border-slate-200 dark:border-slate-700 shadow-lg rounded-b-xl -mx-4 sm:-mx-6 lg:-mx-8 px-4 py-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="block py-3 text-sm font-semibold text-slate-600 dark:text-slate-200 hover:text-primary-600 dark:hover:text-primary-400">Kontrol Paneli</a>
                        @else
                            <a href="{{ route('login') }}" class="block py-3 text-sm font-semibold text-slate-600 dark:text-slate-200 hover:text-primary-600 dark:hover:text-primary-400">Giriş Yap</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="block w-full text-center py-3 mt-2 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-primary-600">Kayıt Ol</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <div class="flex-1 flex flex-col">
        <!-- Hero Section -->
        <div class="relative overflow-hidden pt-28 sm:pt-32 pb-16 sm:pb-20 lg:pt-40 lg:pb-32">
            <!-- Background Elements -->
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-primary-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
            
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 shadow-sm mb-8 animate-fade-in-up">
                    <span class="flex h-2 w-2 rounded-full bg-primary-500"></span>
                    <span class="text-sm font-medium text-slate-600 dark:text-slate-300">Türkiye'nin 1 Numaralı Bilet Pazaryeri</span>
                </div>
                
                <h1 class="text-3xl sm:text-5xl lg:text-7xl font-bold tracking-tight text-slate-900 dark:text-slate-100 mb-6 sm:mb-8 max-w-4xl mx-auto leading-tight animate-fade-in-up animation-delay-100">
                    Biletlerini Güvenle <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-primary-400">Al ve Sat</span>
                </h1>
                
                <p class="text-lg lg:text-xl text-slate-600 dark:text-slate-300 mb-10 max-w-2xl mx-auto leading-relaxed animate-fade-in-up animation-delay-200">
                    Binlerce kullanıcı ile biletlerini güvenle takas et. Gizli ücret yok, anında transfer ve %100 alıcı koruması.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-in-up animation-delay-300">
                    <a href="{{ route('tickets.index') }}" class="w-full sm:w-auto px-8 py-4 rounded-full bg-slate-900 text-white font-semibold text-lg hover:bg-primary-600 transition-all shadow-xl hover:shadow-primary-600/20 transform hover:-translate-y-1">
                        Biletlere Göz At
                    </a>
                    <a href="{{ route('tickets.create') }}" class="w-full sm:w-auto px-8 py-4 rounded-full bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-600 font-semibold text-lg hover:border-slate-300 dark:hover:border-slate-500 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm hover:shadow-md">
                        Biletini Sat
                    </a>
                </div>

                <!-- Stats (gerçek veri) -->
                <div class="mt-12 sm:mt-20 grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-8 border-t border-slate-200 dark:border-slate-700 pt-8 sm:pt-12 animate-fade-in-up animation-delay-500">
                    <div>
                        <div class="text-2xl sm:text-4xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($statsSold ?? 0) }}</div>
                        <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 uppercase tracking-wide font-medium">Bilet Satıldı</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-4xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($statsAvailable ?? 0) }}</div>
                        <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 uppercase tracking-wide font-medium">Aktif İlan</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-4xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($statsUsers ?? 0) }}</div>
                        <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 uppercase tracking-wide font-medium">Üye</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-4xl font-bold text-slate-900 dark:text-slate-100">7/24</div>
                        <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 uppercase tracking-wide font-medium">Destek</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Satıştaki biletler (ziyaretçiler sadece bilet bilgisi görür, satıcı görünmez) -->
        <div id="satista-biletler" class="py-12 sm:py-20 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-200 dark:border-slate-700 transition-colors duration-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-slate-100">Şu an satışta</h2>
                        <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm sm:text-base">İçeride neler satılıyor bir göz atın. Satıcı bilgisi giriş yaptıktan sonra görünür.</p>
                    </div>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('tickets.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-primary-600 transition shrink-0">
                                Tüm ilanları gör
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-primary-600 transition shrink-0">
                                Tüm ilanlar (giriş gerekli)
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        @endauth
                    @endif
                </div>

                @if(isset($categories) && $categories->isNotEmpty())
                    <div class="flex flex-wrap gap-2 mb-6">
                        <a href="{{ url('/') }}#satista-biletler" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ !request('category_id') ? 'bg-primary-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600 hover:border-primary-500 dark:hover:border-primary-500' }}">
                            Tümü
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ url('/') }}?category_id={{ $cat->id }}#satista-biletler" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ request('category_id') == $cat->id ? 'bg-primary-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600 hover:border-primary-500 dark:hover:border-primary-500' }}">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                @if(isset($tickets) && $tickets->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($tickets as $ticket)
                            <a href="{{ route('tickets.show', $ticket) }}" class="group block bg-white dark:bg-slate-800 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 border border-slate-100 dark:border-slate-700 overflow-hidden flex flex-col h-full">
                                <div class="h-40 bg-slate-100 dark:bg-slate-700 flex items-center justify-center overflow-hidden">
                                    @if($ticket->image)
                                        <img src="{{ asset('storage/' . $ticket->image) }}" alt="{{ $ticket->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <svg class="w-14 h-14 text-primary-300/50 group-hover:text-primary-400/60 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                    @endif
                                </div>
                                <div class="p-4 flex-1 flex flex-col">
                                    <h3 class="font-bold text-slate-900 dark:text-slate-100 mb-1 line-clamp-2 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">{{ $ticket->title }}</h3>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-2 flex-1">{{ Str::limit($ticket->description, 60) }}</p>
                                    <div class="flex items-center text-slate-500 dark:text-slate-400 text-xs mt-2">
                                        <svg class="w-4 h-4 mr-1.5 text-slate-400 dark:text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ $ticket->event_date->format('d.m.Y H:i') }}
                                    </div>
                                    <div class="flex items-center text-slate-500 dark:text-slate-400 text-xs mt-0.5">
                                        <svg class="w-4 h-4 mr-1.5 text-slate-400 dark:text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                        {{ Str::limit($ticket->location, 25) }}
                                    </div>
                                    <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between">
                                        <span class="text-xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($ticket->price, 0) }} ₺</span>
                                        <span class="text-xs font-medium text-primary-600 dark:text-primary-400 group-hover:underline">Detay →</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    <p class="text-center text-slate-500 dark:text-slate-400 text-sm mt-6">Satıcıyla iletişime geçmek ve satın almak için <a href="{{ route('login') }}" class="text-primary-600 dark:text-primary-400 hover:underline font-medium">giriş yapın</a> veya <a href="{{ route('register') }}" class="text-primary-600 dark:text-primary-400 hover:underline font-medium">kayıt olun</a>.</p>
                @else
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-12 text-center border border-slate-100 dark:border-slate-700">
                        <p class="text-slate-500 dark:text-slate-400">Şu an satışta ilan yok.</p>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-block mt-4 px-5 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-xl hover:bg-primary-600 transition">İlk ilanı sen ver</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Footer -->
        @include('layouts.footer')
        </div>
    </body>
</html>
