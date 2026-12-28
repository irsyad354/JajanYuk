@props(['tempat', 'query' => [], 'peta' => true])
@php
    // Menu yang paling mewakili: makanan utama lebih dulu, camilan dan minuman belakangan.
    $menu = $tempat->menu->sortBy(fn ($m) => in_array($m->kategori?->icon, ['camilan', 'minuman'], true))->take(2);
    $foto = $tempat->fotoUtama?->url;
@endphp
<li data-kartu="{{ $tempat->slug }}" class="warung bidang warna-{{ $tempat->warna }}">
    <img src="{{ $foto ?? $tempat->piring }}" alt="" width="164" height="164" @class(['piring', 'foto' => $foto])>
    <h3 class="text-[1.65rem] font-extrabold">
        <a href="{{ route('tempat.show', [$tempat->slug, ...$query]) }}" class="after:absolute after:inset-0 after:z-1 focus-visible:outline-none">{{ $tempat->nama }}</a>
    </h3>
    <p class="mt-1 text-sm">{{ $menu->pluck('nama_menu')->implode(', ') }}</p>
    <p class="font-judul mt-2 text-xl leading-tight font-bold"><x-harga :min="$tempat->menu_min_harga" :max="$tempat->menu_max_harga" /></p>
    <p class="mt-1 text-sm font-semibold">
        {{ collect([
            $tempat->status_buka,
            $tempat->ratings_count ? 'Rating '.number_format($tempat->ratings_avg_rating, 1, ',', '.') : null,
            $tempat->punya_koordinat ? jarak_label($tempat->jarakKampusKm()).' dari UMS' : null,
        ])->filter()->implode(', ') }}
    </p>
    @if ($peta && $tempat->punya_koordinat)
        <button type="button" class="butuh-js relative z-2 mt-2 -mb-1 inline-flex min-h-11 items-center text-sm font-bold underline underline-offset-4" data-lihat-peta="{{ $tempat->slug }}">Tunjukkan di peta<span class="sr-only">: {{ $tempat->nama }}</span></button>
    @endif
</li>
