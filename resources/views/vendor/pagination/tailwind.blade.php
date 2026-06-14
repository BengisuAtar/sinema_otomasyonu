@if ($paginator->hasPages())
    <div class="flex justify-center mt-12 mb-8">
        <nav class="inline-flex items-center gap-2" role="navigation" aria-label="Pagination">
            
            {{-- Önceki Sayfa Oku --}}
            @if ($paginator->onFirstPage())
                <span class="flex items-center justify-center w-10 h-10 rounded-lg bg-gray-800 text-gray-600 cursor-not-allowed select-none">
                    &laquo;
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="flex items-center justify-center w-10 h-10 rounded-lg bg-gray-800 text-gray-300 hover:bg-gray-700 hover:text-white transition-all shadow-sm">
                    &laquo;
                </a>
            @endif

            {{-- Sayfa Numaraları --}}
            @foreach ($elements as $element)
                {{-- "..." Ayırıcıları --}}
                @if (is_string($element))
                    <span class="flex items-center justify-center w-10 h-10 rounded-lg bg-gray-800 text-gray-500 select-none">
                        {{ $element }}
                    </span>
                @endif

                {{-- Numaralar --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            {{-- Aktif Sayfa: Sarı Arka Plan, Siyah Yazı ve Hafif Sarı Parlama --}}
                            <span class="flex items-center justify-center w-10 h-10 rounded-lg bg-yellow-500 text-black font-bold shadow-lg shadow-yellow-500/30 select-none transition-all">
                                {{ $page }}
                            </span>
                        @else
                            {{-- Diğer Sayfalar: Koyu Gri Arka Plan --}}
                            <a href="{{ $url }}" class="flex items-center justify-center w-10 h-10 rounded-lg bg-gray-800 text-gray-300 hover:bg-gray-700 hover:text-white transition-all shadow-sm">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Sonraki Sayfa Oku --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="flex items-center justify-center w-10 h-10 rounded-lg bg-gray-800 text-gray-300 hover:bg-gray-700 hover:text-white transition-all shadow-sm">
                    &raquo;
                </a>
            @else
                <span class="flex items-center justify-center w-10 h-10 rounded-lg bg-gray-800 text-gray-600 cursor-not-allowed select-none">
                    &raquo;
                </span>
            @endif
            
        </nav>
    </div>
@endif