@if ($paginator->hasPages())
<div class="flex flex-col sm:flex-row items-center justify-between gap-4">
    <!-- Info dan Per Page Selector -->
    <div class="flex flex-col sm:flex-row items-center gap-4">
        <p class="text-sm text-gray-400">
            Menampilkan
            <span class="font-medium text-white">{{ $paginator->firstItem() ?? 0 }}</span>
            -
            <span class="font-medium text-white">{{ $paginator->lastItem() ?? 0 }}</span>
            dari
            <span class="font-medium text-white">{{ $paginator->total() }}</span>
            data
        </p>

        <!-- Per Page Dropdown -->
        <div class="flex items-center gap-2">
            <label for="per_page" class="text-sm text-gray-400">Tampilkan:</label>
            <select id="per_page" onchange="changePerPage(this.value)"
                    class="px-3 py-1.5 bg-dark-700 border border-gray-700 rounded-lg text-white text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 cursor-pointer">
                @foreach([10, 25, 50, 100] as $size)
                    <option value="{{ $size }}" {{ request('per_page', 15) == $size ? 'selected' : '' }}>
                        {{ $size }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex items-center gap-1">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-600 bg-dark-800 border border-gray-700 rounded-lg cursor-not-allowed">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Prev
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
               class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-300 bg-dark-700 border border-gray-700 rounded-lg hover:bg-dark-600 hover:text-white transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Prev
            </a>
        @endif

        {{-- Pagination Elements --}}
        <div class="hidden sm:flex items-center gap-1">
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="px-3 py-2 text-sm text-gray-500">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium text-white bg-gradient-to-r from-emerald-500 to-teal-500 rounded-lg">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium text-gray-300 bg-dark-700 border border-gray-700 rounded-lg hover:bg-dark-600 hover:text-white transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        {{-- Mobile Page Info --}}
        <span class="sm:hidden px-3 py-2 text-sm text-gray-400">
            {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
        </span>

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
               class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-300 bg-dark-700 border border-gray-700 rounded-lg hover:bg-dark-600 hover:text-white transition-colors">
                Next
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @else
            <span class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-600 bg-dark-800 border border-gray-700 rounded-lg cursor-not-allowed">
                Next
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </span>
        @endif
    </nav>
</div>

<script>
function changePerPage(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    url.searchParams.delete('page'); // Reset to first page
    window.location.href = url.toString();
}
</script>
@endif
