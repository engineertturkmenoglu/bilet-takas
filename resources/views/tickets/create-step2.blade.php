<x-app-layout>
    <div class="py-6 sm:py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100 dark:border-slate-700 transition-colors duration-200">
                <div class="p-4 sm:p-8">
                    <div class="mb-8 border-b border-slate-100 dark:border-slate-700 pb-6">
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Adım 2/2 – Hesap oluştur</h2>
                        <p class="text-slate-500 dark:text-slate-400 mt-1">Hesap bilgilerini gir; biletin hemen satışa çıkacak.</p>
                    </div>

                    @php $draft = session('ticket_draft'); @endphp
                    @if($draft)
                    <div class="mb-8 p-4 rounded-xl bg-slate-50 dark:bg-slate-700/50 border border-slate-100 dark:border-slate-600">
                        <h3 class="text-sm font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wide mb-3">Girdiğin bilet</h3>
                        @if(!empty($draft['category_id']))
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ \App\Models\Category::find($draft['category_id'])?->name ?? '' }}</p>
                        @endif
                        <p class="font-bold text-slate-800 dark:text-slate-100">{{ $draft['title'] ?? '' }}</p>
                        <p class="text-slate-600 dark:text-slate-400 text-sm mt-1">{{ number_format($draft['price'] ?? 0, 0) }} ₺</p>
                        @if(!empty($draft['event_date']))
                            <p class="text-slate-500 dark:text-slate-400 text-sm mt-0.5">{{ date('d.m.Y H:i', strtotime($draft['event_date'] ?? '')) }} · {{ $draft['city'] ?? '' }} · {{ $draft['location'] ?? '' }}</p>
                        @endif
                        <a href="{{ route('tickets.create') }}" class="inline-block mt-3 text-sm text-primary-600 dark:text-primary-400 hover:underline font-medium">Bilet bilgilerini değiştir</a>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('tickets.store') }}" class="space-y-6" x-data="{ loading: false }" @submit="loading = true">
                        @csrf

                        <div>
                            <x-input-label for="name" :value="__('Ad Soyad')" />
                            <x-text-input id="name" class="block mt-1 w-full p-3" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="email" :value="__('E-posta Adresi')" />
                            <x-text-input id="email" class="block mt-1 w-full p-3" type="email" name="email" :value="old('email')" required autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="password" :value="__('Şifre')" />
                            <x-text-input id="password" class="block mt-1 w-full p-3" type="password" name="password" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="password_confirmation" :value="__('Şifre (Tekrar)')" />
                            <x-text-input id="password_confirmation" class="block mt-1 w-full p-3" type="password" name="password_confirmation" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <p class="text-sm text-slate-500 dark:text-slate-400">Zaten üye misin? <a href="{{ route('login') }}" class="text-primary-600 dark:text-primary-400 hover:underline font-medium">Giriş yap</a></p>

                        <div class="flex items-center gap-4 pt-4">
                            <x-primary-button class="w-full justify-center py-3 text-base" ::disabled="loading">
                                <span x-show="!loading">{{ __('Hesap Oluştur ve Bileti Yayınla') }}</span>
                                <span x-show="loading" class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    {{ __('İşleniyor...') }}
                                </span>
                            </x-primary-button>

                            <a href="{{ route('tickets.create') }}" class="w-full inline-flex items-center justify-center px-4 py-3 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-xl font-semibold text-xs text-gray-700 dark:text-slate-200 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-slate-600 transition">
                                {{ __('Geri') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
