@extends('layouts.app')

@section('title', 'Kelola ' . $tempatMakan->nama . ' – JajanYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb & Top Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-2 text-xs text-gray-500">
            <a href="{{ route('pemilik.dashboard') }}" class="hover:text-primary transition">
                <i class="fa-solid fa-store mr-1"></i> Dashboard Pemilik
            </a>
            <span>/</span>
            <a href="{{ route('pemilik.tempat-makan.index') }}" class="hover:text-primary transition">Tempat Makan</a>
            <span>/</span>
            <span class="text-secondary font-semibold">{{ $tempatMakan->nama }}</span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($tempatMakan->isTerbit())
                <a href="{{ route('tempat-makan.detail', $tempatMakan->slug) }}"
                   target="_blank"
                   class="px-4 py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                    <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Lihat Halaman Publik
                </a>
            @endif
            <a href="{{ route('pemilik.tempat-makan.galeri.index', $tempatMakan) }}"
               class="px-4 py-2 rounded-full bg-accent hover:bg-amber-200 text-secondary text-xs font-bold transition">
                <i class="fa-regular fa-images mr-1"></i> Galeri Foto ({{ $tempatMakan->fotoTempat->count() }})
            </a>
            <a href="{{ route('pemilik.tempat-makan.edit', $tempatMakan) }}"
               class="px-4 py-2 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold transition shadow-sm">
                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit Informasi
            </a>
        </div>
    </div>

    <!-- Manajemen Status Draft Card -->
    <div class="mb-8 p-5 rounded-3xl border flex flex-col md:flex-row md:items-center justify-between gap-4
        @if($tempatMakan->isTerbit()) bg-emerald-50 border-emerald-200 text-emerald-950
        @elseif($tempatMakan->isMenungguVerifikasi()) bg-amber-50 border-amber-200 text-amber-950
        @elseif($tempatMakan->isDitolak()) bg-red-50 border-red-200 text-red-950
        @else bg-white border-accent text-gray-800 shadow-sm @endif">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold uppercase tracking-wider">Status Publikasi:</span>
                @if($tempatMakan->isTerbit())
                    <span class="px-3 py-0.5 rounded-full text-xs font-bold bg-emerald-600 text-white">
                        Terbit (Publik)
                    </span>
                @elseif($tempatMakan->isMenungguVerifikasi())
                    <span class="px-3 py-0.5 rounded-full text-xs font-bold bg-amber-500 text-white">
                        Menunggu Verifikasi Admin
                    </span>
                @elseif($tempatMakan->isDitolak())
                    <span class="px-3 py-0.5 rounded-full text-xs font-bold bg-red-600 text-white">
                        Ditolak
                    </span>
                @else
                    <span class="px-3 py-0.5 rounded-full text-xs font-bold bg-gray-800 text-white">
                        Draft
                    </span>
                @endif
            </div>

            <p class="text-xs opacity-90">
                @if($tempatMakan->isDraft())
                    Tempat makan masih dalam mode <strong>Draft</strong> dan belum tampil ke pelanggan. Lengkapi foto &amp; alamat, lalu ubah ke <strong>Menunggu Verifikasi</strong> jika siap ditinjau.
                @elseif($tempatMakan->isMenungguVerifikasi())
                    Tempat makan telah keluar dari Draft dan siap ditinjau admin pada alur verifikasi pengajuan.
                @elseif($tempatMakan->isTerbit())
                    Tempat makan ini aktif dan dapat dilihat oleh mahasiswa/pengunjung di beranda JajanYuk.
                @else
                    Pengajuan sebelumnya ditolak. Silakan perbaiki data atau kembalikan ke Draft sebelum diajukan ulang.
                @endif
            </p>

            @if($tempatMakan->isDitolak() && $tempatMakan->alasan_penolakan)
                <p class="text-xs font-semibold text-red-800 pt-1">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> Alasan Penolakan: {{ $tempatMakan->alasan_penolakan }}
                </p>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <form action="{{ route('pemilik.tempat-makan.status', $tempatMakan) }}" method="POST">
                @csrf
                @method('PATCH')
                @if($tempatMakan->isDraft())
                    <input type="hidden" name="status_publikasi" value="{{ \App\Models\TempatMakan::STATUS_MENUNGGU_VERIFIKASI }}">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm">
                        <i class="fa-solid fa-paper-plane mr-1"></i> Keluarkan dari Draft (Siap Verifikasi)
                    </button>
                @else
                    <input type="hidden" name="status_publikasi" value="{{ \App\Models\TempatMakan::STATUS_DRAFT }}">
                    <button type="submit"
                            @if($tempatMakan->isTerbit()) onclick="return confirm('Memindahkan ke Draft akan menyembunyikan tempat makan ini dari halaman publik. Lanjutkan?')" @endif
                            class="px-5 py-2.5 rounded-2xl bg-gray-800 hover:bg-black text-white text-xs font-bold transition shadow-sm">
                        <i class="fa-solid fa-box-archive mr-1"></i> Simpan ke Draft
                    </button>
                @endif
            </form>
        </div>
    </div>

    <!-- Detail Utama & Galeri Pratinjau -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm mb-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- Galeri Foto -->
            <div class="lg:col-span-5 space-y-4">
                <div class="relative rounded-2xl overflow-hidden aspect-[4/3] bg-gray-100 border border-accent shadow-sm">
                    @php
                        $fotoUtama = $tempatMakan->fotoTempat->where('is_utama', true)->first()?->url
                            ?? $tempatMakan->fotoTempat->first()?->url
                            ?? \App\Models\TempatMakan::DEFAULT_FOTO_URL;
                    @endphp
                    <img id="owner-main-gallery" src="{{ $fotoUtama }}" alt="{{ $tempatMakan->nama }}" class="w-full h-full object-cover">
                    <div class="absolute bottom-3 right-3">
                        <a href="{{ route('pemilik.tempat-makan.galeri.index', $tempatMakan) }}"
                           class="px-3 py-1.5 rounded-xl bg-white/95 hover:bg-white text-secondary text-xs font-bold shadow-sm transition">
                            <i class="fa-solid fa-camera mr-1 text-primary"></i> Atur Galeri
                        </a>
                    </div>
                </div>

                @if($tempatMakan->fotoTempat->isNotEmpty())
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($tempatMakan->fotoTempat as $foto)
                            <button type="button"
                                    onclick="document.getElementById('owner-main-gallery').src = this.dataset.src;"
                                    data-src="{{ $foto->url }}"
                                    class="relative rounded-xl overflow-hidden aspect-square bg-gray-100 border {{ $foto->is_utama ? 'border-primary ring-2 ring-primary/30' : 'border-accent' }} hover:border-primary transition"
                                    title="{{ $foto->caption ?: 'Klik untuk pratinjau' }}">
                                <img src="{{ $foto->url }}" alt="{{ $foto->caption ?: $tempatMakan->nama }}" class="w-full h-full object-cover">
                                @if($foto->is_utama)
                                    <span class="absolute bottom-1 left-1 px-1.5 py-0.5 rounded bg-emerald-600/90 text-[9px] font-bold text-white">
                                        Utama
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @else
                    <div class="p-4 rounded-2xl bg-bglight border border-dashed border-accent text-center text-xs text-gray-500">
                        Belum ada foto di galeri.
                        <a href="{{ route('pemilik.tempat-makan.galeri.index', $tempatMakan) }}" class="font-bold text-primary hover:underline ml-1">
                            Unggah foto sekarang
                        </a>
                    </div>
                @endif
            </div>

            <!-- Informasi Lokasi & Deskripsi -->
            <div class="lg:col-span-7 flex flex-col justify-between space-y-6">
                <div>
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h1 class="text-3xl font-black text-secondary leading-tight">{{ $tempatMakan->nama }}</h1>
                            <p class="text-[11px] text-gray-400 mt-1">Slug URL: <code>/tempat-makan/{{ $tempatMakan->slug }}</code></p>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 mt-4 leading-relaxed">
                        {{ $tempatMakan->deskripsi ?: 'Belum ada deskripsi tempat makan. Tambahkan deskripsi agar calon pengunjung mengenal warung Anda.' }}
                    </p>

                    <!-- Alamat & Google Maps -->
                    <div class="mt-6 p-5 rounded-2xl bg-bglight border border-accent space-y-3">
                        <div class="flex items-start gap-3 text-xs text-gray-700">
                            <i class="fa-solid fa-location-dot text-primary text-base shrink-0 mt-0.5"></i>
                            <div>
                                <strong class="block text-secondary mb-0.5">Alamat Lengkap:</strong>
                                <span>{{ $tempatMakan->alamat }}</span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-accent/70 flex flex-wrap items-center justify-between gap-3">
                            @if($tempatMakan->google_maps_url)
                                <div class="text-[11px] text-gray-500 truncate max-w-md">
                                    <i class="fa-solid fa-link text-primary mr-1"></i> {{ $tempatMakan->google_maps_url }}
                                </div>
                                <a href="{{ $tempatMakan->google_maps_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold transition shadow-sm">
                                    <i class="fa-solid fa-map-location-dot"></i> Buka di Google Maps
                                </a>
                            @else
                                <span class="text-xs text-amber-800">
                                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> Tautan Google Maps belum ditambahkan.
                                </span>
                                <a href="{{ route('pemilik.tempat-makan.edit', $tempatMakan) }}"
                                   class="text-xs font-bold text-primary hover:underline">
                                    Tambahkan Tautan Maps &rarr;
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Kelengkapan Modul Lain -->
                <div class="grid grid-cols-3 gap-3 pt-4 border-t border-accent">
                    <div class="p-3 rounded-2xl bg-bglight border border-accent/60 text-center">
                        <div class="text-xl font-black text-secondary">{{ $tempatMakan->fotoTempat->count() }}</div>
                        <div class="text-[11px] text-gray-500">Foto Galeri</div>
                    </div>
                    <div class="p-3 rounded-2xl bg-bglight border border-accent/60 text-center">
                        <div class="text-xl font-black text-primary">{{ $tempatMakan->menu->count() }}</div>
                        <div class="text-[11px] text-gray-500">Menu Terdaftar</div>
                    </div>
                    <div class="p-3 rounded-2xl bg-bglight border border-accent/60 text-center">
                        <div class="text-xl font-black text-secondary">{{ $tempatMakan->jamBuka->count() }}</div>
                        <div class="text-[11px] text-gray-500">Jadwal Jam Buka</div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Hapus Tempat Makan -->
    <div class="bg-white rounded-3xl border border-red-200 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-red-900">Hapus Tempat Makan</h2>
            <p class="text-xs text-gray-600 mt-0.5">Data tempat makan beserta seluruh foto galeri akan dihapus permanen.</p>
        </div>
        <form action="{{ route('pemilik.tempat-makan.destroy', $tempatMakan) }}" method="POST"
              onsubmit="return confirm('Yakin ingin menghapus tempat makan {{ addslashes($tempatMakan->nama) }} beserta seluruh fotonya?');">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="px-5 py-2.5 rounded-2xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition">
                <i class="fa-solid fa-trash-can mr-1"></i> Hapus Tempat Makan
            </button>
        </form>
    </div>

</div>
@endsection
