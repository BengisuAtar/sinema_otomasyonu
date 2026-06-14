<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Film Kitaplığım') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">
            
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 shadow-xl">
                <h3 class="text-2xl font-bold text-green-400 mb-6 flex items-center gap-2">
                    ✓ İzlediğim Filmler <span class="text-sm bg-green-900/50 text-green-300 px-2 py-0.5 rounded-full">{{ $watchedMovies->count() }}</span>
                </h3>
                
                @if($watchedMovies->isEmpty())
                    <p class="text-gray-400 italic">Henüz izlediğin bir film işaretlemedin.</p>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
                        @foreach($watchedMovies as $movie)
                            <a href="{{ route('movie.show', $movie->slug) }}" class="bg-gray-900 rounded-lg overflow-hidden flex flex-col transition-transform transform hover:scale-105 border border-gray-700 shadow-md">
                                <img src="https://image.tmdb.org/t/p/w500{{ $movie->poster_path }}" alt="{{ $movie->title }}" class="w-full h-auto object-cover">
                                <div class="p-3">
                                    <h4 class="font-bold text-sm text-white line-clamp-1">{{ $movie->title }}</h4>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 shadow-xl">
                <h3 class="text-2xl font-bold text-blue-400 mb-6 flex items-center gap-2">
                    + İzleme Listem <span class="text-sm bg-blue-900/50 text-blue-300 px-2 py-0.5 rounded-full">{{ $watchlistMovies->count() }}</span>
                </h3>
                
                @if($watchlistMovies->isEmpty())
                    <p class="text-gray-400 italic">İzleme listene henüz bir film eklemedin.</p>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
                        @foreach($watchlistMovies as $movie)
                            <a href="{{ route('movie.show', $movie->slug) }}" class="bg-gray-900 rounded-lg overflow-hidden flex flex-col transition-transform transform hover:scale-105 border border-gray-700 shadow-md">
                                <img src="https://image.tmdb.org/t/p/w500{{ $movie->poster_path }}" alt="{{ $movie->title }}" class="w-full h-auto object-cover">
                                <div class="p-3">
                                    <h4 class="font-bold text-sm text-white line-clamp-1">{{ $movie->title }}</h4>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>