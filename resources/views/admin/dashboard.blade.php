<x-app-layout>
    <x-slot name="title">Yönetim Paneli - Bilet Takas</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
            {{ __('Yönetim Paneli') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 px-4 py-3 text-sm text-red-800 dark:text-red-200">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Hızlı linkler -->
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-primary-600 text-white text-sm font-semibold rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Kullanıcı Yönetimi
                </a>
                <a href="{{ route('admin.conversations.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-700 hover:bg-primary-600 text-white text-sm font-semibold rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    Sohbetleri Görüntüle
                </a>
                <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-700 hover:bg-primary-600 text-white text-sm font-semibold rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    Kategoriler
                </a>
                <a href="{{ route('admin.tickets.map') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-700 hover:bg-primary-600 text-white text-sm font-semibold rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    İl Haritası
                </a>
            </div>

            <!-- Özet kartlar -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 transition-colors duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Tamamlanan İşlem</p>
                            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100 mt-1">{{ number_format($completedOrders) }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 transition-colors duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Kayıtlı Üye</p>
                            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100 mt-1">{{ number_format($totalUsers) }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-primary-50 dark:bg-primary-900/40 flex items-center justify-center">
                            <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 transition-colors duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Satıştaki İlan</p>
                            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100 mt-1">{{ number_format($totalTickets) }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/40 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 transition-colors duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Şikayet</p>
                            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100 mt-1">{{ number_format($reportedCount) }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-red-50 dark:bg-red-900/40 flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ticaret Puanı Ayarları -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition-colors duration-200">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500 dark:text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.922-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.176 0l-2.8 2.034c-.784.57-1.838-.197-1.538-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">Ticaret Puanı Ayarları</h3>
                </div>
                <p class="text-sm text-slate-500 dark:text-slate-400 px-6 pb-2">Alıcı "Evet, aldım" dediğinde satıcı ve alıcıya eklenecek puan.</p>
                <form action="{{ route('admin.trade-points.update') }}" method="POST" class="p-6 pt-0">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-2xl">
                        <div>
                            <label for="trade_points_per_sale" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Satış puanı (satıcı)</label>
                            <input type="number" name="trade_points_per_sale" id="trade_points_per_sale" value="{{ $tradePointsPerSale ?? 1 }}" min="0" max="100" class="w-full rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 text-sm">
                            @error('trade_points_per_sale')
                                <p class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="trade_points_per_purchase" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Alım puanı (alıcı)</label>
                            <input type="number" name="trade_points_per_purchase" id="trade_points_per_purchase" value="{{ $tradePointsPerPurchase ?? 1 }}" min="0" max="100" class="w-full rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 text-sm">
                            @error('trade_points_per_purchase')
                                <p class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="px-4 py-2 bg-slate-900 dark:bg-slate-700 hover:bg-primary-600 text-white text-sm font-semibold rounded-lg transition">Kaydet</button>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Son tamamlanan işlemler -->
                <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition-colors duration-200">
                    <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">Son Tamamlanan İşlemler</h3>
                        <span class="text-xs font-medium text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded">Onaylı alım/satış</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-slate-600 dark:text-slate-300">
                            <thead class="bg-slate-50 dark:bg-slate-700/50 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-3 text-left">Bilet / Tutar</th>
                                    <th class="px-6 py-3 text-left">Alıcı · Satıcı</th>
                                    <th class="px-6 py-3 text-left">Durum</th>
                                    <th class="px-6 py-3 text-right">Tarih</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                                @forelse($transactions as $order)
                                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/50">
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-slate-900 dark:text-slate-100">{{ $order->ticket->title }}</div>
                                            <div class="text-slate-500 dark:text-slate-400">{{ number_format($order->total_amount, 0) }} ₺</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-slate-900 dark:text-slate-100">{{ $order->buyer->name }}</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">{{ $order->ticket->user->name ?? '—' }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($order->status === 'buyer_confirmed')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-300">Onaylandı</span>
                                            @elseif($order->status === 'paid')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300">Ödendi</span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">Transfer</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right text-slate-500 dark:text-slate-400 text-xs">
                                            {{ $order->updated_at->format('d.m.Y H:i') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-slate-400 dark:text-slate-500">Henüz tamamlanan işlem yok.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-3 border-t border-slate-100 dark:border-slate-700">
                        {{ $transactions->links() }}
                    </div>
                </div>

                <!-- En çok satanlar -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition-colors duration-200">
                    <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700">
                        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">En Çok Satanlar</h3>
                    </div>
                    <div class="divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse($topSellers as $seller)
                            <div class="px-6 py-4 flex items-center justify-between hover:bg-slate-50/50 dark:hover:bg-slate-700/50">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-primary-100 dark:bg-primary-900/50 flex items-center justify-center text-primary-600 dark:text-primary-400 font-bold text-sm">
                                        {{ strtoupper(substr($seller->seller_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-slate-900 dark:text-slate-100">{{ $seller->seller_name }}</div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ $seller->sales_count }} tamamlanan satış</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-semibold text-slate-800 dark:text-slate-100">{{ number_format($seller->total_sales, 0) }} ₺</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">toplam</div>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-slate-400 dark:text-slate-500 text-sm">Veri yok.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Şikayet edilen ilanlar -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition-colors duration-200">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Şikayet Edilen İlanlar
                    </h3>
                    @if($reportedTickets->total() > 0)
                        <span class="text-xs font-bold bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-300 px-2.5 py-1 rounded-full">{{ $reportedTickets->total() }} rapor</span>
                    @endif
                </div>
                @if($reportedTickets->isEmpty())
                    <div class="px-6 py-10 text-center text-slate-500 dark:text-slate-400 text-sm">Şikayet bulunmuyor.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-slate-600 dark:text-slate-300">
                            <thead class="bg-slate-50 dark:bg-slate-700/50 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-3 text-left">Bilet / Satıcı</th>
                                    <th class="px-6 py-3 text-left">Şikayet eden</th>
                                    <th class="px-6 py-3 text-left">Şikayet içeriği</th>
                                    <th class="px-6 py-3 text-left">Durum</th>
                                    <th class="px-6 py-3 text-right">Tarih</th>
                                    <th class="px-6 py-3 text-right">İşlem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                                @foreach($reportedTickets as $report)
                                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/50 align-top">
                                        <td class="px-6 py-4">
                                            <a href="{{ route('tickets.show', $report->ticket) }}" class="font-medium text-slate-900 dark:text-slate-100 hover:text-primary-600 dark:hover:text-primary-400">{{ $report->ticket->title }}</a>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">{{ $report->ticket->user->name ?? '—' }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-slate-900 dark:text-slate-100">{{ $report->user->name }}</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">{{ $report->user->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 max-w-xs text-slate-600 dark:text-slate-400">{{ $report->reason ?: '—' }}</td>
                                        <td class="px-6 py-4">
                                            @if($report->status === 'pending')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 dark:bg-amber-900/50 text-amber-800 dark:text-amber-300">Beklemede</span>
                                                <form action="{{ route('admin.reports.resolve', $report) }}" method="POST" class="mt-2 space-y-1">
                                                    @csrf
                                                    <input type="text" name="admin_note" placeholder="Not (opsiyonel)" class="w-full text-xs rounded border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 py-1 px-2 mb-1" maxlength="500">
                                                    <div class="flex gap-1 flex-wrap">
                                                        <button type="submit" name="decision" value="valid" class="text-xs px-2 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white font-medium">Şikayet doğru</button>
                                                        <button type="submit" name="decision" value="invalid" class="text-xs px-2 py-1 rounded bg-slate-500 hover:bg-slate-600 text-white font-medium">Şikayet geçersiz</button>
                                                    </div>
                                                </form>
                                            @elseif($report->status === 'resolved_valid')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 dark:bg-red-900/50 text-red-800 dark:text-red-300">Çözüldü: Doğru</span>
                                                @if($report->admin_note)
                                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $report->admin_note }}</div>
                                                @endif
                                                <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">{{ $report->resolved_at?->format('d.m.Y H:i') }} · {{ $report->resolvedByUser?->name ?? '—' }}</div>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">Çözüldü: Geçersiz</span>
                                                @if($report->admin_note)
                                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $report->admin_note }}</div>
                                                @endif
                                                <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">{{ $report->resolved_at?->format('d.m.Y H:i') }} · {{ $report->resolvedByUser?->name ?? '—' }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right text-slate-500 dark:text-slate-400 text-xs">{{ $report->created_at->format('d.m.Y H:i') }}</td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('tickets.show', $report->ticket) }}" class="text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300 text-sm font-medium">İlanı gör</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-3 border-t border-slate-100 dark:border-slate-700">
                        {{ $reportedTickets->links() }}
                    </div>
                @endif
            </div>

            <!-- Kullanıcı şikayetleri (mesajlar vb.) -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition-colors duration-200">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                        <svg class="w-5 h-5 text-orange-500 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Kullanıcı Şikayetleri
                    </h3>
                    @if($reportedUsers->total() > 0)
                        <span class="text-xs font-bold bg-orange-100 dark:bg-orange-900/50 text-orange-700 dark:text-orange-300 px-2.5 py-1 rounded-full">{{ $reportedUsers->total() }} rapor</span>
                    @endif
                </div>
                @if($reportedUsers->isEmpty())
                    <div class="px-6 py-10 text-center text-slate-500 dark:text-slate-400 text-sm">Kullanıcı şikayeti bulunmuyor.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-slate-600 dark:text-slate-300">
                            <thead class="bg-slate-50 dark:bg-slate-700/50 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-3 text-left">Şikayet edilen</th>
                                    <th class="px-6 py-3 text-left">Şikayet eden</th>
                                    <th class="px-6 py-3 text-left">Şikayet içeriği</th>
                                    <th class="px-6 py-3 text-left">Durum</th>
                                    <th class="px-6 py-3 text-right">Tarih</th>
                                    <th class="px-6 py-3 text-right">İşlem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                                @foreach($reportedUsers as $report)
                                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/50 align-top">
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-slate-900 dark:text-slate-100">{{ $report->reportedUser->name ?? '—' }}</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">{{ $report->reportedUser->email ?? '—' }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-slate-900 dark:text-slate-100">{{ $report->reporter->name ?? '—' }}</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">{{ $report->reporter->email ?? '—' }}</div>
                                        </td>
                                        <td class="px-6 py-4 max-w-xs text-slate-600 dark:text-slate-400">{{ $report->reason ?: '—' }}</td>
                                        <td class="px-6 py-4">
                                            @if($report->status === 'pending')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 dark:bg-amber-900/50 text-amber-800 dark:text-amber-300">Beklemede</span>
                                                <form action="{{ route('admin.user-reports.resolve', $report) }}" method="POST" class="mt-2 space-y-1">
                                                    @csrf
                                                    <input type="text" name="admin_note" placeholder="Not (opsiyonel)" class="w-full text-xs rounded border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 py-1 px-2 mb-1" maxlength="500">
                                                    <div class="flex gap-1 flex-wrap">
                                                        <button type="submit" name="decision" value="valid" class="text-xs px-2 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white font-medium">Şikayet doğru</button>
                                                        <button type="submit" name="decision" value="invalid" class="text-xs px-2 py-1 rounded bg-slate-500 hover:bg-slate-600 text-white font-medium">Şikayet geçersiz</button>
                                                    </div>
                                                </form>
                                            @elseif($report->status === 'resolved_valid')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 dark:bg-red-900/50 text-red-800 dark:text-red-300">Çözüldü: Doğru</span>
                                                @if($report->admin_note)
                                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $report->admin_note }}</div>
                                                @endif
                                                <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">{{ $report->resolved_at?->format('d.m.Y H:i') }} · {{ $report->resolvedByUser?->name ?? '—' }}</div>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">Çözüldü: Geçersiz</span>
                                                @if($report->admin_note)
                                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $report->admin_note }}</div>
                                                @endif
                                                <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">{{ $report->resolved_at?->format('d.m.Y H:i') }} · {{ $report->resolvedByUser?->name ?? '—' }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right text-slate-500 dark:text-slate-400 text-xs">{{ $report->created_at->format('d.m.Y H:i') }}</td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-2 flex-wrap">
                                                <a href="{{ route('users.show', $report->reportedUser) }}" class="text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300 text-sm font-medium">Profil</a>
                                                @if($report->conversation_to_show)
                                                    <a href="{{ route('admin.conversations.show', $report->conversation_to_show) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-primary-600 hover:bg-primary-700 text-white">Sohbete git</a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-3 border-t border-slate-100 dark:border-slate-700">
                        {{ $reportedUsers->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
