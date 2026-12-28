<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
@php
    $namaKategori = $kategoriList->pluck('nama', 'slug');
    // Tautan yang sama dengan satu syarat dilepas.
    $tanpa = function (string $kunci, ?string $nilai = null) use ($filter) {
        $sisa = ['q' => $filter['q'] ?: null, 'kategori' => $filter['kategori'], 'min' => $filter['min'], 'max' => $filter['max'], 'urut' => $filter['urut'] === 'terbaru' ? null : $filter['urut']];
        $sisa[$kunci] = $nilai === null ? null : array_values(array_diff($sisa[$kunci], [$nilai]));

        return route('home', array_filter($sisa));
    };
@endphp
<body class="beranda font-sans antialiased" data-gelembung>
    <a href="#hasil" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[70] btn btn-primary">Lewati ke daftar tempat</a>
    @include('partials.menu-situs')

    <section class="peta-latar" aria-label="Peta">
        <div data-peta="{{ json_encode($config) }}" class="h-full" role="application" aria-label="Peta tempat makan sekitar UMS"></div>
        <button type="button" data-peta-lokasi class="btn btn-outline butuh-js absolute top-[84px] right-3 z-[1000] lg:top-3">
            <i class="fa-solid fa-crosshairs" aria-hidden="true"></i><span>Lokasi saya</span>
        </button>
    </section>

    <header class="kepala">
        <form id="form-cari" method="GET" action="{{ route('home') }}" role="search" class="flex gap-2">
            <button type="button" class="btn btn-outline apung butuh-js px-3.5" data-menu-buka aria-controls="menu-situs" aria-expanded="false">
                <i class="fa-solid fa-bars" aria-hidden="true"></i><span class="max-sm:sr-only">Menu</span>
            </button>
            <label for="q" class="sr-only">Cari menu atau nama tempat</label>
            <input id="q" name="q" value="{{ $filter['q'] }}" type="search" maxlength="100" placeholder="Cari soto, mie ayam..." class="input apung min-w-0 flex-1">
            <button class="btn btn-primary apung px-4"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span class="max-sm:sr-only">Cari</span></button>
        </form>
    </header>

    <main id="konten" class="lembar">
        <div class="space-y-5 px-5 pt-6 pb-28 sm:px-6 lg:pb-10">
            <x-flash />

            <div>
                <a href="{{ route('sambutan') }}" class="font-judul text-lg font-extrabold text-primary">JajanYuk</a>
                <h1 class="text-4xl font-extrabold">Lagi pengin makan apa?</h1>
                <x-filter-kategori form="form-cari" class="mt-3" :daftar="$kategoriList" :pilih="$filter['kategori']" />
            </div>

            <x-filter-harga form="form-cari" :min="request('min')" :max="request('max')" :batas="$batasHarga" />
            <noscript><button form="form-cari" class="btn btn-outline w-full">Terapkan filter</button></noscript>

            <section id="hasil" aria-labelledby="judul-hasil">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 id="judul-hasil" class="text-2xl font-extrabold">{{ $filter['q'] !== '' ? 'Hasil untuk "'.$filter['q'].'"' : ($adaFilter ? 'Yang cocok buat kamu' : 'Warung dekat UMS') }}</h2>
                        <p data-jumlah class="text-sm text-muted" role="status">{{ $tempatList->total() }} tempat</p>
                    </div>
                    <div>
                        <label for="urut" class="sr-only">Urutkan</label>
                        <select id="urut" name="urut" form="form-cari" class="input">
                            @foreach ($urutanList as $val => $lbl)
                                <option value="{{ $val }}" @selected($filter['urut'] === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @if ($adaFilter)
                    <ul class="mt-3 flex flex-wrap gap-2" aria-label="Filter yang sedang dipakai">
                        @foreach (array_filter([
                            $filter['q'] !== '' ? ['Cari: '.$filter['q'], $tanpa('q')] : null,
                            $filter['min'] !== null ? ['Dari '.rupiah($filter['min']), $tanpa('min')] : null,
                            $filter['max'] !== null ? ['Sampai '.rupiah($filter['max']), $tanpa('max')] : null,
                            ...array_map(fn ($k) => [$namaKategori[$k] ?? $k, $tanpa('kategori', $k)], $filter['kategori']),
                        ]) as [$teks, $url])
                            <li><a href="{{ $url }}" class="chip chip-kecil chip-active"><span class="sr-only">Hapus filter </span>{{ $teks }} <i class="fa-solid fa-xmark" aria-hidden="true"></i></a></li>
                        @endforeach
                    </ul>
                @endif

                @if ($tempatList->isEmpty())
                    <div class="mt-5 rounded-3xl bg-cream-deep p-6">
                        @if ($adaFilter)
                            <h3 class="text-xl font-bold">Tidak ada hasil</h3>
                            <p class="mt-1 text-sm">Coba kata lain, naikkan harga, atau kurangi kategori.</p>
                            <a href="{{ route('home') }}" class="btn btn-outline mt-4">Reset pencarian dan filter</a>
                        @else
                            <h3 class="text-xl font-bold">Belum ada tempat yang terbit</h3>
                            <p class="mt-1 text-sm">Data sedang disiapkan. Pemilik warung bisa mendaftarkan tempatnya sekarang.</p>
                            <a href="{{ route('auth.pemilik.register') }}" class="btn btn-outline mt-4">Daftarkan warung</a>
                        @endif
                    </div>
                @else
                    <ul class="mt-4 space-y-3">
                        @foreach ($tempatList as $tempat)
                            <x-kartu-tempat :tempat="$tempat" :query="$filterQuery" />
                        @endforeach
                    </ul>
                    @if ($belumDipetakan > 0)
                        <p class="mt-4 text-sm text-muted">{{ $belumDipetakan }} tempat belum punya titik peta, jadi hanya tampil di daftar ini.</p>
                    @endif
                    <div class="mt-6">{{ $tempatList->fragment('hasil')->links() }}</div>
                @endif
            </section>

            @guest
                <p class="border-t border-line pt-5 text-sm">Punya warung dekat kampus? <a class="tautan" href="{{ route('auth.pemilik.register') }}">Daftarkan warung Anda</a></p>
            @endguest
        </div>
    </main>

    <button type="button" class="pindah btn btn-primary butuh-js" hidden><i class="fa-solid fa-map" aria-hidden="true"></i>Lihat peta</button>
</body>
</html>
