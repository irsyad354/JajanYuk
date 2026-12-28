<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    {{-- Animasi pembuka cukup sekali per kunjungan. --}}
    <script>
        try {
            if (!sessionStorage.getItem('sudah-disambut') && !matchMedia('(prefers-reduced-motion: reduce)').matches) document.documentElement.classList.add('pembuka');
            sessionStorage.setItem('sudah-disambut', '1');
        } catch {}
    </script>
</head>
@php
    $n = $kategori->count();
    $judul = 'Mau makan apa hari ini?';
    $urutan = 0;
@endphp
<body class="font-sans antialiased" data-gelembung>
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[70] btn btn-primary">Lewati ke isi</a>
    @include('partials.menu-situs')

    <main id="konten">
        <section class="panggung bidang warna-0" @if($n) data-panggung @endif aria-label="Pilih makanan">
            <header class="panggung-atas">
                <button type="button" class="btn btn-outline butuh-js px-3.5" data-menu-buka aria-controls="menu-situs" aria-expanded="false">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i><span class="max-sm:sr-only">Menu</span>
                </button>
                <p class="font-judul text-[1.75rem] leading-none font-extrabold">JajanYuk</p>
                <a href="{{ route('home') }}" class="btn btn-outline ml-auto px-3.5 whitespace-nowrap"><i class="fa-solid fa-map" aria-hidden="true"></i> Buka peta</a>
            </header>

            <form method="GET" action="{{ route('home') }}" role="search" class="cari-besar">
                <label for="q" class="sr-only">Cari menu atau nama tempat</label>
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input id="q" name="q" type="search" maxlength="100" autocomplete="off" placeholder="Makan enak dekat UMS" data-ketik>
                <button class="btn btn-primary">Cari</button>
            </form>

            @if ($n)
                <div class="busur">
                    @foreach ($kategori as $i => $k)
                        @php $o = $i > $n / 2 ? $i - $n : $i; @endphp
                        <button type="button" class="busur-isi" style="--o: {{ $o }}" data-kategori="{{ $i }}" data-warna="{{ $i % 5 }}" @if($o === 0) data-sembunyi="tengah" @elseif(abs($o) > 3) data-sembunyi @endif>
                            <img src="{{ $k['gambar'] }}" alt="" width="132" height="132"><span class="sr-only">Pilih {{ $k['nama'] }}</span>
                        </button>
                    @endforeach

                    <div class="utama">
                        @foreach ($kategori as $i => $k)
                            <img src="{{ $k['gambar'] }}" alt="" width="320" height="320" @if($i === 0) data-tampil fetchpriority="high" @endif>
                        @endforeach
                    </div>

                    <div class="utama-info" data-info>
                        @foreach ($kategori as $i => $k)
                            <a href="{{ route('home', ['kategori' => [$k['slug']]]) }}" @if($i) hidden @endif>
                                <strong class="font-judul">{{ $k['nama'] }}</strong>
                                <span>{{ $k['jumlah'] }} warung, mulai {{ rupiah($k['mulai']) }}</span>
                                <span class="utama-lihat">Lihat warungnya</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="kendali butuh-js">
                    <button type="button" data-putar="-1"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i><span class="sr-only">Makanan sebelumnya</span></button>
                    <button type="button" data-jeda><i class="fa-solid fa-pause" aria-hidden="true"></i><span class="sr-only">Hentikan putaran</span></button>
                    <button type="button" data-putar="1"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i><span class="sr-only">Makanan berikutnya</span></button>
                </div>
            @endif

            <h1 class="judul-sambutan" aria-label="{{ $judul }}">
                @foreach (explode(' ', $judul) as $kata)
                    <span aria-hidden="true">@foreach (mb_str_split($kata) as $huruf)<span style="--n: {{ $urutan++ }}">{{ $huruf }}</span>@endforeach</span>
                @endforeach
            </h1>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6" aria-labelledby="judul-buka">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 id="judul-buka" class="text-4xl font-extrabold">{{ $jumlahBuka ? 'Buka sekarang' : 'Semua sedang tutup' }}</h2>
                    <p class="mt-1 text-sm text-muted">{{ $jumlahBuka ? $jumlahBuka.' dari '.$total.' warung sedang buka, diurutkan dari yang paling dekat kampus.' : 'Jam buka tiap warung ada di halamannya.' }}</p>
                </div>
                <a href="{{ route('home') }}" class="btn btn-primary">Lihat semua warung</a>
            </div>
            @if ($jumlahBuka)
                <ul class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($buka as $t)
                        <x-kartu-tempat :tempat="$t" :peta="false" />
                    @endforeach
                </ul>
            @endif
            @guest
                <p class="mt-10 border-t border-line pt-5 text-sm">Punya warung dekat kampus? <a class="tautan" href="{{ route('auth.pemilik.register') }}">Daftarkan warung Anda</a></p>
            @endguest
        </section>
    </main>
</body>
</html>
