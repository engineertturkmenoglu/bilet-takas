<x-app-layout>
    <x-slot name="title">Kategori Yönetimi - Yönetim Paneli</x-slot>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-slate-800 dark:text-slate-100 leading-tight">
                {{ __('Kategori Yönetimi') }}
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400">← Panele dön</a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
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

            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100">Yeni kategori ekle</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Bilet satışında kullanıcılar bu kategorilerden birini seçer.</p>
                </div>
                <form action="{{ route('admin.categories.store') }}" method="POST" class="p-6">
                    @csrf
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Örn: Konser, Spor, Tiyatro" class="flex-1 rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 text-sm min-w-0" maxlength="100">
                        <button type="submit" class="px-4 py-2 bg-slate-800 dark:bg-slate-700 text-white text-sm font-semibold rounded-lg hover:bg-primary-600 transition shrink-0">Ekle</button>
                    </div>
                    @error('name')
                        <p class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </form>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100">Mevcut kategoriler</h3>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($categories as $category)
                        <div class="px-6 py-4 flex items-center justify-between gap-4">
                            <div>
                                <span class="font-medium text-slate-900 dark:text-slate-100">{{ $category->name }}</span>
                                <span class="text-sm text-slate-500 dark:text-slate-400 ml-2">({{ $category->tickets_count }} ilan)</span>
                            </div>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Bu kategoriyi silmek istediğinize emin misiniz? İçinde bilet varsa silinemez.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 font-medium disabled:opacity-50 disabled:cursor-not-allowed" @if($category->tickets_count > 0) disabled title="Bu kategoriye ait biletler var" @endif>Sil</button>
                            </form>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-slate-500 dark:text-slate-400 text-sm">
                            Henüz kategori yok. Yukarıdan yeni kategori ekleyin.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
