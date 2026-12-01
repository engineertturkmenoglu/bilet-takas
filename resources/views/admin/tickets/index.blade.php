<x-app-layout>
    <x-slot name="title">{{ $selectedCity ? $selectedCity . ' - ' : '' }}Bilet Listesi - Yönetim</x-slot>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-slate-800 dark:text-slate-100 leading-tight">
                {{ $selectedCity ? $selectedCity . ' ilindeki biletler' : 'Satıştaki biletler' }}
            </h2>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.tickets.map') }}" class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400">← Haritaya dön</a>
                <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400">Panele dön</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('admin.tickets.index') }}" method="GET" class="mb-6 flex flex-wrap items-end gap-2">
                <div class="min-w-[200px]">
                    <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">İl</label>
                    <select name="city" class="w-full rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 text-sm py-2 px-3">
                        <option value="">Tüm iller</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ $selectedCity === $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-slate-800 dark:bg-slate-700 text-white text-sm font-medium rounded-lg hover:bg-primary-600 shrink-0">Filtrele</button>
                @if($selectedCity)
                    <a href="{{ route('admin.tickets.index') }}" class="px-4 py-2 border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 text-sm rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 shrink-0">Temizle</a>
                @endif
            </form>

            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition-colors duration-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-slate-600 dark:text-slate-300">
                        <thead class="bg-slate-50 dark:bg-slate-700/50 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3 text-left">Bilet</th>
                                <th class="px-6 py-3 text-left">Satıcı</th>
                                <th class="px-6 py-3 text-left">Kategori</th>
                                <th class="px-6 py-3 text-left">İl</th>
                                <th class="px-6 py-3 text-left">Fiyat</th>
                                <th class="px-6 py-3 text-left">Etkinlik tarihi</th>
                                <th class="px-6 py-3 text-right">İşlem</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            @forelse($tickets as $ticket)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/50">
                                    <td class="px-6 py-4">
                                        <a href="{{ route('tickets.show', $ticket) }}" class="font-medium text-slate-900 dark:text-slate-100 hover:text-primary-600 dark:hover:text-primary-400">{{ Str::limit($ticket->title, 40) }}</a>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">ID: {{ $ticket->id }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('users.show', $ticket->user) }}" class="text-slate-700 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400">{{ $ticket->user?->name ?? '—' }}</a>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 dark:text-slate-400">{{ $ticket->category?->name ?? '—' }}</td>
                                    <td class="px-6 py-4 text-slate-600 dark:text-slate-400">{{ $ticket->city ?? '—' }}</td>
                                    <td class="px-6 py-4 font-medium text-slate-900 dark:text-slate-100">{{ number_format($ticket->price, 0, ',', '.') }} ₺</td>
                                    <td class="px-6 py-4 text-slate-600 dark:text-slate-400">{{ $ticket->event_date ? $ticket->event_date->format('d.m.Y') : '—' }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-primary-100 dark:bg-primary-900/50 text-primary-800 dark:text-primary-300 hover:bg-primary-200 dark:hover:bg-primary-800/50">Görüntüle</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                                        {{ $selectedCity ? $selectedCity . ' ilinde satışta bilet bulunamadı.' : 'Satışta bilet bulunamadı.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($tickets->hasPages())
                    <div class="px-6 py-3 border-t border-slate-100 dark:border-slate-700">
                        {{ $tickets->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
