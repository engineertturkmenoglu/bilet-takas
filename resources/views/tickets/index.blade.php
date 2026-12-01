<x-app-layout>
    <x-slot name="title">Etkinlikleri Keşfet - Bilet Takas</x-slot>
    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-slate-800 dark:text-slate-100">Etkinlikleri Keşfet</h2>
                    <p class="text-slate-500 dark:text-slate-400 mt-1">Güvenilir satıcılardan biletleri incele ve satın al.</p>
                </div>
                <a href="{{ route('tickets.create') }}" class="group inline-flex items-center justify-center px-6 py-3 text-base font-medium text-white transition-all duration-200 bg-primary-600 rounded-lg hover:bg-primary-700 shadow-lg shadow-primary-500/30 hover:shadow-primary-600/40 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Bilet Sat
                </a>
            </div>

            <form method="GET" action="{{ route('tickets.index') }}" class="mb-10 p-6 bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm transition-colors duration-200">
                <h3 class="text-sm font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wide mb-4">Ara & Filtrele</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
                    <div class="lg:col-span-2">
                        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Arama</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Başlık, açıklama, lokasyon..." class="w-full rounded-xl border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 py-2.5 px-4 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Kategori</label>
                        <select name="category_id" class="w-full rounded-xl border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 py-2.5 px-4 text-sm">
                            <option value="">Tümü</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">İl</label>
                        <select name="city" class="w-full rounded-xl border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 py-2.5 px-4 text-sm">
                            <option value="">Tüm iller</option>
                            @foreach($cities ?? [] as $city)
                                <option value="{{ $city }}" {{ request('city') === $city ? 'selected' : '' }}>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Min Fiyat (₺)</label>
                        <input type="number" name="price_min" value="{{ request('price_min') }}" min="0" step="1" placeholder="0" class="w-full rounded-xl border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 py-2.5 px-4 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Max Fiyat (₺)</label>
                        <input type="number" name="price_max" value="{{ request('price_max') }}" min="0" step="1" placeholder="—" class="w-full rounded-xl border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 py-2.5 px-4 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Etkinlik Tarihi (Başlangıç)</label>
                        <input type="date" name="event_from" value="{{ request('event_from') }}" class="w-full rounded-xl border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 py-2.5 px-4 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Etkinlik Tarihi (Bitiş)</label>
                        <input type="date" name="event_to" value="{{ request('event_to') }}" class="w-full rounded-xl border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 py-2.5 px-4 text-sm">
                    </div>
                </div>
                <div class="mt-4 flex gap-2">
                    <button type="submit" class="px-5 py-2.5 bg-slate-900 dark:bg-slate-700 text-white text-sm font-semibold rounded-xl hover:bg-primary-600 transition">Filtrele</button>
                    <a href="{{ route('tickets.index') }}" class="px-5 py-2.5 border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition">Temizle</a>
                </div>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($tickets as $ticket)
                    <div class="group relative bg-white dark:bg-slate-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-100 dark:border-slate-700 overflow-hidden flex flex-col h-full">
                        <!-- Card Header / Image -->
                        <div class="h-48 bg-slate-100 dark:bg-slate-700 flex items-center justify-center overflow-hidden">
                            @if($ticket->image)
                                <img src="{{ asset('storage/' . $ticket->image) }}" alt="{{ $ticket->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <svg class="w-16 h-16 text-primary-300/50 group-hover:text-primary-400/60 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                            @endif
                        </div>

                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex justify-between items-start mb-4">
                                <span class="bg-primary-50 dark:bg-primary-900/40 text-primary-700 dark:text-primary-300 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">{{ $ticket->category?->name ?? 'Bilet' }}</span>
                                <span class="text-slate-400 dark:text-slate-500 text-xs flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $ticket->created_at->diffForHumans() }}
                                </span>
                            </div>
                            
                            <h4 class="text-xl font-bold text-slate-800 dark:text-slate-100 mb-2 line-clamp-1 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">{{ $ticket->title }}</h4>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 line-clamp-2 flex-1">{{ $ticket->description }}</p>

                            <div class="flex items-center text-slate-500 dark:text-slate-400 text-sm mb-2">
                                @if($ticket->city)
                                    <span class="inline-flex items-center mr-3">
                                        <svg class="w-4 h-4 mr-1.5 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        {{ $ticket->city }}
                                    </span>
                                @endif
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1.5 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ $ticket->event_date->format('d M Y, H:i') }}
                                </span>
                            </div>

                            <div class="pt-6 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between">
                                <div class="flex flex-col">
                                    <span class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold">Fiyat</span>
                                    <span class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ number_format($ticket->price, 2) }} ₺</span>
                                </div>
                                <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center justify-center px-4 py-2 bg-slate-800 dark:bg-slate-700 hover:bg-primary-600 text-white text-sm font-semibold rounded-lg transition-colors group-hover:shadow-lg group-hover:shadow-primary-500/30">
                                    Detaylar
                                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($tickets->isEmpty())
                <div class="bg-white dark:bg-slate-800 rounded-3xl p-16 text-center shadow-lg shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 max-w-2xl mx-auto transition-colors duration-200">
                    <div class="mb-8 relative inline-block">
                        <div class="absolute inset-0 bg-primary-200 dark:bg-primary-800 rounded-full blur-2xl opacity-20 animate-pulse"></div>
                        <svg class="w-24 h-24 text-primary-200 dark:text-primary-600 relative z-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-slate-100 mb-3">Hiç bilet bulunamadı</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-lg mb-8 max-w-md mx-auto leading-relaxed">@if(request()->hasAny(['q','price_min','price_max','event_from','event_to','category_id','city'])) Filtreye uygun ilan yok. Filtreleri değiştirmeyi deneyin. @else Şu anda satışta olan bir bilet yok. Bu senin için büyük bir fırsat! @endif</p>
                    <a href="{{ route('tickets.index') }}" class="inline-flex items-center justify-center px-6 py-3 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 font-semibold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition mr-2">Tüm Biletler</a>
                    <a href="{{ route('tickets.create') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white transition-all duration-200 bg-slate-900 dark:bg-slate-700 rounded-full hover:bg-primary-600 shadow-xl shadow-slate-900/10 hover:shadow-primary-600/30 transform hover:-translate-y-1">
                        İlk Bileti Sen Sat
                        <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            @else
                <div class="mt-8 flex justify-center">
                    {{ $tickets->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
