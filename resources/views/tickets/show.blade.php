<x-app-layout>
    <x-slot name="title">{{ $ticket->title }} - Bilet Takas</x-slot>
    <div class="py-6 sm:py-12 bg-slate-50 dark:bg-slate-900 transition-colors duration-200" x-data="{}">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl overflow-hidden border border-slate-100 dark:border-slate-700 transition-colors duration-200">
                <!-- Visual Header -->
                <div class="h-64 relative flex items-center justify-center overflow-hidden {{ $ticket->image ? '' : 'bg-gradient-to-r from-slate-900 to-slate-800' }}">
                    @if($ticket->image)
                        <img src="{{ asset('storage/' . $ticket->image) }}" alt="{{ $ticket->title }}" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/50"></div>
                    @else
                        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
                    @endif
                    <div class="z-10 text-center px-4 relative">
                        <span class="inline-block py-1 px-3 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs font-bold tracking-wider uppercase mb-4">
                            {{ $ticket->category?->name ?? 'Etkinlik Bileti' }}
                        </span>
                        <h1 class="text-3xl md:text-5xl font-bold text-white tracking-tight mb-2">{{ $ticket->title }}</h1>
                        <div class="flex items-center justify-center text-slate-300 text-sm md:text-base gap-2 flex-wrap">
                            <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            @if($ticket->city)
                                <span>{{ $ticket->city }} · {{ $ticket->location }}</span>
                            @else
                                <span>{{ $ticket->location }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row">
                    <!-- Detail Section -->
                    <div class="p-6 sm:p-8 md:w-2/3 border-b md:border-b-0 md:border-r border-slate-100 dark:border-slate-700">
                        @auth
                        <div class="flex items-center gap-4 mb-8 flex-wrap">
                            <a href="{{ route('users.show', $ticket->user) }}" class="flex items-center gap-4 group">
                                <div class="w-12 h-12 rounded-full bg-primary-50 dark:bg-primary-900/40 flex items-center justify-center text-primary-600 dark:text-primary-400 font-bold text-lg border border-primary-100 dark:border-primary-800 group-hover:bg-primary-100 dark:group-hover:bg-primary-800/60 transition">
                                    {{ substr($ticket->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 dark:text-slate-100 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition">{{ $ticket->user->name }}</h3>
                                    <div class="flex items-center flex-wrap gap-x-2 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                                        <span>Satıcı</span>
                                        @if($ticket->user->iban_verified_at)
                                            <span class="flex items-center text-green-600 dark:text-green-400 bg-green-50 dark:bg-green-900/40 px-2 py-0.5 rounded-full">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                                Onaylı Hesap
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('users.show', $ticket->user) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-primary-50 dark:bg-primary-900/40 text-primary-700 dark:text-primary-300 text-sm font-semibold rounded-xl hover:bg-primary-100 dark:hover:bg-primary-800/60 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Profilini gör
                            </a>
                        </div>
                        @endauth

                        <div class="prose prose-slate dark:prose-invert max-w-none mb-8">
                            <h4 class="text-sm font-bold text-slate-900 dark:text-slate-100 uppercase tracking-wide mb-2">Etkinlik Detayları</h4>
                            <p class="text-slate-600 dark:text-slate-300 leading-relaxed">{{ $ticket->description }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            @if($ticket->city)
                            <div class="bg-slate-50 dark:bg-slate-700/50 p-4 rounded-xl border border-slate-100 dark:border-slate-600">
                                <div class="text-xs text-slate-500 dark:text-slate-400 uppercase font-semibold mb-1">İl</div>
                                <div class="font-medium text-slate-900 dark:text-slate-100">{{ $ticket->city }}</div>
                            </div>
                            @endif
                            <div class="bg-slate-50 dark:bg-slate-700/50 p-4 rounded-xl border border-slate-100 dark:border-slate-600">
                                <div class="text-xs text-slate-500 dark:text-slate-400 uppercase font-semibold mb-1">Tarih</div>
                                <div class="font-medium text-slate-900 dark:text-slate-100">{{ $ticket->event_date->format('d F Y') }}</div>
                            </div>
                            <div class="bg-slate-50 dark:bg-slate-700/50 p-4 rounded-xl border border-slate-100 dark:border-slate-600">
                                <div class="text-xs text-slate-500 dark:text-slate-400 uppercase font-semibold mb-1">Saat</div>
                                <div class="font-medium text-slate-900 dark:text-slate-100">{{ $ticket->event_date->format('H:i') }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Purchase Sidebar -->
                    <div class="p-8 md:w-1/3 bg-slate-50 dark:bg-slate-700/40 flex flex-col justify-between border-l-0 border-t md:border-t-0 md:border-l border-slate-100 dark:border-slate-600 transition-colors duration-200">
                        <div>
                            <div class="flex justify-between items-end mb-2">
                                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Fiyat</span>
                                <span class="text-4xl font-bold text-slate-900 dark:text-slate-100 tracking-tight">{{ number_format($ticket->price, 2) }}<span class="text-xl align-top text-slate-400 dark:text-slate-500 font-normal">₺</span></span>
                            </div>
                            <div class="text-xs text-slate-400 dark:text-slate-500 text-right mb-6">+ Hizmet Bedeli Dahil</div>

                            <ul class="space-y-3 mb-8">
                                <li class="flex items-center text-sm text-slate-600 dark:text-slate-300">
                                    <svg class="w-5 h-5 text-green-500 dark:text-green-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Anında Dijital Teslimat
                                </li>
                                <li class="flex items-center text-sm text-slate-600 dark:text-slate-300">
                                    <svg class="w-5 h-5 text-green-500 dark:text-green-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                    %100 Alıcı Koruması
                                </li>
                                <li class="flex items-center text-sm text-slate-600 dark:text-slate-300">
                                    <svg class="w-5 h-5 text-green-500 dark:text-green-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                    Güvenli Ödeme
                                </li>
                            </ul>
                        </div>

                        <div>
                            @if ($ticket->status == 'sold')
                                <button disabled class="w-full py-4 bg-slate-200 dark:bg-slate-600 text-slate-400 dark:text-slate-500 font-bold rounded-xl cursor-not-allowed transition-colors duration-200">
                                    Bu Bilet Satıldı
                                </button>
                            @elseif (!Auth::check())
                                <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Satıcıyla iletişime geçmek ve satın almak için giriş yapın.</p>
                                <a href="{{ route('login') }}" class="block w-full text-center py-4 bg-slate-900 dark:bg-slate-700 hover:bg-primary-600 text-white font-bold rounded-xl transition-colors mb-2">
                                    Giriş Yap
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="block w-full text-center py-4 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 font-semibold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                                        Kayıt Ol
                                    </a>
                                @endif
                            @elseif (Auth::id() == $ticket->user_id)
                                @php
                                    $buyers = $ticket->conversations->map->buyer->unique('id')->values();
                                @endphp
                                <button type="button" @click="$refs.soldModal.showModal()" class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition-colors mb-3">
                                    Satıldı Olarak İşaretle
                                </button>
                                <dialog x-ref="soldModal" class="rounded-2xl shadow-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800 p-0 max-w-md w-full backdrop:bg-black/30">
                                    <form action="{{ route('tickets.mark-sold', $ticket) }}" method="POST" class="p-6">
                                        @csrf
                                        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 mb-2">Kime sattınız?</h3>
                                        <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">Bu bilet için mesajlaşan kişilerden alıcıyı seçin veya belirtmek istemiyorsanız aşağıdaki seçeneği işaretleyin.</p>
                                        <div class="space-y-2 max-h-48 overflow-y-auto mb-4">
                                            @forelse($buyers as $b)
                                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-700 cursor-pointer transition">
                                                    <input type="radio" name="buyer_id" value="{{ $b->id }}" class="rounded-full border-slate-300 dark:border-slate-500 text-emerald-600 focus:ring-emerald-500" {{ $loop->first ? 'checked' : '' }}>
                                                    <div class="w-9 h-9 rounded-full bg-primary-100 dark:bg-primary-900/40 flex items-center justify-center text-primary-600 dark:text-primary-400 font-bold text-sm">{{ substr($b->name, 0, 1) }}</div>
                                                    <div>
                                                        <span class="font-medium text-slate-900 dark:text-slate-100">{{ $b->name }}</span>
                                                        <span class="block text-xs text-slate-500 dark:text-slate-400">{{ $b->email }}</span>
                                                    </div>
                                                </label>
                                            @empty
                                                <p class="text-sm text-slate-500 dark:text-slate-400 italic">Bu bilet için henüz mesajlaşan olmadı.</p>
                                            @endforelse
                                            <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-700 cursor-pointer transition">
                                                <input type="radio" name="buyer_id" value="" class="rounded-full border-slate-300 dark:border-slate-500 text-emerald-600 focus:ring-emerald-500" {{ $buyers->isEmpty() ? 'checked' : '' }}>
                                                <span class="text-slate-600 dark:text-slate-300">Belirtmek istemiyorum / Mesajlaşan yok</span>
                                            </label>
                                        </div>
                                        <div class="flex gap-2">
                                            <button type="button" @click="$refs.soldModal.close()" class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 font-medium hover:bg-slate-50 dark:hover:bg-slate-700 transition">İptal</button>
                                            <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Satıldı İşaretle</button>
                                        </div>
                                    </form>
                                </dialog>
                                <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Bu ilanı kaldırmak istediğinize emin misiniz?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full py-4 bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/50 font-bold rounded-xl transition-colors">
                                        İlanı Yayından Kaldır
                                    </button>
                                </form>
                            @elseif ($ticket->status == 'available')
                                <form action="{{ route('messages.start') }}" method="POST" class="mb-2">
                                    @csrf
                                    <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                                    <button type="submit" class="w-full py-4 bg-slate-900 hover:bg-primary-600 text-white font-bold rounded-xl shadow-lg shadow-slate-900/10 hover:shadow-primary-600/30 transition-all transform hover:-translate-y-1">
                                        Satıcıyla İletişime Geç
                                    </button>
                                </form>
                                <p class="text-xs text-slate-500 dark:text-slate-400 text-center mt-2">Ödeme satıcı ile anlaşarak yapılır (Letgo tarzı)</p>
                                @if($ticket->reports()->where('user_id', auth()->id())->exists())
                                    <p class="w-full mt-3 py-2 text-xs text-slate-400 dark:text-slate-500 text-center">Şikayetiniz alındı.</p>
                                @else
                                    <button type="button" @click="$refs.reportModal.showModal()" class="w-full mt-3 py-2 text-xs text-slate-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 transition">Bu ilanı şikayet et</button>
                                    <dialog x-ref="reportModal" class="rounded-2xl shadow-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800 p-0 max-w-md w-full backdrop:bg-black/30">
                                        <form action="{{ route('tickets.report', $ticket) }}" method="POST" class="p-6">
                                            @csrf
                                            <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 mb-2">İlanı Şikayet Et</h3>
                                            <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">Şikayet nedeninizi yazın (opsiyonel). İnceleme yapılacaktır.</p>
                                            <textarea name="reason" rows="3" class="w-full rounded-xl border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 py-2 px-4 text-sm mb-4" placeholder="Örn: Yanıltıcı bilgi, sahte bilet iddiası..."></textarea>
                                            <div class="flex gap-2">
                                                <button type="button" @click="$refs.reportModal.close()" class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 font-medium hover:bg-slate-50 dark:hover:bg-slate-700 transition">İptal</button>
                                                <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold">Gönder</button>
                                            </div>
                                        </form>
                                    </dialog>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Bu ilan hakkında şikayetler (sadece giriş yapmış kullanıcılara görünür) -->
                @auth
                @if($ticket->reports->isNotEmpty())
                    <div class="border-t border-slate-100 dark:border-slate-700 px-8 py-6 bg-slate-50/50 dark:bg-slate-700/30 transition-colors duration-200">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wide mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-amber-500 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Bu ilan hakkında şikayetler
                        </h3>
                        <div class="space-y-4">
                            @foreach($ticket->reports as $report)
                                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-100 dark:border-slate-600 p-4 text-sm transition-colors duration-200">
                                    <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                                        <span class="font-medium text-slate-900 dark:text-slate-100">{{ $report->user->name }}</span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">{{ $report->created_at->format('d.m.Y H:i') }}</span>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-300 mb-2">{{ $report->reason ?: 'Şikayet nedeni belirtilmedi.' }}</p>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        @if($report->status === 'pending')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300">İnceleme bekliyor</span>
                                        @elseif($report->status === 'resolved_valid')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 dark:bg-red-900/40 text-red-800 dark:text-red-300">Yönetim: Şikayet doğru bulundu</span>
                                            @if($report->admin_note)
                                                <span class="text-xs text-slate-500 dark:text-slate-400">· {{ $report->admin_note }}</span>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">Yönetim: Şikayet geçersiz bulundu</span>
                                            @if($report->admin_note)
                                                <span class="text-xs text-slate-500 dark:text-slate-400">· {{ $report->admin_note }}</span>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                @endauth
            </div>
        </div>
    </div>
</x-app-layout>
