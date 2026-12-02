@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Gallery pagination" class="flex flex-col items-center gap-3">
        <div class="flex flex-wrap items-center justify-center gap-2">
            @if ($paginator->onFirstPage())
                <span class="album-filter cursor-not-allowed opacity-40">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="album-filter">Previous</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex h-9 min-w-9 items-center justify-center px-2 text-xs font-semibold text-slate-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="album-filter is-active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="album-filter">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="album-filter">Next</a>
            @else
                <span class="album-filter cursor-not-allowed opacity-40">Next</span>
            @endif
        </div>

        <p class="text-center text-[11px] font-medium text-slate-400">
            Showing {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </p>
    </nav>
@endif
