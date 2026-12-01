<x-guest-layout>
    <div class="pt-4 bg-slate-50 min-h-screen">
        <div class="min-h-screen flex flex-col items-center pt-6 sm:pt-0">
            <div class="w-full sm:max-w-xl mt-6 p-8 bg-white shadow-md overflow-hidden sm:rounded-2xl">
                <h1 class="text-2xl font-bold text-slate-900 mb-2">İletişim</h1>
                <p class="text-slate-600 mb-8">Sorularınız veya şikayetleriniz için bize ulaşın.</p>

                <div class="space-y-6">
                    <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900">E-posta</h3>
                            <a href="mailto:destek@bilettakas.com" class="text-primary-600 hover:underline">destek@bilettakas.com</a>
                        </div>
                    </div>
                    <p class="text-sm text-slate-500">
                        Genellikle 24 saat içinde yanıt veriyoruz. Acil durumlar için e-posta konu satırında "Acil" yazabilirsiniz.
                    </p>
                </div>

                <p class="text-slate-500 text-sm mt-8">
                    <a href="{{ url('/') }}" class="text-primary-600 hover:underline">← Ana Sayfaya Dön</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
