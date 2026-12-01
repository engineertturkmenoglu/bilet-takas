<x-app-layout>
    <x-slot name="title">Sohbet #{{ $conversation->id }} - Yönetim Paneli</x-slot>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-slate-800 dark:text-slate-100 leading-tight">
                {{ __('Sohbet İçeriği') }} #{{ $conversation->id }}
            </h2>
            <a href="{{ route('admin.conversations.index') }}" class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400">← Sohbet listesine dön</a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 transition-colors duration-200">
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-3">Konuşma bilgisi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-slate-500 dark:text-slate-400">Satıcı:</span>
                        <a href="{{ route('users.show', $conversation->ticket->user) }}" class="ml-2 font-medium text-slate-900 dark:text-slate-100 hover:text-primary-600 dark:hover:text-primary-400">{{ $conversation->ticket->user->name ?? '—' }}</a>
                        <span class="text-slate-400 dark:text-slate-500">({{ $conversation->ticket->user->email ?? '—' }})</span>
                    </div>
                    <div>
                        <span class="text-slate-500 dark:text-slate-400">Alıcı:</span>
                        <a href="{{ route('users.show', $conversation->buyer) }}" class="ml-2 font-medium text-slate-900 dark:text-slate-100 hover:text-primary-600 dark:hover:text-primary-400">{{ $conversation->buyer->name ?? '—' }}</a>
                        <span class="text-slate-400 dark:text-slate-500">({{ $conversation->buyer->email ?? '—' }})</span>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-slate-500 dark:text-slate-400">İlan:</span>
                        <a href="{{ route('tickets.show', $conversation->ticket) }}" class="ml-2 font-medium text-slate-900 dark:text-slate-100 hover:text-primary-600 dark:hover:text-primary-400">{{ $conversation->ticket->title ?? '—' }}</a>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition-colors duration-200">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">Mesajlar</h3>
                </div>
                <div class="p-6 space-y-4 max-h-[60vh] overflow-y-auto">
                    @forelse($messages as $msg)
                        <div class="flex {{ $msg->user_id === $conversation->ticket->user_id ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[85%] rounded-xl px-4 py-2 {{ $msg->user_id === $conversation->ticket->user_id ? 'bg-primary-100 dark:bg-primary-900/50 text-primary-900 dark:text-primary-100' : 'bg-slate-100 dark:bg-slate-700 text-slate-800 dark:text-slate-200' }}">
                                <div class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-0.5">
                                    {{ $msg->user->name ?? 'Bilinmeyen' }}
                                    <span class="ml-1">({{ $msg->created_at->format('d.m.Y H:i') }})</span>
                                </div>
                                <div class="text-sm whitespace-pre-wrap break-words">{{ $msg->body }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-slate-400 dark:text-slate-500 py-8">Bu konuşmada henüz mesaj yok.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
