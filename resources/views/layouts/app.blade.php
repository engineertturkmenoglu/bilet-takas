<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="{{ $metaDescription ?? 'Bilet Takas - Etkinlik biletlerini güvenle al ve sat. Letgo tarzı bilet pazar yeri.' }}">

        <title>{{ $title ?? config('app.name', 'Bilet Takas') }}</title>

        <script>
            (function() {
                const stored = localStorage.getItem('theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (stored === 'dark' || (!stored && prefersDark)) document.documentElement.classList.add('dark');
                else document.documentElement.classList.remove('dark');
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 relative transition-colors duration-200">
        <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary-100 dark:bg-primary-900/30 rounded-full mix-blend-multiply dark:mix-blend-normal filter blur-[128px] opacity-40"></div>
            <div class="absolute top-[20%] right-[-10%] w-[40%] h-[40%] bg-primary-100 dark:bg-primary-800/20 rounded-full mix-blend-multiply dark:mix-blend-normal filter blur-[128px] opacity-40"></div>
            <div class="absolute bottom-[-10%] left-[20%] w-[40%] h-[40%] bg-pink-100 dark:bg-slate-800/40 rounded-full mix-blend-multiply dark:mix-blend-normal filter blur-[128px] opacity-40"></div>
        </div>

        <div class="min-h-screen relative z-10 flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white/50 dark:bg-slate-800/80 backdrop-blur-md border-b border-white/20 dark:border-slate-700 sticky top-0 z-20 shrink-0 transition-colors duration-200">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="min-w-0 overflow-x-hidden flex-1">
                {{ $slot }}
            </main>

            <!-- Notifications -->
            @if (session('success'))
                <x-toast type="success" :message="session('success')" />
            @endif

            @if (session('error'))
                <x-toast type="error" :message="session('error')" />
            @endif
            
            @include('layouts.footer')
        </div>
        @stack('scripts')
    </body>
</html>
