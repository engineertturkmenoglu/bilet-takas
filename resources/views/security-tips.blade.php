<x-guest-layout>
    <x-slot name="title">Güvenlik İpuçları - Bilet Takas</x-slot>
    <div class="pt-4 bg-slate-50 min-h-screen">
        <div class="min-h-screen flex flex-col items-center pt-6 sm:pt-0">
            <div class="w-full sm:max-w-2xl mt-6 p-8 bg-white shadow-md overflow-hidden sm:rounded-2xl prose prose-slate max-w-none">
                <h1 class="text-2xl font-bold text-slate-900">Güvenlik İpuçları</h1>
                <p class="text-slate-600 leading-relaxed">Bilet alırken ve satarken güvende kalmanız için öneriler.</p>

                <h2 class="text-lg font-semibold text-slate-900 mt-8">Ödeme ve Teslimat</h2>
                <ul class="list-disc pl-6 text-slate-600 space-y-2">
                    <li><strong>Yüz yüze ödeme yapın.</strong> Mümkünse bilet teslimi sırasında nakit veya güvendiğiniz yöntemle ödeme yapın.</li>
                    <li><strong>Bilet önce, ödeme sonra.</strong> Bileti gördükten ve geçerliliğini kontrol ettikten sonra ödeme yapın.</li>
                    <li>Tanımadığınız kişilere önceden havale/EFT yapmaktan kaçının.</li>
                </ul>

                <h2 class="text-lg font-semibold text-slate-900 mt-8">Dolandırıcılık Uyarıları</h2>
                <ul class="list-disc pl-6 text-slate-600 space-y-2">
                    <li>Çok düşük fiyatlı veya “acil satıyorum” baskısı yapan ilanlara dikkat edin.</li>
                    <li>Platform dışında (WhatsApp, Telegram vb.) ödeme talep eden kişileri şüpheli kabul edin.</li>
                    <li>Sahte bilet veya ekran görüntüsü ile satış yapanları destek@bilettakas.com üzerinden bildirin.</li>
                </ul>

                <h2 class="text-lg font-semibold text-slate-900 mt-8">İletişim</h2>
                <p class="text-slate-600">Şüpheli ilan veya kullanıcı gördüğünüzde <a href="{{ route('contact') }}" class="text-primary-600 hover:underline">İletişim</a> sayfasından bize yazın.</p>

                <p class="text-slate-500 text-sm mt-8">
                    <a href="{{ url('/') }}" class="text-primary-600 hover:underline">← Ana Sayfaya Dön</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
