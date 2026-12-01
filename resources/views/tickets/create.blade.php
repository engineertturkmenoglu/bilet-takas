<x-app-layout>
    <div class="py-6 sm:py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100 dark:border-slate-700 transition-colors duration-200">
                <div class="p-4 sm:p-8">
                    <div class="mb-8 border-b border-slate-100 dark:border-slate-700 pb-6">
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                            @guest
                                Adım 1/2 – Bilet bilgileri
                            @else
                                Bilet Satışa Çıkar
                            @endguest
                        </h2>
                        <p class="text-slate-500 dark:text-slate-400 mt-1">
                            @guest
                                Önce bilet detaylarını gir. Sonra hesap oluşturup ilanı yayınlayacağız.
                            @else
                                Etkinlik detaylarını girerek biletini hemen listele.
                            @endguest
                        </p>
                    </div>

                    <form method="POST" action="{{ auth()->check() ? route('tickets.store') : route('tickets.create.step1') }}" enctype="multipart/form-data" class="space-y-6" x-data="{ loading: false }" @submit="loading = true">
                        @csrf

                        <!-- Kategori -->
                        <div>
                            <x-input-label for="category_id" :value="__('Kategori')" />
                            <select id="category_id" name="category_id" required class="block mt-1 w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 shadow-sm transition-colors duration-200">
                                <option value="">{{ __('Kategori seçin') }}</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @if($categories->isEmpty())
                                <p class="mt-1 text-xs text-amber-600 dark:text-amber-400">Henüz kategori eklenmemiş. Yönetici panelden kategori ekleyebilirsiniz.</p>
                            @endif
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>

                        <!-- Image -->
                        <div>
                            <x-input-label for="image" :value="__('Bilet / Etkinlik Görseli (opsiyonel)')" />
                            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/jpg,image/webp" class="block mt-1 w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-slate-100 dark:file:bg-slate-700 file:text-slate-700 dark:file:text-slate-200 hover:file:bg-slate-200 dark:hover:file:bg-slate-600 transition-colors">
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">JPEG, PNG, WebP. Maks. 2 MB.</p>
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Etkinlik Başlığı')" />
                            <x-text-input id="title" class="block mt-1 w-full p-3" type="text" name="title" :value="old('title')" required autofocus placeholder="Örn: Tarkan Harbiye Konseri" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Açıklama / Detaylar')" />
                            <textarea id="description" name="description" rows="4" class="block mt-1 w-full border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 dark:placeholder-slate-400 focus:border-primary-500 focus:ring-primary-500 rounded-xl shadow-sm p-3 transition-colors duration-200" placeholder="Koltuk no, blok bilgisi vb." required>{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Price -->
                            <div>
                                <x-input-label for="price" :value="__('Fiyat (₺)')" />
                                <div class="relative mt-1 rounded-md shadow-sm">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-gray-500 dark:text-slate-400 sm:text-sm">₺</span>
                                    </div>
                                    <x-text-input id="price" class="block w-full pl-8 p-3" type="number" step="0.01" name="price" :value="old('price')" required placeholder="0.00" />
                                </div>
                                <x-input-error :messages="$errors->get('price')" class="mt-2" />
                            </div>

                            <!-- Event Date (geçmiş tarih seçilemez - min tarayıcı yerel saatiyle ayarlanır) -->
                            <div>
                                <x-input-label for="event_date" :value="__('Etkinlik Tarihi ve Saati')" />
                                <input id="event_date" type="datetime-local" name="event_date" value="{{ old('event_date') }}"
                                    required
                                    class="block mt-1 w-full rounded-xl border-gray-300 dark:border-slate-500 dark:bg-slate-700 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 shadow-sm transition duration-200 p-3" />
                                <x-input-error :messages="$errors->get('event_date')" class="mt-2" />
                            </div>
                        </div>

                        <!-- İl (Türkiye illeri) -->
                        <div>
                            <x-input-label for="city" :value="__('İl')" />
                            <select id="city" name="city" required class="block mt-1 w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 shadow-sm transition-colors duration-200">
                                <option value="">{{ __('İl seçin') }}</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city }}" {{ old('city') === $city ? 'selected' : '' }}>{{ $city }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('city')" class="mt-2" />
                        </div>

                        <!-- Location -->
                        <div>
                            <x-input-label for="location" :value="__('Konum / Mekan')" />
                            <x-text-input id="location" class="block mt-1 w-full p-3" type="text" name="location" :value="old('location')" required placeholder="Örn: Harbiye Cemil Topuzlu Açıkhava Tiyatrosu" />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-4 pt-4">
                            <x-primary-button class="w-full justify-center py-3 text-base" ::disabled="loading">
                                @guest
                                    <span x-show="!loading">{{ __('Devam') }}</span>
                                    <span x-show="loading" class="flex items-center">
                                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        {{ __('İşleniyor...') }}
                                    </span>
                                @else
                                    <span x-show="!loading">{{ __('Bileti Yayınla') }}</span>
                                    <span x-show="loading" class="flex items-center">
                                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        {{ __('Yayınlanıyor...') }}
                                    </span>
                                @endguest
                            </x-primary-button>
                            
                            <a href="{{ route('tickets.index') }}" class="w-full inline-flex items-center justify-center px-4 py-3 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-xl font-semibold text-xs text-gray-700 dark:text-slate-200 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('İptal') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        (function() {
            function startOfTodayLocal() {
                var d = new Date();
                d.setHours(0, 0, 0, 0);
                var y = d.getFullYear();
                var m = String(d.getMonth() + 1).padStart(2, '0');
                var day = String(d.getDate()).padStart(2, '0');
                return y + '-' + m + '-' + day + 'T00:00';
            }
            var el = document.getElementById('event_date');
            if (el) {
                el.min = startOfTodayLocal();
                if (el.value && el.value < el.min) el.value = '';
                el.addEventListener('change', function() {
                    var min = startOfTodayLocal();
                    if (this.value && this.value < min) {
                        this.value = '';
                        this.setCustomValidity('Etkinlik tarihi bugün veya sonrası olmalıdır.');
                    } else {
                        this.setCustomValidity('');
                    }
                });
                el.addEventListener('input', function() {
                    if (this.value && this.value < startOfTodayLocal()) {
                        this.setCustomValidity('Etkinlik tarihi bugün veya sonrası olmalıdır.');
                    } else {
                        this.setCustomValidity('');
                    }
                });
            }
        })();
    </script>
    @endpush
</x-app-layout>
