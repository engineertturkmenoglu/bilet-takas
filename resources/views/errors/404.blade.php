<x-guest-layout>
    <x-slot name="title">Sayfa bulunamadı - Bilet Takas</x-slot>
    <div class="min-h-screen flex flex-col items-center justify-center px-4 bg-slate-50 -mt-8">
        <div class="text-center max-w-md">
            <div class="mb-8 inline-flex items-center justify-center w-24 h-24 rounded-full bg-slate-100 text-slate-400">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h1 class="text-3xl font-bold text-slate-900 mb-2">Sayfa bulunamadı</h1>
            <p class="text-slate-600 mb-8">Aradığınız sayfa taşınmış veya kaldırılmış olabilir.</p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-slate-900 text-white font-semibold hover:bg-primary-600 transition">Ana Sayfa</a>
                <a href="{{ route('tickets.index') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl border border-slate-200 text-slate-700 font-semibold hover:bg-slate-100 transition">Biletlere Göz At</a>
            </div>
        </div>
    </div>
</x-guest-layout>
