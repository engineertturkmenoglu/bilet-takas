<x-guest-layout>
    <div class="pt-4 bg-slate-50 min-h-screen">
        <div class="min-h-screen flex flex-col items-center pt-6 sm:pt-0">
            <div class="w-full sm:max-w-2xl mt-6 p-8 bg-white shadow-md overflow-hidden sm:rounded-2xl prose prose-slate max-w-none">
                <h1 class="text-2xl font-bold text-slate-900">Hakkımızda</h1>
                <p class="text-slate-600 leading-relaxed">
                    <strong>Bilet Takas</strong>, etkinlik biletlerini güvenle alıp satmanızı sağlayan bir pazar yeridir. 
                    Letgo tarzı çalışır: satıcı ile alıcı doğrudan mesajlaşır, ödeme ve teslimat kendi aranızda anlaşarak yapılır.
                </p>

                <h2 class="text-lg font-semibold text-slate-900 mt-8">Nasıl Çalışır?</h2>
                <ul class="list-disc pl-6 text-slate-600 space-y-2">
                    <li><strong>Satıcı</strong> bilet ilanı açar (etkinlik, fiyat, tarih).</li>
                    <li><strong>Alıcı</strong> ilanda "Satıcıyla İletişime Geç" ile mesaj atar.</li>
                    <li>Ödeme ve bilet teslimi satıcı ile alıcı arasında (nakit, havale vb.) yapılır.</li>
                    <li>Satıcı satış tamamlanınca "Satıldı Olarak İşaretle" ile kime sattığını seçer.</li>
                </ul>

                <h2 class="text-lg font-semibold text-slate-900 mt-8">Güvenlik</h2>
                <p class="text-slate-600 leading-relaxed">
                    Platform üzerinden ödeme alınmadığı için kart bilgisi toplanmaz. 
                    Yüz yüze veya güvendiğiniz yöntemlerle ödeme yapmanızı öneririz. 
                    Şüpheli ilan veya kullanıcıları destek üzerinden bildirebilirsiniz.
                </p>

                <p class="text-slate-500 text-sm mt-8">
                    <a href="{{ url('/') }}" class="text-primary-600 hover:underline">← Ana Sayfaya Dön</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
