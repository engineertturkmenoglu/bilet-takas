<x-app-layout>
    <x-slot name="title">Mesajlarım - Bilet Takas</x-slot>
    <div class="py-6 sm:py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Mesajlarım</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Sohbetlere tıklayarak mesajları görüntüleyin; profiline gitmek için isim veya "Profil" linkine tıklayın.</p>
            </div>

            @if($conversations->isEmpty())
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-12 text-center shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-20 h-20 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-5">
                        <svg class="w-10 h-10 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">Henüz mesajlaşma yok. Bir bilet ilanında "Satıcıyla İletişime Geç" ile konuşma başlatabilirsiniz.</p>
                    <a href="{{ route('tickets.index') }}" class="inline-flex items-center px-5 py-2.5 bg-slate-900 text-white rounded-xl font-semibold hover:bg-primary-600 transition">
                        Biletlere Göz At
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($conversations as $conv)
                        @php
                            $other = $conv->buyer_id === auth()->id() ? $conv->ticket->user : $conv->buyer;
                            $hasUnread = ($conv->unread_count ?? 0) > 0;
                        @endphp
                        <div
                            role="button"
                            tabindex="0"
                            onclick="window.location='{{ route('messages.show', $conv) }}'"
                            onkeydown="if(event.key==='Enter') window.location='{{ route('messages.show', $conv) }}'"
                            class="flex items-center gap-4 rounded-2xl p-4 border transition cursor-pointer {{ $hasUnread ? 'bg-primary-50/90 dark:bg-primary-900/40 border-primary-200 dark:border-primary-700 hover:border-primary-300 dark:hover:border-primary-600' : 'bg-white dark:bg-slate-800 border-slate-100 dark:border-slate-700 hover:border-slate-200 dark:hover:border-slate-600 hover:shadow-md' }}"
                        >
                            <a href="{{ route('users.show', $other) }}" onclick="event.stopPropagation();" class="flex-shrink-0 rounded-full focus:outline-none focus:ring-2 focus:ring-primary-400 focus:ring-offset-2">
                                <div class="relative w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg {{ $hasUnread ? 'bg-primary-200 dark:bg-primary-800 text-primary-700 dark:text-primary-300' : 'bg-primary-100 dark:bg-primary-900/60 text-primary-600 dark:text-primary-400' }}">
                                    {{ strtoupper(substr($other->name, 0, 1)) }}
                                    @if($hasUnread)
                                        <span class="absolute -top-0.5 -right-0.5 w-3 h-3 bg-primary-500 rounded-full ring-2 ring-white dark:ring-slate-800"></span>
                                    @endif
                                </div>
                            </a>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <a href="{{ route('users.show', $other) }}" onclick="event.stopPropagation();" class="font-semibold text-slate-900 dark:text-slate-100 hover:text-primary-600 dark:hover:text-primary-400 transition truncate">{{ $other->name }}</a>
                                    <span class="text-xs text-slate-400 dark:text-slate-500 flex-shrink-0">{{ $conv->updated_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-sm text-slate-500 dark:text-slate-400 truncate mt-0.5">{{ $conv->ticket->title }}</p>
                                @if($conv->messages->first())
                                    <p class="text-xs truncate mt-1 {{ $hasUnread ? 'text-slate-600 dark:text-slate-300 font-medium' : 'text-slate-400 dark:text-slate-500' }}">{{ Str::limit($conv->messages->first()->body, 55) }}</p>
                                @endif
                                <a href="{{ route('users.show', $other) }}" onclick="event.stopPropagation();" class="inline-block text-xs text-primary-600 dark:text-primary-400 hover:underline mt-1">Profil →</a>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                @if($hasUnread)
                                    <span class="bg-primary-500 text-white text-xs font-bold min-w-[1.25rem] h-5 px-1.5 rounded-full flex items-center justify-center">{{ $conv->unread_count > 99 ? '99+' : $conv->unread_count }}</span>
                                @endif
                                <svg class="w-5 h-5 text-slate-300 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
