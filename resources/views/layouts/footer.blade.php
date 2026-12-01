<footer class="bg-slate-900 dark:bg-slate-950 text-slate-400 py-8 sm:py-12 mt-auto border-t border-slate-800 dark:border-slate-800 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <div class="col-span-1 md:col-span-1">
                <div class="flex items-center gap-2 mb-4">
                    <div class="bg-white/10 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                    </div>
                    <span class="text-xl font-bold text-white">Bilet Takas</span>
                </div>
                <p class="text-sm text-slate-500 leading-relaxed">
                    Türkiye'nin en güvenilir bilet pazaryeri. Biletini güvenle al, güvenle sat.
                </p>
            </div>
            
            <div>
                <h4 class="text-white font-semibold mb-4">Kurumsal</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">Hakkımızda</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">Destek</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">İletişim</a></li>
                    <li><a href="{{ route('security-tips') }}" class="hover:text-white transition-colors">Güvenlik İpuçları</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">Yasal</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('terms') }}" class="hover:text-white transition-colors">Kullanım Koşulları</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-white transition-colors">Gizlilik Politikası</a></li>
                </ul>
            </div>
        </div>
        
        <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm">
            <div>
                &copy; {{ date('Y') }} Bilet Takas. Tüm hakları saklıdır.
            </div>
            <div class="flex gap-4">
                <a href="#" class="text-slate-500 hover:text-white transition-colors"><span class="sr-only">Twitter</span><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path></svg></a>
                <a href="#" class="text-slate-500 hover:text-white transition-colors"><span class="sr-only">Instagram</span><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 014.14 2.465c.636-.247 1.363-.416 2.427-.465C7.673 2.013 8.028 2 12.315 2zm-1.096 3.827a4.265 4.265 0 00-3.6 3.6 4.265 4.265 0 003.6-3.6zm-1.613 6.643a2.57 2.57 0 113.6 3.6 2.57 2.57 0 01-3.6-3.6zm.43 5.4a3.57 3.57 0 105.1-5.1 3.57 3.57 0 00-5.1 5.1z" clip-rule="evenodd"></path></svg></a>
            </div>
        </div>
    </div>
</footer>
