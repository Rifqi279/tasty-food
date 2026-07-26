@if ($paginator->hasPages())
<nav class="flex justify-center mt-12">
    <div class="inline-flex items-center gap-2">

        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="flex items-center justify-center w-12 h-12 rounded-xl border border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed">
                ❮
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               class="flex items-center justify-center w-12 h-12 rounded-xl border border-gray-200 bg-white shadow-sm hover:bg-amber-500 hover:text-white hover:border-amber-500 transition-all duration-300">
                ❮
            </a>
        @endif

        {{-- Nomor Halaman --}}
        @foreach ($elements as $element)

            @if (is_string($element))
                <span class="px-2 text-gray-400">
                    {{ $element }}
                </span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)

                    @if ($page == $paginator->currentPage())
                        <span class="px-4 h-12 flex items-center justify-center rounded-xl bg-black text-white font-semibold shadow-md">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           class="px-4 h-12 flex items-center justify-center rounded-xl text-gray-700 font-medium hover:bg-amber-500 hover:text-white transition-all duration-300">
                            {{ $page }}
                        </a>
                    @endif

                @endforeach
            @endif

        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               class="flex items-center justify-center w-12 h-12 rounded-xl border border-gray-200 bg-white shadow-sm hover:bg-amber-500 hover:text-white hover:border-amber-500 transition-all duration-300">
                ❯
            </a>
        @else
            <span class="flex items-center justify-center w-12 h-12 rounded-xl border border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed">
                ❯
            </span>
        @endif

    </div>
</nav>
@endif