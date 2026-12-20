@extends('layouts.app')

@section('title', 'Panel Pemilik Toko – JajanYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Welcome Header -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-orange-100 text-secondary flex items-center justify-center text-2xl font-bold shrink-0">
                <i class="fa-solid fa-store"></i>
            </div>
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold uppercase tracking-wider mb-1">
                    Mitra Pemilik Toko
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-secondary">{{ $user->name }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">Kontak Toko: {{ $user->email }} &bull; WA: {{ $user->no_telp }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('pemilik.tempat-makan.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-accent hover:bg-amber-200 text-secondary text-xs font-bold transition">
                <i class="fa-solid fa-list-check"></i> Kelola Tempat Makan
            </a>
            <a href="{{ route('pemilik.tempat-makan.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-plus"></i> Tambah Tempat Makan
            </a>
            <a href="{{ route('pemilik.menu.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-secondary hover:bg-gray-800 text-white text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-utensils"></i> Kelola Menu
            </a>
        </div>
    </div>

    <!-- Ringkasan Status Tempat Makan (Filter Cepat) -->
    @php
        $statusTabs = [
            ['key' => null, 'label' => 'Semua Tempat', 'count' => $statusCounts['semua'] ?? 0, 'icon' => 'fa-layer-group', 'color' => 'text-secondary'],
            ['key' => \App\Models\TempatMakan::STATUS_DRAFT, 'label' => 'Draft', 'count' => $statusCounts[\App\Models\TempatMakan::STATUS_DRAFT] ?? 0, 'icon' => 'fa-file-pen', 'color' => 'text-gray-700'],
            ['key' => \App\Models\TempatMakan::STATUS_MENUNGGU_VERIFIKASI, 'label' => 'Menunggu Verifikasi', 'count' => $statusCounts[\App\Models\TempatMakan::STATUS_MENUNGGU_VERIFIKASI] ?? 0, 'icon' => 'fa-hourglass-half', 'color' => 'text-amber-700'],
            ['key' => \App\Models\TempatMakan::STATUS_TERBIT, 'label' => 'Terbit (Publik)', 'count' => $statusCounts[\App\Models\TempatMakan::STATUS_TERBIT] ?? 0, 'icon' => 'fa-circle-check', 'color' => 'text-emerald-700'],
            ['key' => \App\Models\TempatMakan::STATUS_DITOLAK, 'label' => 'Ditolak', 'count' => $statusCounts[\App\Models\TempatMakan::STATUS_DITOLAK] ?? 0, 'icon' => 'fa-circle-xmark', 'color' => 'text-red-700'],
        ];
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
        @foreach($statusTabs as $tab)
            @php
                $isActive = $statusFilter === $tab['key'];
                $tabUrl = $tab['key'] ? route('pemilik.dashboard', ['status' => $tab['key']]) : route('pemilik.dashboard');
            @endphp
            <a href="{{ $tabUrl }}"
               class="p-4 rounded-3xl border transition shadow-sm flex flex-col justify-between
                      {{ $isActive ? 'bg-accent/70 border-primary ring-2 ring-primary/20' : 'bg-white border-accent hover:border-primary/60' }}">
                <div class="flex items-center justify-between text-xs font-semibold {{ $tab['color'] }}">
                    <span>{{ $tab['label'] }}</span>
                    <i class="fa-solid {{ $tab['icon'] }}"></i>
                </div>
                <div class="text-2xl font-black text-secondary mt-2">{{ $tab['count'] }}</div>
            </a>
        @endforeach
    </div>

    <!-- Jam Operasional & Pengajuan -->
    <div class="p-5 rounded-3xl bg-white border border-accent shadow-sm mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="font-bold text-secondary">Jam Operasional dan Pengajuan</div>
            <p class="text-xs text-gray-500 mt-0.5">Atur jam buka, ajukan tempat ke admin, dan lihat alasan jika ditolak.</p>
        </div>
        <a href="{{ route('pemilik.pengajuan.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-sm transition">
            <i class="fa-regular fa-clock"></i> Buka Pengajuan dan Jam Buka
        </a>
    </div>

    <!-- Daftar Tempat Makan Pemilik -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-secondary">Daftar Tempat Makan Milik Anda</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Kelola informasi warung, galeri foto, alamat &amp; Google Maps, serta status draft publikasi.
                </p>
            </div>
            <div class="flex items-center gap-2">
                @if($statusFilter)
                    <a href="{{ route('pemilik.dashboard') }}" class="text-xs font-semibold text-primary hover:underline mr-2">
                        Reset Filter
                    </a>
                @endif
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-accent text-secondary">
                    {{ $tempatMakanList->count() }} Ditampilkan
                </span>
            </div>
        </div>

        @if($tempatMakanList->isEmpty())
            <div class="text-center py-12 text-gray-500">
                <div class="w-14 h-14 rounded-2xl bg-accent/60 text-secondary flex items-center justify-center mx-auto mb-3 text-xl">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                @if($statusFilter)
                    <p class="text-sm font-semibold text-secondary">Tidak ada tempat makan dengan status ini.</p>
                    <a href="{{ route('pemilik.dashboard') }}" class="inline-block mt-3 text-xs font-bold text-primary hover:underline">
                        Tampilkan semua tempat makan
                    </a>
                @else
                    <p class="text-sm font-semibold text-secondary">Anda belum mendaftarkan tempat makan.</p>
                    <p class="text-xs text-gray-400 mt-1">Mulai buat data tempat makan pertama Anda sebagai draft atau siap verifikasi.</p>
                    <a href="{{ route('pemilik.tempat-makan.create') }}"
                       class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-sm transition">
                        <i class="fa-solid fa-plus"></i> Daftarkan Tempat Makan Pertama
                    </a>
                @endif
            </div>
        @else
            <div class="divide-y divide-accent/60">
                @foreach($tempatMakanList as $tempat)
                    <div class="py-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                        <div class="flex flex-col sm:flex-row sm:items-start gap-4 min-w-0">
                            <a href="{{ route('pemilik.tempat-makan.show', $tempat) }}" class="w-full sm:w-32 h-24 rounded-2xl overflow-hidden bg-gray-100 border border-accent shrink-0 block">
                                <img src="{{ $tempat->fotoUtamaUrl() }}" alt="{{ $tempat->nama }}" class="w-full h-full object-cover hover:scale-105 transition">
                            </a>

                            <div class="space-y-1.5 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('pemilik.tempat-makan.show', $tempat) }}" class="text-lg font-bold text-secondary hover:text-primary transition">
                                        {{ $tempat->nama }}
                                    </a>

                                    @if($tempat->isTerbit())
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            Terbit (Publik)
                                        </span>
                                    @elseif($tempat->isMenungguVerifikasi())
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                            Menunggu Verifikasi Admin
                                        </span>
                                    @elseif($tempat->isDitolak())
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-800">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700">
                                            Draft
                                        </span>
                                    @endif
                                </div>

                                <p class="text-xs text-gray-600 max-w-2xl">
                                    <i class="fa-solid fa-location-dot text-primary mr-1"></i>{{ $tempat->alamat }}
                                </p>

                                @if($tempat->isDitolak() && $tempat->alasan_penolakan)
                                    <div class="p-2.5 rounded-xl bg-red-50 border border-red-200 text-[11px] text-red-800 max-w-2xl">
                                        <strong>Alasan Penolakan:</strong> {{ $tempat->alasan_penolakan }}
                                    </div>
                                @endif

                                <div class="flex flex-wrap items-center gap-4 text-xs text-gray-600 pt-1">
                                    <span><i class="fa-regular fa-images text-primary mr-1"></i> {{ $tempat->fotoTempat->count() }} Foto</span>
                                    <span><i class="fa-solid fa-utensils text-primary mr-1"></i> {{ $tempat->menu->count() }} Menu</span>
                                    <span><i class="fa-regular fa-clock text-primary mr-1"></i> {{ $tempat->jamBuka->count() }} Hari Buka</span>
                                    @if($tempat->google_maps_url)
                                        <a href="{{ $tempat->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="text-primary font-semibold hover:underline">
                                            <i class="fa-solid fa-map-location-dot mr-1"></i> Google Maps
                                        </a>
                                    @else
                                        <span class="text-gray-400 italic"><i class="fa-solid fa-map-pin mr-1"></i> Maps belum diisi</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ route('pemilik.tempat-makan.show', $tempat) }}"
                               class="px-3.5 py-2 rounded-xl bg-accent hover:bg-amber-200 text-secondary text-xs font-semibold transition">
                                <i class="fa-solid fa-eye mr-1"></i> Kelola
                            </a>
                            <a href="{{ route('pemilik.menu.index', ['tempat_makan_id' => $tempat->id]) }}"
                               class="px-4 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-semibold transition">
                                <i class="fa-solid fa-utensils mr-1"></i> Kelola Menu
                            </a>
                            <a href="{{ route('tempat-makan.detail', $tempat->slug) }}"
                               class="px-4 py-2 rounded-xl bg-accent hover:bg-amber-200 text-secondary text-xs font-semibold transition">
                                <i class="fa-solid fa-eye mr-1"></i> Pratinjau
                            </a>
                            <a href="{{ route('pemilik.tempat-makan.edit', $tempat) }}"
                               class="px-3.5 py-2 rounded-xl bg-bglight border border-accent hover:border-primary text-secondary text-xs font-semibold transition">
                                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                            </a>
                            <a href="{{ route('pemilik.tempat-makan.galeri.index', $tempat) }}"
                               class="px-3.5 py-2 rounded-xl bg-bglight border border-accent hover:border-primary text-secondary text-xs font-semibold transition">
                                <i class="fa-regular fa-images mr-1"></i> Galeri
                            </a>

                            @if($tempat->isDraft())
                                <form action="{{ route('pemilik.tempat-makan.status', $tempat) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_publikasi" value="{{ \App\Models\TempatMakan::STATUS_MENUNGGU_VERIFIKASI }}">
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-800 text-xs font-semibold transition">
                                        <i class="fa-solid fa-paper-plane mr-1"></i> Siap Verifikasi
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('pemilik.tempat-makan.status', $tempat) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_publikasi" value="{{ \App\Models\TempatMakan::STATUS_DRAFT }}">
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl bg-gray-100 border border-gray-200 hover:bg-gray-200 text-gray-700 text-xs font-semibold transition">
                                        <i class="fa-solid fa-box-archive mr-1"></i> Jadikan Draft
                                    </button>
                                </form>
                            @endif

                            @if($tempat->isTerbit())
                                <a href="{{ route('tempat-makan.detail', $tempat->slug) }}"
                                   target="_blank"
                                   class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition"
                                   title="Lihat halaman publik">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
