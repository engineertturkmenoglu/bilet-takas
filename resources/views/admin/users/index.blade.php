<x-app-layout>
    <x-slot name="title">Kullanıcı Yönetimi - Yönetim Paneli</x-slot>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-slate-800 dark:text-slate-100 leading-tight">
                {{ __('Kullanıcı Yönetimi') }}
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400">← Panele dön</a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-200 mb-4">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 px-4 py-3 text-sm text-red-800 dark:text-red-200 mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.users.index') }}" method="GET" class="mb-6">
                <div class="flex flex-col sm:flex-row gap-2 max-w-md">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="İsim veya e-posta ara..." class="rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 w-full text-sm min-w-0">
                    <button type="submit" class="px-4 py-2 bg-slate-800 dark:bg-slate-700 text-white text-sm font-medium rounded-lg hover:bg-primary-600 shrink-0">Ara</button>
                </div>
            </form>

            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition-colors duration-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-slate-600 dark:text-slate-300">
                        <thead class="bg-slate-50 dark:bg-slate-700/50 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3 text-left">Kullanıcı</th>
                                <th class="px-6 py-3 text-left">E-posta</th>
                                <th class="px-6 py-3 text-left">Rol</th>
                                <th class="px-6 py-3 text-left">Ticaret puanı</th>
                                <th class="px-6 py-3 text-left">Durum</th>
                                <th class="px-6 py-3 text-right">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            @forelse($users as $user)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/50">
                                    <td class="px-6 py-4">
                                        <a href="{{ route('users.show', $user) }}" class="font-medium text-slate-900 dark:text-slate-100 hover:text-primary-600 dark:hover:text-primary-400">{{ $user->name }}</a>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">ID: {{ $user->id }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 dark:text-slate-400">{{ $user->email }}</td>
                                    <td class="px-6 py-4">
                                        @if($user->role === 'admin')
                                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-primary-100 dark:bg-primary-900/50 text-primary-800 dark:text-primary-300">Admin</span>
                                        @else
                                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">Üye</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 font-medium text-slate-900 dark:text-slate-100">{{ (int) ($user->trade_score ?? 0) }}</td>
                                    <td class="px-6 py-4">
                                        @if($user->isBanned())
                                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-red-100 dark:bg-red-900/50 text-red-800 dark:text-red-300">Banlı</span>
                                            <div class="text-xs text-slate-500 dark:text-slate-400">{{ $user->banned_at?->format('d.m.Y H:i') }}</div>
                                            @if($user->banned_until)
                                                <div class="text-xs text-slate-500 dark:text-slate-400">Bitiş: {{ $user->banned_until->format('d.m.Y') }}</div>
                                            @else
                                                <div class="text-xs text-slate-500 dark:text-slate-400">Sınırsız</div>
                                            @endif
                                            @if($user->ban_reason)
                                                <div class="text-xs text-slate-600 dark:text-slate-400 mt-0.5" title="{{ $user->ban_reason }}">{{ Str::limit($user->ban_reason, 25) }}</div>
                                            @endif
                                        @else
                                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-300">Aktif</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2 flex-wrap">
                                            @if($user->role !== 'admin')
                                                @if($user->isBanned())
                                                    <form action="{{ route('admin.users.unban', $user) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-xs px-2 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white font-medium">Yasağı kaldır</button>
                                                    </form>
                                                @else
                                                    <button type="button" onclick="openBanModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ route('admin.users.ban', $user) }}')" class="text-xs px-2 py-1 rounded bg-red-600 hover:bg-red-700 text-white font-medium">Banla</button>
                                                @endif
                                            @endif
                                            <button type="button" onclick="document.getElementById('deduct-{{ $user->id }}').classList.toggle('hidden')" class="text-xs px-2 py-1 rounded bg-amber-600 hover:bg-amber-700 text-white font-medium">Puan düşür</button>
                                        </div>
                                        <form id="deduct-{{ $user->id }}" action="{{ route('admin.users.deduct-points', $user) }}" method="POST" class="hidden mt-2 flex items-center gap-2 justify-end">
                                            @csrf
                                            <input type="number" name="points" min="1" max="1000" value="1" class="w-20 rounded border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 text-sm py-1 px-2">
                                            <button type="submit" class="text-xs px-2 py-1 rounded bg-slate-700 hover:bg-slate-800 text-white font-medium">Uygula</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-slate-400 dark:text-slate-500">Kullanıcı bulunamadı.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-3 border-t border-slate-100 dark:border-slate-700">
                    {{ $users->links() }}
                </div>
            </div>

            <!-- Ban modal -->
            <dialog id="banModal" class="rounded-2xl shadow-xl border border-slate-200 dark:border-slate-600 dark:bg-slate-800 p-0 w-[calc(100%-2rem)] sm:w-full max-w-md mx-auto backdrop:bg-black/30">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-1">Kullanıcıyı Banla</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4" id="banModalUserName">—</p>
                    <form id="banForm" method="POST" action="">
                        @csrf
                        <div class="mb-4">
                            <label for="ban_days" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Ban süresi</label>
                            <select name="ban_days" id="ban_days" class="w-full rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 text-sm" required>
                                <option value="1">1 gün</option>
                                <option value="7">7 gün</option>
                                <option value="30">30 gün</option>
                                <option value="0">Sınırsız</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="ban_reason" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Ban sebebi <span class="text-red-500 dark:text-red-400">*</span></label>
                            <textarea name="ban_reason" id="ban_reason" rows="3" class="w-full rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 text-sm" placeholder="Örn: Hakaret, kurallara aykırı davranış..." maxlength="500" required></textarea>
                        </div>
                        <div class="flex gap-2 justify-end">
                            <button type="button" onclick="document.getElementById('banModal').close()" class="px-4 py-2 rounded-lg border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-700">İptal</button>
                            <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-medium">Banla</button>
                        </div>
                    </form>
                </div>
            </dialog>
            <script>
                function openBanModal(userId, userName, banUrl) {
                    document.getElementById('banModalUserName').textContent = '"' + userName + '" banlanacak.';
                    var form = document.getElementById('banForm');
                    form.action = banUrl;
                    form.querySelector('[name="ban_reason"]').value = '';
                    document.getElementById('banModal').showModal();
                }
            </script>
        </div>
    </div>
</x-app-layout>
