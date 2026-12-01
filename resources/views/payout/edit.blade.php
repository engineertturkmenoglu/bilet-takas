<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Ödeme Ayarları') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-slate-800 shadow sm:rounded-lg border border-slate-200/50 dark:border-slate-700 transition duration-200">
                <div class="max-w-xl">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-slate-100">
                                {{ __('Satıcı Ödeme Bilgileri') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600 dark:text-slate-400">
                                {{ __("Biletleriniz satıldığında ödemenizi alabilmek için lütfen geçerli bir IBAN girin. Bilet satışı yapmadan önce bu alanı doldurmanız zorunludur.") }}
                            </p>
                        </header>

                            @if ($user->iban_verified_at)
                                <div class="bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-md p-4 mb-6 flex items-start gap-3">
                                    <svg class="w-5 h-5 text-green-500 dark:text-green-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <div>
                                        <h3 class="text-sm font-medium text-green-800 dark:text-green-200">Onaylı Satıcı Hesabı</h3>
                                        <p class="text-xs text-green-600 dark:text-green-300 mt-1">IBAN sahipliğiniz banka tarafından doğrulandı. Artık güvenle satış yapabilirsiniz.</p>
                                    </div>
                                </div>
                            @endif

                            <form method="post" action="{{ route('payout.update') }}" class="mt-6 space-y-6">
                                @csrf
                                @method('patch')

                                <div>
                                    <x-input-label for="iban_owner" :value="__('Hesap Sahibi Adı Soyadı')" />
                                    <x-text-input id="iban_owner" name="iban_owner" type="text" class="mt-1 block w-full" :value="old('iban_owner', $user->iban_owner)" required placeholder="Örn: Ahmet Yılmaz" />
                                    <x-input-error class="mt-2" :messages="$errors->get('iban_owner')" />
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Banka hesabındaki isimle birebir aynı olmalıdır.</p>
                                </div>

                                <div>
                                    <x-input-label for="iban" :value="__('IBAN (TR)')" />
                                    <div class="relative">
                                        <x-text-input id="iban" name="iban" type="text" class="mt-1 block w-full uppercase pl-12" :value="old('iban', $user->iban)" required placeholder="0000 0000 0000 0000 0000 0000" />
                                        <div class="absolute left-0 top-1 bottom-0 flex items-center justify-center w-10 mt-1 bg-slate-100 dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-l-md text-slate-500 dark:text-slate-400 font-bold text-sm">
                                            TR
                                        </div>
                                    </div>
                                    <x-input-error class="mt-2" :messages="$errors->get('iban')" />
                                </div>

                                <div class="flex items-center gap-4">
                                    <x-primary-button>{{ __('Doğrula ve Kaydet') }}</x-primary-button>

                                    @if (session('status') === 'payout-updated')
                                        <p
                                            x-data="{ show: true }"
                                            x-show="show"
                                            x-transition
                                            x-init="setTimeout(() => show = false, 2000)"
                                            class="text-sm text-gray-600 dark:text-slate-400"
                                        >{{ __('Kaydedildi.') }}</p>
                                    @endif
                                </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
