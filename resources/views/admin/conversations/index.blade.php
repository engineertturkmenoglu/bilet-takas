<x-app-layout>
    <x-slot name="title">Sohbetler - Yönetim Paneli</x-slot>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-slate-800 dark:text-slate-100 leading-tight">
                {{ __('Sohbetler (Kontrol)') }}
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400">← Panele dön</a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition-colors duration-200">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700">
                    <p class="text-sm text-slate-500 dark:text-slate-400">Tüm kullanıcı sohbetlerini listeleyip içerikleri kontrol edebilirsiniz.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-slate-600 dark:text-slate-300">
                        <thead class="bg-slate-50 dark:bg-slate-700/50 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3 text-left">Konuşma</th>
                                <th class="px-6 py-3 text-left">Satıcı</th>
                                <th class="px-6 py-3 text-left">Alıcı</th>
                                <th class="px-6 py-3 text-left">İlan</th>
                                <th class="px-6 py-3 text-right">Mesaj sayısı</th>
                                <th class="px-6 py-3 text-right">İşlem</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            @forelse($conversations as $conv)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/50">
                                    <td class="px-6 py-4 text-slate-500 dark:text-slate-400">#{{ $conv->id }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('users.show', $conv->ticket->user) }}" class="font-medium text-slate-900 dark:text-slate-100 hover:text-primary-600 dark:hover:text-primary-400">{{ $conv->ticket->user->name ?? '—' }}</a>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ $conv->ticket->user->email ?? '—' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('users.show', $conv->buyer) }}" class="font-medium text-slate-900 dark:text-slate-100 hover:text-primary-600 dark:hover:text-primary-400">{{ $conv->buyer->name ?? '—' }}</a>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ $conv->buyer->email ?? '—' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('tickets.show', $conv->ticket) }}" class="text-slate-900 dark:text-slate-100 hover:text-primary-600 dark:hover:text-primary-400">{{ Str::limit($conv->ticket->title ?? '—', 30) }}</a>
                                    </td>
                                    <td class="px-6 py-4 text-right text-slate-900 dark:text-slate-100">{{ $conv->messages_count ?? 0 }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('admin.conversations.show', $conv) }}" class="text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300 font-medium">Sohbeti görüntüle</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-slate-400 dark:text-slate-500">Henüz sohbet yok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-3 border-t border-slate-100 dark:border-slate-700">
                    {{ $conversations->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
