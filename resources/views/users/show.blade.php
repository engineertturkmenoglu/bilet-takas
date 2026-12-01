<x-app-layout>
    <x-slot name="title">{{ $user->name }} - Profil - Bilet Takas</x-slot>
    <div class="py-6 sm:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
            <!-- Profil kartı -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition duration-200">
                <div class="h-24 bg-gradient-to-r from-primary-500 to-primary-400"></div>
                <div class="px-4 sm:px-6 pb-6 -mt-12 relative">
                    <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                        <div class="w-24 h-24 rounded-2xl bg-white dark:bg-slate-800 border-4 border-white dark:border-slate-800 shadow-lg flex items-center justify-center text-3xl font-bold text-primary-600 dark:text-primary-400 flex-shrink-0">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $user->name }}</h1>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mt-0.5">
                                Üyelik: {{ $user->created_at->translatedFormat('F Y') }}
                            </p>
                        </div>
                        @auth
                            @if(auth()->id() !== $user->id)
                                @if(($availableTickets ?? collect())->isNotEmpty())
                                    <a href="{{ ($availableTickets->count() ?? 0) === 1 ? route('users.message', [$user, 'ticket_id' => $availableTickets->first()->id]) : route('users.message', $user) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                        Mesaj at
                                    </a>
                                @else
                                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 text-sm font-medium rounded-xl cursor-not-allowed" title="Bu kullanıcının satışta ilanı yok">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                        Satışta ilanı yok
                                    </span>
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                Mesaj atmak için giriş yap
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- İstatistikler -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 transition duration-200">
                    <div class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $ticketsListed->count() }}</div>
                    <div class="text-sm text-slate-500 dark:text-slate-400 mt-1">Toplam ilan</div>
                </div>
                <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 transition duration-200">
                    <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $ticketsSoldCount }}</div>
                    <div class="text-sm text-slate-500 dark:text-slate-400 mt-1">Satılan bilet</div>
                </div>
                <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 transition duration-200">
                    <div class="text-2xl font-bold text-primary-600 dark:text-primary-400">{{ $purchases->count() }}</div>
                    <div class="text-sm text-slate-500 dark:text-slate-400 mt-1">Aldığı bilet</div>
                </div>
                <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm border border-amber-100 dark:border-slate-700 transition duration-200">
                    <div class="text-2xl font-bold text-amber-600 dark:text-amber-400 flex items-center gap-1">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.922-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.176 0l-2.8 2.034c-.784.57-1.838-.197-1.538-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        {{ $user->trade_score ?? 0 }}
                    </div>
                    <div class="text-sm text-slate-500 dark:text-slate-400 mt-1">Ticaret puanı</div>
                </div>
            </div>

            <!-- Satışa çıkardığı biletler -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition duration-200">
                <div class="p-6 border-b border-slate-100 dark:border-slate-700">
                    <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100">Satışa çıkardığı biletler</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Geçmiş ve güncel ilanlar</p>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($ticketsListed as $ticket)
                        <div class="p-6 flex flex-wrap items-center justify-between gap-4 hover:bg-slate-50/50 dark:hover:bg-slate-700/50 transition">
                            <div class="flex items-center gap-4 min-w-0">
                                @if($ticket->image)
                                    <img src="{{ asset('storage/' . $ticket->image) }}" alt="" class="w-16 h-16 rounded-xl object-cover flex-shrink-0">
                                @else
                                    <div class="w-16 h-16 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-8 h-8 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-semibold text-slate-900 dark:text-slate-100 truncate">{{ $ticket->title }}</div>
                                    <div class="text-sm text-slate-500 dark:text-slate-400">{{ $ticket->event_date->format('d.m.Y H:i') }} · {{ $ticket->location }}</div>
                                    <div class="flex items-center gap-2 mt-1">
                                        @if($ticket->status === 'available')
                                            <span class="bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold px-2 py-0.5 rounded">Satışta</span>
                                            @if($ticket->sold_to_user_id)
                                                <span class="text-xs text-slate-400 dark:text-slate-500">—</span>
                                            @endif
                                        @else
                                            <span class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold px-2 py-0.5 rounded">Satıldı</span>
                                            @if($ticket->soldTo)
                                                <span class="text-xs text-slate-500 dark:text-slate-400">→ {{ $ticket->soldTo->name }}</span>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-lg font-bold text-slate-900 dark:text-slate-100">{{ number_format($ticket->price, 0) }} ₺</span>
                                @if($ticket->status === 'available')
                                    <a href="{{ route('tickets.show', $ticket) }}" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition">İlanı Gör</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center text-slate-500 dark:text-slate-400">
                            <svg class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                            <p>Henüz ilan yok.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Aldığı biletler / Katıldığı etkinlikler -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition duration-200">
                <div class="p-6 border-b border-slate-100 dark:border-slate-700">
                    <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100">Aldığı biletler</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Satın alıp onayladığı etkinlikler</p>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($purchases as $order)
                        <div class="p-6 flex flex-wrap items-center justify-between gap-4 hover:bg-slate-50/50 dark:hover:bg-slate-700/50 transition">
                            <div class="flex items-center gap-4 min-w-0">
                                @if($order->ticket->image)
                                    <img src="{{ asset('storage/' . $order->ticket->image) }}" alt="" class="w-16 h-16 rounded-xl object-cover flex-shrink-0">
                                @else
                                    <div class="w-16 h-16 rounded-xl bg-primary-50 dark:bg-primary-900/40 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-8 h-8 text-primary-400 dark:text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-semibold text-slate-900 dark:text-slate-100 truncate">{{ $order->ticket->title }}</div>
                                    <div class="text-sm text-slate-500 dark:text-slate-400">{{ $order->ticket->event_date->format('d.m.Y H:i') }} · {{ $order->ticket->location }}</div>
                                    <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Satıcı: <a href="{{ route('users.show', $order->ticket->user) }}" class="text-primary-600 dark:text-primary-400 hover:underline">{{ $order->ticket->user->name }}</a></div>
                                </div>
                            </div>
                            <a href="{{ route('tickets.show', $order->ticket) }}" class="px-4 py-2 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition">Detay</a>
                        </div>
                    @empty
                        <div class="p-12 text-center text-slate-500 dark:text-slate-400">
                            <svg class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            <p>Henüz satın alınan bilet yok.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
