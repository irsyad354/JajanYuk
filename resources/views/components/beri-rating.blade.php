@props(['menu', 'nilai' => null])
<form method="POST" action="{{ route('rating.store', $menu) }}" class="flex flex-wrap items-center" aria-label="Beri rating {{ $menu->nama_menu }}">
    @csrf
    <span class="mr-1 text-sm text-muted">{{ $nilai ? 'Rating kamu:' : 'Beri rating:' }}</span>
    @for ($n = 1; $n <= 5; $n++)
        <button name="rating" value="{{ $n }}" title="{{ $n }} bintang"
            @class(['grid size-11 place-items-center rounded-lg text-lg transition-colors hover:bg-cream-deep', 'text-bintang' => $nilai && $n <= $nilai, 'text-line-strong hover:text-bintang' => ! $nilai || $n > $nilai])>
            <i class="{{ $nilai && $n <= $nilai ? 'fa-solid' : 'fa-regular' }} fa-star" aria-hidden="true"></i><span class="sr-only">{{ $n }} bintang</span>
        </button>
    @endfor
</form>
