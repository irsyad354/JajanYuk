{{-- Tampilan detail tempat. Dipakai halaman publik dan pratinjau pengajuan admin (FR-11.2). --}}
@php
    $hariIni = \App\Support\JamOperasional::indeksHari(now('Asia/Jakarta'));
    $fotoTempat = $tempat->fotoTempat->where('jenis', 'tempat')->values();
    $fotoMakanan = $tempat->fotoTempat->where('jenis', 'makanan')->values();
    $galeri = $fotoTempat->concat($fotoMakanan)->values();
    $customer = auth()->user()?->isCustomer();
    $adaCocok = ! empty($menuCocok);
@endphp

{{-- Kepala memakai warna yang sama dengan kartu dan pin tempat ini --}}
<div class="bidang warna-{{ $tempat->warna }} overflow-hidden">
    <div class="relative mx-auto min-h-56 max-w-7xl px-4 py-7 pr-32 sm:min-h-72 sm:px-6 sm:py-10 sm:pr-80">
        <img src="{{ $tempat->piring }}" alt="" width="340" height="340" class="absolute top-1/2 -right-14 size-44 rounded-full -translate-y-1/2 sm:right-2 sm:size-80">
        <h1 class="text-4xl font-extrabold text-balance sm:text-6xl">{{ $tempat->nama }}</h1>
        <p class="font-judul mt-2 text-2xl leading-tight font-bold sm:text-3xl"><x-harga :min="$hargaMin" :max="$hargaMax" /></p>
        <p class="mt-3 font-semibold">{{ $tempat->status_buka ?? 'Jam buka belum diisi' }}</p>
        <p class="mt-1 max-w-xl text-sm">{{ $tempat->alamat ?: 'Alamat belum diisi, lihat lokasinya lewat Google Maps.' }}</p>
    </div>
</div>

