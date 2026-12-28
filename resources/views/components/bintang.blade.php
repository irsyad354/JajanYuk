@props(['nilai' => 0, 'jumlah' => null])
@php $nilai = round((float) $nilai, 1); @endphp
<span {{ $attributes->class('inline-flex items-center gap-1 text-sm') }}>
    @if ($jumlah === 0 || ($jumlah === null && ! $nilai))
        <span class="text-muted">Belum ada rating</span>
    @else
        <i class="fa-solid fa-star text-bintang" aria-hidden="true"></i>
        <span class="font-semibold"><span class="sr-only">Rating </span>{{ number_format($nilai, 1, ',', '.') }}</span>
        @if ($jumlah !== null)
            <span class="text-muted">({{ $jumlah }}<span class="sr-only"> penilaian</span>)</span>
        @endif
    @endif
</span>
