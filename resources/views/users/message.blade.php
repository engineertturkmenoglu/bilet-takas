<x-app-layout>
    <x-slot name="title">Mesaj at - {{ $user->name }} - Bilet Takas</x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('users.show', $user) }}" class="inline-flex items-center text-sm text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-100">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    {{ $user->name }} profiline dön
                </a>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition duration-200">
                <div class="p-6 border-b border-slate-100 dark:border-slate-700">
                    <h1 class="text-xl font-bold text-slate-800 dark:text-slate-100">Mesaj atmak için ilan seçin</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $user->name }} ile hangi ilan hakkında konuşmak istiyorsunuz?</p>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-slate-700">
                    @foreach($availableTickets as $ticket)
                        <a href="{{ route('users.message', [$user, 'ticket_id' => $ticket->id]) }}" class="flex items-center gap-4 p-6 hover:bg-slate-50/80 dark:hover:bg-slate-700/50 transition">
                            @if($ticket->image)
                                <img src="{{ asset('storage/' . $ticket->image) }}" alt="" class="w-16 h-16 rounded-xl object-cover flex-shrink-0">
                            @else
                                <div class="w-16 h-16 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-8 h-8 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-slate-900 dark:text-slate-100">{{ $ticket->title }}</div>
                                <div class="text-sm text-slate-500 dark:text-slate-400">{{ $ticket->event_date->format('d.m.Y H:i') }} · {{ $ticket->location }}</div>
                                <div class="text-sm font-bold text-slate-800 dark:text-slate-200 mt-0.5">{{ number_format($ticket->price, 0) }} ₺</div>
                            </div>
                            <span class="px-4 py-2 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 transition">Bu ilan hakkında mesaj at</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
