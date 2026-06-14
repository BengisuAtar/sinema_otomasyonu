<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-yellow-500 leading-tight">
            {{ __('Admin Kontrol Merkezi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                
                <div class="bg-gray-800 overflow-hidden shadow-lg rounded-xl border border-gray-700 p-6 flex items-center hover:border-blue-500 transition-colors duration-300">
                    <div class="p-4 rounded-full bg-blue-500/20 text-blue-400 mr-5 shadow-inner border border-blue-500/30">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 font-semibold uppercase tracking-wider">Kayıtlı Kullanıcı</p>
                        <p class="text-4xl font-black text-white mt-1">{{ $totalUsers }}</p>
                    </div>
                </div>

                <div class="bg-gray-800 overflow-hidden shadow-lg rounded-xl border border-gray-700 p-6 flex items-center hover:border-yellow-500 transition-colors duration-300">
                    <div class="p-4 rounded-full bg-yellow-500/20 text-yellow-500 mr-5 shadow-inner border border-yellow-500/30">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 font-semibold uppercase tracking-wider">Vitrindeki Filmler</p>
                        <p class="text-4xl font-black text-white mt-1">{{ $totalMovies }}</p>
                    </div>
                </div>

                <div class="bg-gray-800 overflow-hidden shadow-lg rounded-xl border border-gray-700 p-6 flex items-center hover:border-green-500 transition-colors duration-300">
                    <div class="p-4 rounded-full bg-green-500/20 text-green-400 mr-5 shadow-inner border border-green-500/30">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 font-semibold uppercase tracking-wider">Toplam Etkileşim</p>
                        <p class="text-4xl font-black text-white mt-1">{{ $totalReviews }}</p>
                    </div>
                </div>

            </div>
            
            <div class="bg-gray-800 overflow-hidden shadow-lg rounded-xl border border-gray-700 p-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h3 class="text-xl font-bold text-white mb-2">Sisteme Hoş Geldin, Yönetici!</h3>
                    <p class="text-gray-400">Yukarıdaki panelden platformun güncel istatistiklerini canlı olarak takip edebilirsin. Şu an her şey sorunsuz ve tıkır tıkır işliyor.</p>
                </div>
                
                <div class="shrink-0">
                    <a href="{{ url('/fetch-movies') }}" onclick="return confirm('TMDB API sunucularına bağlanılacak ve en yeni filmler veritabanına çekilecek. Bu işlem birkaç saniye sürebilir. Onaylıyor musunuz?')" class="inline-flex items-center bg-yellow-500 hover:bg-yellow-400 text-black font-bold py-3 px-6 rounded-lg transition-all shadow-md">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        Filmleri API'dan Güncelle
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>