<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sinema Günlüğü - Hoş Geldiniz</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 font-sans antialiased text-white">

    <nav class="bg-gray-800/50 backdrop-blur-md border-b border-gray-700 fixed w-full z-50 top-0 left-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <x-application-logo />

            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                   @auth
    @if(auth()->user()->is_admin)
        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-400 text-black font-bold rounded-lg transition-all text-sm">Admin Panosu</a>
    @else
        <a href="{{ route('movies.my') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-lg transition-all text-sm border border-blue-500">Filmlerim</a>
    @endif
@else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-300 hover:text-white transition-all">Giriş Yap</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white font-bold rounded-lg transition-all text-sm border border-gray-600">Kayıt Ol</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>


    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-16">
        
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400">Sinema Dünyasını Keşfet</h1>
            <p class="text-gray-400 text-lg">En popüler filmleri incele, kendi kişisel film günlüğünü oluştur.</p>
        </div>
<div class="max-w-7xl mx-auto mb-8 mt-4">
            <form action="{{ url('/') }}" method="GET" class="relative max-w-lg mx-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Film adı ara..." class="w-full bg-gray-800/50 border border-gray-700 text-white rounded-full pl-5 pr-12 py-2.5 focus:outline-none focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 transition-all shadow-sm text-sm placeholder-gray-400">
                
                <button type="submit" class="absolute right-1.5 top-1.5 bottom-1.5 bg-yellow-500 hover:bg-yellow-400 text-black px-3.5 rounded-full transition-all flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </form>

            @php
            // Sitede listelenecek popüler türlerin listesi
            $genres = ['Aksiyon', 'Komedi', 'Dram', 'Bilim Kurgu', 'Korku', 'Animasyon', 'Gerilim', 'Gizem'];
        @endphp

        <div class="flex flex-wrap justify-center gap-2 mt-5 max-w-2xl mx-auto px-4">
            <a href="{{ url('/') }}" class="px-4 py-1.5 rounded-full text-xs font-medium transition-all duration-300 {{ !request('genre') ? 'bg-yellow-500 text-black font-bold shadow-md shadow-yellow-500/20' : 'bg-gray-800/40 text-gray-400 border border-gray-700/60 hover:text-white hover:bg-gray-800' }}">
                Tümü
            </a>

            @foreach($genres as $genre)
                @php
                    // Eğer o an bu türe tıklanmışsa aktif stilini uygula
                    $isActive = request('genre') === $genre;
                    
                    // Mevcut arama kelimesi varsa tür değiştirirken onu da kaybetmemek için linke ekliyoruz
                    $url = url('/?genre=' . urlencode($genre) . (request('search') ? '&search=' . urlencode(request('search')) : ''));
                @endphp
                
                <a href="{{ $url }}" class="px-4 py-1.5 rounded-full text-xs font-medium transition-all duration-300 {{ $isActive ? 'bg-yellow-500 text-black font-bold shadow-md shadow-yellow-500/20' : 'bg-gray-800/40 text-gray-400 border border-gray-700/60 hover:text-white hover:bg-gray-800' }}">
                    {{ $genre }}
                </a>
            @endforeach
        </div>

            @if(request()->has('search') && request('search') != '')
                <div class="flex items-center justify-center mt-3 text-xs">
                    <span class="text-gray-400">"<span class="text-yellow-500 font-bold">{{ request('search') }}</span>" için sonuçlar.</span>
                    <a href="{{ url('/') }}" class="text-gray-500 hover:text-white underline transition-colors ml-2">Temizle</a>
                </div>
            @endif
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach($movies as $movie)
                <a href="{{ route('movie.show', $movie->slug) }}" class="bg-gray-800 rounded-lg overflow-hidden flex flex-col transition-transform transform hover:scale-105 border border-gray-700 shadow-lg">
                    <img src="https://image.tmdb.org/t/p/w500{{ $movie->poster_path }}" alt="{{ $movie->title }}" class="w-full h-auto object-cover">
                    <div class="p-4 flex-grow flex flex-col justify-between">
                        <h3 class="font-bold text-sm text-white line-clamp-2">{{ $movie->title }}</h3>
                        <div class="flex justify-between items-center mt-3">
                            <span class="text-xs text-gray-400">{{ $movie->release_date ? \Carbon\Carbon::parse($movie->release_date)->format('Y') : '' }}</span>
                            <span class="text-xs bg-yellow-500 text-black font-bold px-2 py-0.5 rounded">⭐ {{ $movie->vote_average }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        </div>

        <div class="mt-12">
            {{ $movies->links() }}
        </div>
    </main>
    </main>

</body>
</html>