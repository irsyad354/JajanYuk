@extends('layouts.panel')

@section('title', 'Ringkasan admin')
@section('heading', 'Ringkasan')
@section('subheading', now('Asia/Jakarta')->translatedFormat('l, j F Y'))
@section('actions')
    <a href="{{ route('kelola.tempat.create') }}" class="btn btn-outline"><i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah tempat</a>
@endsection

@php
    $warna = ['terbit' => 'bg-success', 'menunggu' => 'bg-accent', 'draft' => 'bg-line-strong', 'ditolak' => 'bg-danger', 'disembunyikan' => 'bg-netral'];
    $menuTerbanyak = max(1, (int) $kategori->max('menu_count'));
@endphp

@section('content')
    {{-- Yang paling penting lebih dulu: pemilik yang sedang menunggu jawaban --}}
    <section class="card overflow-hidden" aria-labelledby="judul-antrean">
        <div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-line p-5">
            <h2 id="judul-antrean" class="text-2xl font-bold">
                {{ $antrean->isEmpty() ? 'Tidak ada pengajuan yang menunggu' : $antrean->count().' pengajuan menunggu diperiksa' }}
            </h2>
            <a href="{{ route('admin.pengajuan.index', $antrean->isEmpty() ? ['tab' => 'riwayat'] : []) }}" class="tautan text-sm">{{ $antrean->isEmpty() ? 'Lihat riwayat' : 'Buka halaman pengajuan' }}</a>
        </div>
        @if ($antrean->isEmpty())
            <p class="p-5 text-sm text-muted">Semua sudah diperiksa. Pengajuan baru dari pemilik toko muncul di sini.</p>
        @else
            <ul class="gulir-y max-h-96 divide-y divide-line" tabindex="0" aria-label="Pengajuan menunggu, bisa digulir">
                @foreach ($antrean as $p)
                    @php $kurang = $p->tempatMakan->kekurangan(); @endphp
                    <li class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center">
                        <div class="min-w-0 flex-1">
                            <p class="text-lg font-bold">{{ $p->tempatMakan->nama }}</p>
                            <p class="text-sm text-muted">Dari {{ $p->pengaju?->name ?? 'akun yang sudah dihapus' }}, dikirim {{ $p->created_at->diffForHumans() }}. {{ $p->tempatMakan->menu->count() }} menu.</p>
                            @if ($kurang)<p class="mt-1 text-sm font-semibold text-warn">Belum lengkap: {{ implode(', ', $kurang) }}</p>@endif
                        </div>
                        <a href="{{ route('admin.pengajuan.show', $p) }}" class="btn {{ $loop->first ? 'btn-primary' : 'btn-outline' }}">Periksa<span class="sr-only"> {{ $p->tempatMakan->nama }}</span></a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)]">
        <div class="space-y-8">
            <section aria-labelledby="judul-status">
                <h2 id="judul-status" class="text-xl font-bold">{{ $totalTempat }} tempat makan</h2>
                @if ($totalTempat)
                    <div class="mt-3 flex h-4 gap-0.5 overflow-hidden rounded-md" aria-hidden="true">
                        @foreach ($warna as $kode => $kelas)
                            @if ($perStatus[$kode] ?? 0)<span class="{{ $kelas }}" style="flex: {{ $perStatus[$kode] }}"></span>@endif
                        @endforeach
                    </div>
                @endif
                <ul class="mt-2 grid sm:grid-cols-2 sm:gap-x-6">
                    @foreach ($warna as $kode => $kelas)
                        <li><a href="{{ route('admin.tempat.index', ['status' => $kode]) }}" class="nav-link px-2"><span class="size-3.5 rounded-sm {{ $kelas }}" aria-hidden="true"></span><span class="flex-1">{{ \App\Models\TempatMakan::STATUS_LABEL[$kode] }}</span><span class="font-extrabold tabular-nums">{{ $perStatus[$kode] ?? 0 }}</span></a></li>
                    @endforeach
                    <li><a href="{{ route('admin.tempat.index', ['status' => 'tanpa-pemilik']) }}" class="nav-link px-2"><span class="size-3.5 rounded-sm border-2 border-line-strong" aria-hidden="true"></span><span class="flex-1">Tanpa pemilik</span><span class="font-extrabold tabular-nums">{{ $tanpaPemilik }}</span></a></li>
                </ul>
            </section>

            <section aria-labelledby="judul-lengkapi">
                <h2 id="judul-lengkapi" class="text-xl font-bold">Data yang perlu dilengkapi</h2>
                @if ($perluDilengkapi->isEmpty())
                    <p class="mt-2 text-sm text-muted">Semua tempat draf dan terbit sudah lengkap.</p>
                @else
                    <ul class="card gulir-y mt-3 max-h-96 divide-y divide-line" tabindex="0" aria-label="Tempat yang perlu dilengkapi, bisa digulir">
                        @foreach ($perluDilengkapi as ['tempat' => $t, 'catatan' => $catatan])
                            <li class="flex flex-wrap items-center gap-x-4 gap-y-2 p-4">
                                <div class="min-w-0 flex-1 basis-60">
                                    <p class="flex flex-wrap items-center gap-2 font-bold">{{ $t->nama }} <x-badge-status :status="$t->status" /></p>
                                    <p class="text-sm text-muted">{{ implode(', ', $catatan) }}</p>
                                </div>
                                <a href="{{ route('kelola.tempat.edit', $t) }}" class="btn btn-outline btn-sm">Lengkapi<span class="sr-only"> {{ $t->nama }}</span></a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section aria-labelledby="judul-aktivitas">
                <h2 id="judul-aktivitas" class="text-xl font-bold">Terbaru</h2>
                @if ($aktivitas->isEmpty())
                    <p class="mt-2 text-sm text-muted">Belum ada kejadian yang tercatat.</p>
                @else
                    <ol class="card gulir-y mt-3 max-h-96 divide-y divide-line" tabindex="0" aria-label="Kejadian terbaru, bisa digulir">
                        @foreach ($aktivitas as $a)
                            <li><a href="{{ $a['url'] }}" class="block px-4 py-3 text-sm transition-colors hover:bg-cream-deep focus-visible:-outline-offset-3">{{ $a['teks'] }}<span class="block text-xs text-muted">{{ $a['waktu']->diffForHumans() }}</span></a></li>
                        @endforeach
                    </ol>
                @endif
            </section>
        </div>

        <div class="space-y-8">
            <section aria-labelledby="judul-isi">
                <h2 id="judul-isi" class="text-xl font-bold">Isi situs</h2>
                <ul class="mt-2">
                    @foreach ($jumlah as [$teks, $nilai, $url])
                        <li><a href="{{ $url }}" class="nav-link px-2"><span class="flex-1">{{ $teks }}</span><span class="text-xl font-extrabold tabular-nums">{{ $nilai }}</span></a></li>
                    @endforeach
                </ul>
            </section>

            <section aria-labelledby="judul-kategori">
                <div class="flex items-baseline justify-between gap-2">
                    <h2 id="judul-kategori" class="text-xl font-bold">Menu per kategori</h2>
                    <a href="{{ route('admin.kategori.index') }}" class="tautan text-sm">Kelola</a>
                </div>
                <ul class="gulir-y mt-2 max-h-80">
                    @forelse ($kategori as $k)
                        <li>
                            <a href="{{ route('admin.menu.index', ['kategori' => $k->slug]) }}" class="block rounded-xl px-2 py-2 transition-colors hover:bg-cream-deep focus-visible:-outline-offset-3">
                                <span class="flex justify-between gap-3 text-sm font-semibold"><span>{{ $k->nama }}</span><span class="tabular-nums">{{ $k->menu_count }}</span></span>
                                <span class="mt-1.5 block h-2.5 rounded-sm bg-line" aria-hidden="true"><span class="block h-full rounded-sm bg-primary" style="width: {{ round($k->menu_count / $menuTerbanyak * 100) }}%"></span></span>
                            </a>
                        </li>
                    @empty
                        <li class="text-sm text-muted">Belum ada kategori.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
@endsection
