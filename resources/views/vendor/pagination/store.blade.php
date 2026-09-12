@if ($paginator->hasPages())
    <nav class="flex items-center justify-center gap-2 text-sm">
        @if ($paginator->onFirstPage())
            <span class="px-3 py-2 border text-neutral-400">Anterior</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-2 border border-gold/40 hover:bg-gold hover:text-black">Anterior</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-3 py-2">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="px-3 py-2 border border-gold bg-gold text-black">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-3 py-2 border border-gold/40 hover:bg-gold hover:text-black">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-2 border border-gold/40 hover:bg-gold hover:text-black">Próxima</a>
        @else
            <span class="px-3 py-2 border text-neutral-400">Próxima</span>
        @endif
    </nav>
@endif
