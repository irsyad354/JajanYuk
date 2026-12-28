@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted">
            Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }}
        </p>
        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="btn btn-outline btn-sm border-line! bg-[#eadfd9]! text-[#6b5a60]!" aria-disabled="true"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-outline btn-sm" aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="hidden px-2 text-sm text-muted sm:inline">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="btn btn-sm hidden bg-primary text-white sm:inline-flex">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="btn btn-outline btn-sm hidden sm:inline-flex">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-outline btn-sm" aria-label="Berikutnya"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
            @else
                <span class="btn btn-outline btn-sm border-line! bg-[#eadfd9]! text-[#6b5a60]!" aria-disabled="true"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></span>
            @endif
        </div>
    </nav>
@endif
