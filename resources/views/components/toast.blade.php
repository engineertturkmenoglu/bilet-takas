@props(['type' => 'success', 'message'])

<div x-data="{ show: true }"
     x-init="setTimeout(() => show = false, 4000)"
     x-show="show"
     x-transition:enter="transform ease-out duration-300 transition"
     x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
     x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
     x-transition:leave="transition ease-in duration-100"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed top-24 right-5 w-full max-w-sm overflow-hidden z-[100] pointer-events-auto">
    
    <div class="relative rounded-2xl shadow-2xl p-4 border flex items-start gap-4 {{ $type === 'success' ? 'bg-white border-green-100' : 'bg-white border-red-100' }}">
        <!-- Detailed Icon -->
        <div class="flex-shrink-0">
            @if($type === 'success')
                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
            @else
                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
            @endif
        </div>

        <!-- Content -->
        <div class="flex-1 pt-0.5">
            <h3 class="text-sm font-bold {{ $type === 'success' ? 'text-green-800' : 'text-red-800' }}">
                {{ $type === 'success' ? 'Başarılı!' : 'Hata Oluştu' }}
            </h3>
            <p class="mt-1 text-sm text-slate-600 leading-relaxed">
                {{ $message }}
            </p>
        </div>

        <!-- Close Button -->
        <button @click="show = false" class="text-slate-400 hover:text-slate-500 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        
        <!-- Progress Bar (Optional Visual Flair) -->
        <div class="absolute bottom-0 left-0 h-1 bg-gradient-to-r {{ $type === 'success' ? 'from-green-500 to-green-400' : 'from-red-500 to-red-400' }}"
             x-bind:style="'width: 100%; transition: width 4s linear;'"
             x-init="setTimeout(() => $el.style.width = '0%', 100)"></div>
    </div>
</div>
