<x-app-layout>
    <div class="py-12 bg-slate-50">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8">
                <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center text-sm text-slate-500 hover:text-slate-800 transition">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Bilet Detayına Dön
                </a>
            </div>

            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100 grid md:grid-cols-5">
                
                <!-- Order Summary (Left/Top) -->
                <div class="md:col-span-2 bg-slate-50 p-8 border-r border-slate-100 flex flex-col justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-6">Sipariş Özeti</h3>
                        
                        <div class="flex gap-4 mb-6">
                            <div class="w-16 h-16 bg-white rounded-lg border border-slate-200 flex items-center justify-center flex-shrink-0">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 leading-tight line-clamp-2">{{ $ticket->title }}</h4>
                                <div class="text-xs text-slate-500 mt-1">{{ $ticket->event_date->format('d M Y, H:i') }}</div>
                            </div>
                        </div>

                        <div class="space-y-4 pt-6 border-t border-slate-200">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600">Bilet Fiyatı</span>
                                <span class="font-medium text-slate-900">{{ number_format($ticket->price, 2) }} ₺</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600 flex items-center">
                                    Hizmet Bedeli (%3)
                                    <svg class="w-4 h-4 ml-1 text-slate-400 cursor-help" title="Platform altyapı ve güvenlik hizmet bedeli" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </span>
                                <span class="font-medium text-slate-900">{{ number_format($ticket->price * 0.03, 2) }} ₺</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-200 mt-6">
                        <div class="flex justify-between items-end">
                            <span class="text-sm font-bold text-slate-800">Toplam Tutar</span>
                            <span class="text-3xl font-bold text-primary-600">{{ number_format($ticket->price * 1.03, 2) }} <span class="text-lg text-primary-400">₺</span></span>
                        </div>
                    </div>
                </div>

                <!-- Payment Form (Right/Bottom) -->
                <div class="md:col-span-3 p-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6">Ödeme Bilgileri</h2>
                    
                    <form method="POST" action="{{ route('tickets.purchase', $ticket) }}" x-data="{ loading: false }" @submit="loading = true">
                        @csrf
                        
                        <div class="space-y-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Kart Üzerindeki İsim</label>
                                <input type="text" name="card_holder" class="w-full rounded-xl border-slate-200 focus:border-primary-500 focus:ring-primary-500 py-3 px-4" placeholder="Ad Soyad" required>
                                @error('card_holder') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Kart Numarası</label>
                                <div class="relative">
                                    <input type="text" name="card_number" class="w-full rounded-xl border-slate-200 focus:border-primary-500 focus:ring-primary-500 py-3 px-4 pl-12" placeholder="0000 0000 0000 0000" maxlength="19" required>
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                        </svg>
                                    </div>
                                </div>
                                @error('card_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Son Kullanma Tarihi</label>
                                    <input type="text" name="expiry_date" class="w-full rounded-xl border-slate-200 focus:border-primary-500 focus:ring-primary-500 py-3 px-4" placeholder="AA/YY" maxlength="5" required>
                                    @error('expiry_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">CVV / CVC</label>
                                    <div class="relative">
                                        <input type="text" name="cvv" class="w-full rounded-xl border-slate-200 focus:border-primary-500 focus:ring-primary-500 py-3 px-4" placeholder="123" maxlength="3" required>
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none group">
                                             <svg class="h-5 w-5 text-slate-400 cursor-help" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                    </div>
                                    @error('cvv') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <button type="submit" class="w-full bg-slate-900 hover:bg-primary-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-slate-900/10 hover:shadow-primary-600/30 transition-all transform hover:-translate-y-0.5 flex items-center justify-center disabled:opacity-50" ::disabled="loading">
                                <span x-show="!loading" class="flex items-center">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    {{ number_format($ticket->price * 1.03, 2) }} ₺ Öde ve Bitir
                                </span>
                                <span x-show="loading" class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    İşlem Yapılıyor...
                                </span>
                            </button>
                            <p class="text-xs text-center text-slate-400 mt-4 flex items-center justify-center">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                                Ödemeniz 256-bit SSL ile korunmaktadır.
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
