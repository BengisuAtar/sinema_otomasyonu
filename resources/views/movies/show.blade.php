<x-app-layout>
    <div class="relative bg-gray-900 min-h-screen overflow-hidden">
        
        <div class="absolute inset-0 z-0">
            @if($movie->poster_path)
                <img src="https://image.tmdb.org/t/p/original{{ $movie->poster_path }}" class="w-full h-full object-cover opacity-20 blur-md" alt="Arka Plan">
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/80 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 pt-24">
            <div class="flex flex-col md:flex-row gap-12 items-start">
                
                <div class="flex-shrink-0 w-full md:w-1/3 lg:w-1/4">
                    @if($movie->poster_path)
                        <img src="https://image.tmdb.org/t/p/w500{{ $movie->poster_path }}" alt="{{ $movie->title }}" class="w-full rounded-2xl shadow-[0_0_40px_rgba(0,0,0,0.8)] border border-gray-700">
                    @else
                        <div class="w-full h-96 bg-gray-800 rounded-2xl flex items-center justify-center text-gray-500 border border-gray-700">Afiş Yok</div>
                    @endif
                </div>

                <div class="text-white mt-4 md:mt-0">
                    <h1 class="text-4xl md:text-5xl font-extrabold mb-4 tracking-tight">{{ $movie->title }}</h1>
                    
                    <div class="flex flex-wrap items-center gap-4 text-gray-400 mb-8 font-medium">
                        <span>{{ $movie->release_date ? \Carbon\Carbon::parse($movie->release_date)->format('Y') : 'Yıl Belirsiz' }}</span>
                        <span>•</span>
                        <span class="flex items-center text-yellow-500 font-bold bg-gray-800/80 px-3 py-1 rounded-full border border-yellow-600/30 shadow-sm">
                            ⭐ {{ $movie->vote_average }}
                        </span>
                    </div>

                    <h3 class="text-xl font-semibold mb-3 text-gray-200">Özet</h3>
                    <p class="text-gray-300 leading-relaxed text-lg mb-8 max-w-3xl">
                        {{ $movie->overview ?: 'Bu film için henüz Türkçe bir özet bulunmamaktadır.' }}
                    </p>

                   <div class="flex flex-wrap items-center gap-4 mt-8">
                       @if(auth()->user()->is_admin)
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-6 py-3 bg-gray-800 border border-gray-600 rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-gray-700 transition-all shadow-lg">
                                &larr; Panoya Dön
                            </a>
                        @else
                            <a href="{{ url('/') }}" class="inline-flex items-center px-6 py-3 bg-gray-800 border border-gray-600 rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-gray-700 transition-all shadow-lg">
                                &larr; Ana Sayfaya Dön
                            </a>
                        @endif

                        @php
                            // Kullanıcının bu filmdeki durumunu (status) buluyoruz
                            $userMovie = auth()->user()->movies()->where('movie_id', $movie->id)->first();
                            $currentStatus = $userMovie ? $userMovie->pivot->status : null;
                        @endphp

                        <form action="{{ route('movie.toggle', $movie->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="watched">
                            <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg font-bold text-sm uppercase tracking-widest transition-all shadow-lg {{ $currentStatus === 'watched' ? 'bg-green-600 text-white hover:bg-green-500 ring-2 ring-green-400 ring-offset-2 ring-offset-gray-900' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }}">
                                ✓ İzledim
                            </button>
                        </form>

                        <form action="{{ route('movie.toggle', $movie->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="watchlist">
                            <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg font-bold text-sm uppercase tracking-widest transition-all shadow-lg {{ $currentStatus === 'watchlist' ? 'bg-blue-600 text-white hover:bg-blue-500 ring-2 ring-blue-400 ring-offset-2 ring-offset-gray-900' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }}">
                                + Listeme Ekle
                            </button>
                        </form>

                    </div>
                    @php
    // Kullanıcının daha önce bu filme yaptığı bir değerlendirme var mı kontrol ediyoruz
    $myRecord = auth()->check() ? auth()->user()->movies()->where('movie_id', $movie->id)->first() : null;
