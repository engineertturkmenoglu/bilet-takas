<x-app-layout>
    <x-slot name="title">Kontrol Paneli - Bilet Takas</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Kontrol Paneli') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Welcome Card -->
                <div class="bg-gradient-to-br from-primary-500 to-primary-400 text-white overflow-hidden shadow-lg shadow-primary-200 sm:rounded-2xl p-6 relative">
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold mb-1">Hoş Geldin, {{ Auth::user()->name }}!</h3>
                        <p class="text-primary-100 opacity-90">Etkinlik yolculuğun burada başlıyor.</p>
                        <div class="mt-6">
                            <a href="{{ route('tickets.index') }}" class="inline-flex items-center bg-white/20 hover:bg-white/30 backdrop-blur transition px-4 py-2 rounded-lg text-sm font-semibold">
                                Bilet Ara
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                    <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-4 translate-y-4">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path></svg>
                    </div>
                </div>

                <!-- Stats 1 -->
                <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm shadow-slate-200 dark:shadow-none sm:rounded-2xl p-6 border border-slate-100 dark:border-slate-700 flex flex-col justify-between transition duration-200">
                    <div>
                        <div class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Satılan Biletler</div>
                        <div class="text-3xl font-extrabold text-slate-900 dark:text-slate-100 mt-2">{{ Auth::user()->tickets()->where('status', 'sold')->count() }}</div>
                    </div>
                    <div class="mt-4 flex items-center text-sm text-green-600 dark:text-green-400">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        <span>Toplam Kazanç</span>
                    </div>
                </div>

                <!-- Stats 2 -->
                <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm shadow-slate-200 dark:shadow-none sm:rounded-2xl p-6 border border-slate-100 dark:border-slate-700 flex flex-col justify-between transition duration-200">
                    <div>
                        <div class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Satın Alınanlar</div>
                        <div class="text-3xl font-extrabold text-slate-900 dark:text-slate-100 mt-2">{{ Auth::user()->orders()->whereIn('status', ['buyer_confirmed', 'paid', 'transferred'])->count() }}</div>
                    </div>
                    <div class="mt-4 flex items-center text-sm text-blue-600 dark:text-blue-400">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <span>Etkinliklere Hazır</span>
                    </div>
                </div>
            </div>

            <!-- Onay Bekleyen: Satıcı sizi alıcı olarak işaretledi – siz onaylayana kadar "Onay bekliyor" -->
            @if($pendingConfirmations->isNotEmpty())
            <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 shadow-sm sm:rounded-2xl overflow-hidden transition-colors duration-200">
                <div class="p-6 border-b border-amber-200 dark:border-amber-700">
                    <h3 class="text-lg font-bold text-amber-900 dark:text-amber-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Bu bileti aldınız mı?
                        <span class="bg-amber-200 dark:bg-amber-700 text-amber-900 dark:text-amber-100 text-xs font-bold px-2 py-0.5 rounded-full">Onay bekliyor</span>
                    </h3>
                    <p class="text-sm text-amber-800 dark:text-amber-200/90 mt-1">Satıcı sizi alıcı olarak işaretledi. <strong>Evet, aldım</strong> derseniz bilet "Satın aldığım biletler" listenize eklenir; <strong>Hayır</strong> derseniz bu istek iptal olur ve bilet tekrar satışa döner.</p>
                </div>
                <div class="divide-y divide-amber-200 dark:divide-amber-700">
                    @foreach($pendingConfirmations as $order)
                        <div class="p-4 sm:p-6 flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-800/50 flex items-center justify-center text-amber-700 dark:text-amber-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900 dark:text-slate-100">{{ $order->ticket->title }}</div>
                                    <div class="text-sm text-slate-500 dark:text-slate-400">{{ $order->ticket->user->name }} sizi alıcı olarak işaretledi · {{ number_format($order->total_amount, 2) }} ₺</div>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2 w-full sm:w-auto">
                                <form action="{{ route('orders.confirm-buyer', $order) }}" method="POST" class="inline flex-1 sm:flex-none min-w-[120px]">
                                    @csrf
                                    <button type="submit" class="w-full sm:w-auto px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition">Evet, aldım</button>
                                </form>
                                <form action="{{ route('orders.deny-buyer', $order) }}" method="POST" class="inline flex-1 sm:flex-none min-w-[120px]" onsubmit="return confirm('Bu bileti almadığınızı onaylıyor musunuz?');">
                                    @csrf
                                    <button type="submit" class="w-full sm:w-auto px-4 py-2.5 border border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 transition">Hayır</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Satın Aldığım Biletler -->
            @if($myPurchasedTickets->isNotEmpty())
            <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100 dark:border-slate-700 p-6 transition-colors duration-200">
                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-4">Satın Aldığım Biletler</h3>
                <div class="space-y-4">
                    @foreach($myPurchasedTickets as $order)
                        <a href="{{ route('tickets.show', $order->ticket) }}" class="block p-4 rounded-xl border border-slate-100 dark:border-slate-600 hover:border-primary-200 dark:hover:border-primary-600 hover:bg-slate-50/50 dark:hover:bg-slate-700/50 transition">
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-primary-100 dark:bg-primary-900/40 flex items-center justify-center text-primary-600 dark:text-primary-400 flex-shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 dark:text-slate-100">{{ $order->ticket->title }}</div>
                                        <div class="text-sm text-slate-500 dark:text-slate-400">{{ $order->ticket->event_date->format('d.m.Y H:i') }} · {{ $order->ticket->location }}</div>
                                        <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Satıcı: {{ $order->ticket->user->name }}</div>
                                    </div>
                                </div>
                                <span class="text-primary-600 dark:text-primary-400 text-sm font-semibold">Detay →</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Action Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                 <a href="{{ route('tickets.index') }}" class="group block bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm hover:shadow-md transition border border-slate-100 dark:border-slate-700 hover:border-primary-100 dark:hover:border-primary-700 transition-colors duration-200">
                    <div class="flex items-center">
                        <div class="bg-primary-50 dark:bg-primary-900/40 text-primary-600 dark:text-primary-400 p-3 rounded-xl group-hover:bg-primary-600 group-hover:text-white transition mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 dark:text-slate-100">Mevcut Biletleri İncele</h4>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Konser, spor ve etkinlik biletlerini keşfet.</p>
                        </div>
                    </div>
                 </a>

                 <a href="{{ route('tickets.create') }}" class="group block bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm hover:shadow-md transition border border-slate-100 dark:border-slate-700 hover:border-emerald-100 dark:hover:border-emerald-700 transition-colors duration-200">
                    <div class="flex items-center">
                        <div class="bg-emerald-50 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 p-3 rounded-xl group-hover:bg-emerald-600 group-hover:text-white transition mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 dark:text-slate-100">Yeni Bilet Sat</h4>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kullanmadığın biletini hemen satışa çıkar.</p>
                        </div>
                    </div>
                 </a>
            </div>

            <!-- My Tickets & Sales History -->
            <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100 dark:border-slate-700 p-6 transition-colors duration-200">
                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-4">Biletlerim ve Satış Durumu</h3>
                
                @if($myTickets->isEmpty())
                    <p class="text-slate-500 dark:text-slate-400 text-sm">Henüz bir bilet satışa çıkarmadınız.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                            <thead class="bg-slate-50 dark:bg-slate-700/50 text-xs uppercase text-slate-500 dark:text-slate-400 font-semibold">
                                <tr>
                                    <th class="px-6 py-3">Bilet Başlığı</th>
                                    <th class="px-6 py-3">Alıcı (Kim Aldı?)</th>
                                    <th class="px-6 py-3">Durum / Tarih</th>
                                    <th class="px-6 py-3">Not</th>
                                    <th class="px-6 py-3 text-right">İşlem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                                @foreach($myTickets as $ticket)
                                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/50 transition">
                                        <td class="px-6 py-4 font-medium text-slate-900 dark:text-slate-100">
                                            {{ $ticket->title }}
                                            <div class="text-xs font-normal text-slate-500 dark:text-slate-400">{{ number_format($ticket->price, 2) }} ₺</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($ticket->status === 'sold' && $ticket->soldTo)
                                                <div class="flex items-center">
                                                    <img class="h-6 w-6 rounded-full object-cover border border-slate-200 dark:border-slate-600 mr-2" src="https://ui-avatars.com/api/?name={{ urlencode($ticket->soldTo->name) }}&color=7F9CF5&background=EBF4FF" alt="{{ $ticket->soldTo->name }}" />
                                                    <div>
                                                        <div class="font-bold text-slate-800 dark:text-slate-100">{{ $ticket->soldTo->name }}</div>
                                                        <div class="text-[10px] text-slate-400 dark:text-slate-500">{{ $ticket->soldTo->email }}</div>
                                                    </div>
                                                </div>
                                            @elseif($ticket->status === 'sold')
                                                <span class="text-slate-400 dark:text-slate-500 text-xs italic">Alıcı belirtilmedi</span>
                                            @else
                                                <span class="text-slate-400 dark:text-slate-500 text-xs italic">Henüz satın alınmadı</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($ticket->status === 'available')
                                                <span class="bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold px-2 py-1 rounded">Satışta</span>
                                            @elseif($ticket->status === 'sold')
                                                @php $pendingConfirm = $ticket->order && $ticket->order->status === 'pending_buyer_confirm'; @endphp
                                                @if($pendingConfirm)
                                                    <span class="bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 text-xs font-bold px-2 py-1 rounded">Onay bekliyor</span>
                                                    <div class="text-[10px] text-amber-700 dark:text-amber-400 mt-1">Alıcı onayı bekleniyor</div>
                                                @else
                                                    <span class="bg-slate-100 dark:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs font-bold px-2 py-1 rounded">Satıldı</span>
                                                    <div class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">
                                                        {{ $ticket->updated_at->format('d.m.Y H:i') }}
                                                    </div>
                                                @endif
                                            @else
                                                <span class="bg-gray-100 dark:bg-slate-700 text-gray-800 dark:text-slate-200 text-xs font-bold px-2 py-1 rounded">{{ $ticket->status }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($ticket->status === 'sold')
                                                @if($ticket->order && $ticket->order->status === 'pending_buyer_confirm')
                                                    <span class="text-amber-600 dark:text-amber-400 text-xs">Alıcı onayı bekleniyor</span>
                                                @else
                                                    <span class="text-slate-500 dark:text-slate-400 text-xs">Satıldı (Letgo tarzı)</span>
                                                @endif
                                            @else
                                                <span class="text-slate-400 dark:text-slate-500">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('tickets.show', $ticket) }}" class="text-primary-600 dark:text-primary-400 hover:text-primary-900 dark:hover:text-primary-300 font-semibold text-xs">Detay</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