<div class="mx-auto max-w-7xl px-4 pb-6 sm:px-6">
    {{-- Galeri: geser dengan jari, bilah gulir, atau tombol --}}
    @if ($galeri->isNotEmpty())
        <div class="mt-6" @if($galeri->count() > 1) data-galeri @endif>
            <div class="galeri" tabindex="0" role="group" aria-label="Foto {{ $tempat->nama }}, bisa digeser">
                @foreach ($galeri as $foto)
                    <div class="relative"><img src="{{ $foto->url }}" alt="Foto {{ $foto->jenis }} {{ $loop->iteration }} di {{ $tempat->nama }}" width="800" height="600" class="img-cover" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                        @if ($foto->kredit)<p class="absolute right-2 bottom-2 rounded-lg bg-ink px-2.5 py-1 text-xs text-white">Foto: {{ $foto->kredit }}</p>@endif
                    </div>
                @endforeach
            </div>
            @if ($galeri->count() > 1)
                <div data-galeri-tombol class="butuh-js mt-3 flex items-center gap-2">
                    <button type="button" class="btn btn-outline btn-sm" data-galeri-geser><i class="fa-solid fa-chevron-left" aria-hidden="true"></i><span class="sr-only">Foto sebelumnya</span></button>
                    <button type="button" class="btn btn-outline btn-sm" data-galeri-geser><i class="fa-solid fa-chevron-right" aria-hidden="true"></i><span class="sr-only">Foto berikutnya</span></button>
                    <p data-galeri-posisi class="text-sm text-muted" role="status"></p>
                </div>
            @endif
        </div>
    @endif

    <div class="mt-6 grid gap-8 lg:grid-cols-[minmax(0,1fr)_22rem]">
        <div class="min-w-0">
            <p class="lg:hidden"><a href="#lokasi" class="tautan inline-flex min-h-11 items-center text-sm">Lihat lokasi dan jam buka</a></p>
            @if ($tempat->deskripsi)
                <p class="mt-3 max-w-2xl whitespace-pre-line">{{ $tempat->deskripsi }}</p>
            @endif

            {{-- Menu --}}
            <section id="menu" class="mt-4">
                <div class="flex flex-wrap items-end justify-between gap-2">
                    <h2 class="text-2xl font-bold">Menu dan harga</h2>
                    @if ($tempat->menu_diperbarui_pada)
                        <p class="text-xs text-muted">Menu diperbarui {{ $tempat->menu_diperbarui_pada->translatedFormat('j F Y') }}</p>
                    @endif
                </div>

                @if ($adaCocok)
                    <p class="mt-3 rounded-xl bg-cream-deep px-4 py-3 text-sm">
                        {{ count($menuCocok) }} menu cocok dengan filter pencarianmu ditandai di bawah.
                    </p>
                @endif

                @if (! $preview && ! $customer && $jumlahMenu)
                    <p class="mt-3 text-sm text-muted">
                        <a href="{{ route('auth.customer.login', ['kembali' => '/tempat/'.$tempat->slug]) }}" class="tautan">Masuk sebagai customer</a> untuk memberi rating menu.
                    </p>
                @endif

                @if ($menuPerKategori->count() > 1)
                    {{-- Menempel di atas saat menu digulir, supaya pindah kategori tidak perlu naik lagi --}}
                    <nav class="sticky top-0 z-10 -mx-4 mt-4 bg-cream px-4 pt-2 sm:mx-0 sm:px-0" aria-label="Loncat ke kategori menu">
                        <div class="gulir-x" data-loncat>
                            @foreach ($menuPerKategori as $namaKategori => $daftar)
                                <a href="#kat-{{ \Illuminate\Support\Str::slug($namaKategori) }}" class="chip chip-kecil">{{ $namaKategori }}</a>
                            @endforeach
                        </div>
                    </nav>
                @endif

                @forelse ($menuPerKategori as $namaKategori => $daftar)
                    <div id="kat-{{ \Illuminate\Support\Str::slug($namaKategori) }}" class="scroll-mt-20 pt-5">
                        <h3 class="mb-3 text-xl font-bold">{{ $namaKategori }}</h3>
                        <ul class="divide-y divide-line/70 overflow-hidden rounded-2xl border border-line bg-white">
                            @foreach ($daftar as $menu)
                                @php $cocok = isset($menuCocok[$menu->id]); @endphp
                                <li @class(['flex gap-4 p-4', 'bg-cream-deep' => $cocok])>
                                    <div class="size-16 shrink-0 overflow-hidden rounded-full sm:size-20">
                                        <img src="{{ $menu->foto_url ?? $menu->kategori?->gambar }}" alt="" width="80" height="80" class="img-cover" loading="lazy">
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <p class="font-semibold">
                                                    @if ($preview){{ $menu->nama_menu }}@else<a href="{{ route('menu.show', [$tempat->slug, $menu]) }}" class="underline decoration-line-strong underline-offset-4 hover:text-primary hover:decoration-2">{{ $menu->nama_menu }}</a>@endif
                                                    @if ($cocok)
                                                        <span class="lencana ml-1 bg-accent text-ink">Sesuai filter</span>
                                                    @endif
                                                    @unless ($menu->is_tersedia)
                                                        <span class="lencana ml-1 bg-netral-soft text-netral">Habis</span>
                                                    @endunless
                                                </p>
                                                @if ($menu->deskripsi)
                                                    <p class="mt-0.5 line-clamp-2 text-sm text-muted">{{ $menu->deskripsi }}</p>
                                                @endif
                                            </div>
                                            <p class="shrink-0 text-lg font-extrabold text-primary tabular-nums">{{ rupiah($menu->harga) }}</p>
                                        </div>
                                        <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-2">
                                            <x-bintang :nilai="$menu->ratings_avg_rating" :jumlah="(int) $menu->ratings_count" />
                                            @if (! $preview && $customer)
                                                <x-beri-rating :menu="$menu" :nilai="$ratingSaya[$menu->id] ?? null" />
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <p class="mt-4 text-sm text-muted">Belum ada menu.</p>
                @endforelse
            </section>
        </div>

        {{-- Sidebar info --}}
        <aside id="lokasi" class="space-y-4" aria-label="Lokasi dan jam buka">
            <div class="card p-5">
                @if ($dataPeta)
                    <div data-peta="{{ json_encode($dataPeta) }}" class="relative isolate h-64 overflow-hidden rounded-xl border border-line" role="application" aria-label="Peta lokasi {{ $tempat->nama }}"></div>
                    <p class="mt-2 text-sm text-muted">{{ jarak_label($tempat->jarakKampusKm()) }} dari kampus UMS</p>
                    <a href="{{ $tempat->rute_url }}" target="_blank" rel="noopener" data-rute class="btn btn-primary mt-3 w-full">
                        <i class="fa-solid fa-route" aria-hidden="true"></i> <span>Rute dari lokasi saya</span>
                    </a>
                    <a href="{{ $tempat->maps_url }}" target="_blank" rel="noopener" class="btn btn-outline mt-2 w-full">
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i> Buka di Google Maps<span class="sr-only"> (membuka tab baru)</span>
                    </a>
                    @unless ($preview)
                        <a href="{{ route('home', ['tempat' => $tempat->slug]) }}" class="btn btn-outline mt-2 w-full">
                            Buka di Peta JajanYuk
                        </a>
                    @endunless
                @else
                    <a href="{{ $tempat->maps_url }}" target="_blank" rel="noopener" class="btn btn-primary w-full">
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i> Buka di Google Maps
                    </a>
                @endif
                @if ($tempat->whatsapp_url)
                    <a href="{{ $tempat->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-outline mt-2 w-full">
                        <i class="fa-brands fa-whatsapp text-success" aria-hidden="true"></i> Hubungi via WhatsApp
                    </a>
                @endif
            </div>

            <div class="card p-5">
                <h2 class="text-xl font-bold">Jam buka</h2>
                <dl class="mt-3 space-y-1 text-sm">
                    @foreach ($tempat->jamBuka as $jam)
                        <div @class(['flex justify-between rounded-lg px-2.5 py-1.5', 'bg-cream-deep font-bold' => $jam->hari === $hariIni])>
                            <dt>{{ $jam->nama_hari }}{{ $jam->hari === $hariIni ? ' (hari ini)' : '' }}</dt>
                            <dd @class(['text-muted' => $jam->tutup_seharian && $jam->hari !== $hariIni])>{{ $jam->label }}</dd>
                        </div>
                    @endforeach
                </dl>
                <p class="hint mt-3">Waktu dalam WIB.</p>
            </div>
        </aside>
    </div>
</div>