@endphp

<div class="mt-12 border-t border-gray-700 pt-8">
    <h3 class="text-2xl font-bold text-white mb-6">{{ $myRecord && $myRecord->pivot->rating ? 'Değerlendirmeni Güncelle' : 'Filmi Değerlendir' }}</h3>
    
    <form action="{{ route('movie.review', $movie->id) }}" method="POST" class="bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-700 max-w-2xl relative">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-300 font-bold mb-2">Puanınız (1-5)</label>
            <select name="rating" class="w-full bg-gray-900 border border-gray-600 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-yellow-500 transition-colors" required>
                <option value="5" {{ ($myRecord && $myRecord->pivot->rating == 5) ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5/5) Harika</option>
                <option value="4" {{ ($myRecord && $myRecord->pivot->rating == 4) ? 'selected' : '' }}>⭐⭐⭐⭐ (4/5) Çok İyi</option>
                <option value="3" {{ ($myRecord && $myRecord->pivot->rating == 3) ? 'selected' : '' }}>⭐⭐⭐ (3/5) İdare Eder</option>
                <option value="2" {{ ($myRecord && $myRecord->pivot->rating == 2) ? 'selected' : '' }}>⭐⭐ (2/5) Kötü</option>
                <option value="1" {{ ($myRecord && $myRecord->pivot->rating == 1) ? 'selected' : '' }}>⭐ (1/5) Zaman Kaybı</option>
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-gray-300 font-bold mb-2">İncelemeniz (İsteğe Bağlı)</label>
            <textarea name="review" rows="4" class="w-full bg-gray-900 border border-gray-600 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-yellow-500 transition-colors" placeholder="Film hakkında ne düşünüyorsunuz?">{{ $myRecord ? $myRecord->pivot->review : '' }}</textarea>
        </div>

        <button type="submit" class="bg-yellow-500 hover:bg-yellow-400 text-black font-bold py-2 px-6 rounded-lg transition-all shadow-md">
            {{ $myRecord && $myRecord->pivot->rating ? 'Güncelle' : 'Kaydet' }}
        </button>
    </form>
</div>

<div class="mt-12">
    <h3 class="text-2xl font-bold text-white mb-6">Kullanıcı Yorumları</h3>
    <div class="space-y-4 max-w-2xl">
        @forelse($movie->users()->whereNotNull('movie_user.rating')->get() as $reviewer)
            <div class="bg-gray-800/50 p-4 rounded-lg border border-gray-700 hover:border-gray-500 transition-colors">
                
                <div class="flex items-center justify-between mb-3">
                    <span class="font-bold text-yellow-500">{{ $reviewer->name }}</span>
                    
                    <div class="flex items-center gap-3">
                        <span class="text-sm bg-gray-900 px-2 py-1 rounded text-gray-300 shadow-sm border border-gray-700">⭐ {{ $reviewer->pivot->rating }} / 5</span>
                        
                        @if(auth()->check() && (auth()->id() === $reviewer->id || auth()->user()->is_admin))
                            <form action="{{ route('movie.review.delete', ['movie' => $movie->id, 'user' => $reviewer->id]) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-white text-xs font-bold bg-red-900/30 hover:bg-red-600 px-3 py-1 rounded border border-red-500/30 transition-all" onclick="return confirm('Bu yorumu silmek istediğinize emin misiniz?')">
                                    Kaldır
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                
                @if($reviewer->pivot->review)
                    <p class="text-gray-300 text-sm leading-relaxed">"{{ $reviewer->pivot->review }}"</p>
                @endif
            </div>
        @empty
            <p class="text-gray-500 italic bg-gray-800/30 p-4 rounded-lg border border-gray-700/50">Bu film için henüz bir inceleme yapılmamış. İlk yorumu siz yapın!</p>
        @endforelse
    </div>
</div>
                </div>
                
            </div>
        </div>
    </div>
</x-app-layout>