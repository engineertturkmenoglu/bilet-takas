<x-guest-layout>
    <div class="pt-4 bg-slate-50 min-h-screen">
        <div class="min-h-screen flex flex-col items-center pt-6 sm:pt-0">
            <div class="w-full sm:max-w-2xl mt-6 p-6 bg-white shadow-md overflow-hidden sm:rounded-lg prose">
                <h1>Kullanım Koşulları</h1>
                <p>Son Güncelleme: {{ date('d.m.Y') }}</p>

                <h2>1. Kabul</h2>
                <p>Bilet Takas platformunu kullanarak bu koşulları kabul etmiş sayılırsınız.</p>

                <h2>2. Bilet Satışı</h2>
                <p>Satıcılar, sattıkları biletin geçerliliğinden ve doğruluğundan sorumludur. Sahte veya geçersiz bilet satışı durumunda yasal işlem başlatılır.</p>

                <h2>3. İadeler</h2>
                <p>Etkinlik iptal edilmediği sürece satın alınan biletlerin iadesi mümkün değildir. Bilet Takas, alıcı ve satıcı arasındaki anlaşmazlıklarda hakem rolü üstlenir.</p>

                <h2>4. Komisyonlar</h2>
                <p>Platform üzerinden yapılan her satıştan %3 komisyon kesilir. Bu oran önceden haber verilmeksizin değiştirilebilir.</p>
            </div>
        </div>
    </div>
</x-guest-layout>
