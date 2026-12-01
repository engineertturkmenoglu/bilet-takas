<x-app-layout>
    <x-slot name="title">Üyeler - Bilet Takas</x-slot>
    <div class="py-6 sm:py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Üyeler</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Üyelere tıklayarak profillerini, sattığı ve aldığı biletleri görüntüleyebilirsiniz.</p>
            </div>

            <form method="GET" action="{{ route('users.index') }}" class="mb-8">
                <div class="flex flex-row gap-2 items-center max-w-2xl">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="İsim veya e-posta ile ara..." class="flex-1 min-w-0 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 py-2.5 px-4 text-sm shadow-sm transition duration-200">
                    <button type="submit" class="shrink-0 px-5 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-xl hover:bg-primary-600 transition whitespace-nowrap">Ara</button>
                    @if(request('q'))
                        <a href="{{ route('users.index') }}" class="shrink-0 px-5 py-2.5 border border-slate-200 bg-white text-slate-600 text-sm font-medium rounded-xl hover:bg-slate-50 transition whitespace-nowrap">Temizle</a>
                    @endif
                </div>
            </form>

            @if($users->isEmpty())
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-12 text-center border border-slate-100 dark:border-slate-700 transition duration-200">
                    <p class="text-slate-500 dark:text-slate-400">@if(request('q')) Arama kriterine uygun üye bulunamadı. @else Henüz kayıtlı üye yok. @endif</p>
                    @if(request('q'))
                        <a href="{{ route('users.index') }}" class="inline-block mt-4 text-primary-600 hover:underline text-sm font-medium">Tüm üyeleri listele</a>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 items-stretch">
                    @foreach($users as $user)
                        <a href="{{ route('users.show', $user) }}" class="group flex flex-col bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm hover:border-primary-200 dark:hover:border-primary-600 hover:shadow-md transition duration-200 h-full">
                            <div class="flex items-center gap-4 flex-1 min-h-0">
                                <div class="w-14 h-14 rounded-xl bg-primary-100 dark:bg-primary-900/50 flex items-center justify-center text-primary-600 dark:text-primary-400 font-bold text-xl flex-shrink-0 group-hover:bg-primary-200 dark:group-hover:bg-primary-800/50 transition duration-200">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-slate-900 dark:text-slate-100 truncate group-hover:text-primary-600 dark:group-hover:text-primary-400 transition duration-200">{{ $user->name }}</span>
                                        <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-md bg-amber-50 text-amber-700 text-xs font-bold flex-shrink-0" title="Ticaret puanı">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.922-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.176 0l-2.8 2.034c-.784.57-1.838-.197-1.538-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                            {{ $user->trade_score ?? 0 }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                        {{ $user->tickets_count ?? 0 }} ilan · {{ $user->orders_count ?? 0 }} alım
                                    </div>
                                    <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Üyelik: {{ $user->created_at->translatedFormat('M Y') }}</div>
                                </div>
                                <svg class="w-5 h-5 text-slate-300 dark:text-slate-500 group-hover:text-primary-500 dark:group-hover:text-primary-400 transition duration-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-8 flex justify-center">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
