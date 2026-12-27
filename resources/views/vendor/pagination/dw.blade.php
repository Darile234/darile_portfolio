@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex items-center justify-center gap-2">
        @if ($paginator->onFirstPage())
            <span class="flex size-11 items-center justify-center border border-line text-silver/40" aria-disabled="true"><i data-lucide="chevron-left" class="size-4"></i></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex size-11 items-center justify-center border border-line text-silver transition hover:border-gold hover:text-gold" aria-label="Previous page"><i data-lucide="chevron-left" class="size-4"></i></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-silver">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="flex size-11 items-center justify-center bg-gold-fill text-sm font-semibold text-on-gold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="flex size-11 items-center justify-center border border-line text-sm text-silver transition hover:border-gold hover:text-gold" aria-label="Page {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex size-11 items-center justify-center border border-line text-silver transition hover:border-gold hover:text-gold" aria-label="Next page"><i data-lucide="chevron-right" class="size-4"></i></a>
        @else
            <span class="flex size-11 items-center justify-center border border-line text-silver/40" aria-disabled="true"><i data-lucide="chevron-right" class="size-4"></i></span>
        @endif
    </nav>
@endif
