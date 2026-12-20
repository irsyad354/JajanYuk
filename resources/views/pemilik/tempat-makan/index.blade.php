@extends('layouts.app')

@section('title', 'Kelola Tempat Makan – JajanYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                <a href="{{ route('pemilik.dashboard') }}" class="hover:text-primary transition">
                    <i class="fa-solid fa-store mr-1"></i> Dashboard Pemilik
                </a>
                <span>/</span>
                <span class="text-secondary font-semibold">Kelola Tempat Makan</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-secondary">Tempat Makan Saya</h1>
            <p class="text-xs text-gray-500 mt-1">Kelola data tempat makan, alamat, Google Maps, galeri foto, dan status draft Anda.</p>
        </div>

        <a href="{{ route('pemilik.tempat-makan.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-md shadow-primary/20 transition shrink-0">
            <i class="fa-solid fa-plus"></i> Tambah Tempat Makan
        </a>
    </div>

    <!-- Filter & Pencarian -->
    <div class="bg-white rounded-3xl border border-accent p-5 shadow-sm mb-8 space-y-4">
        <form action="{{ route('pemilik.tempat-makan.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            @if($statusFilter)
                <input type="hidden" name="status" value="{{ $statusFilter }}">
            @endif
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari berdasarkan nama warung atau alamat..."
                       class="w-full pl-11 pr-4 py-2.5 rounded-2xl bg-bglight border border-accent text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-2xl bg-primary hover:bg-primary-dark text-white text-xs font-bold transition">
                    Cari
                </button>
                @if($search !== '' || $statusFilter)
                    <a href="{{ route('pemilik.tempat-makan.index') }}"
                       class="px-4 py-2.5 rounded-2xl bg-accent hover:bg-amber-200 text-secondary text-xs font-semibold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Status Filter Pills -->
        @php
            $filters = [
                ['key' => null, 'label' => 'Semua', 'count' => $statusCounts['semua'] ?? 0],
                ['key' => \App\Models\TempatMakan::STATUS_DRAFT, 'label' => 'Draft', 'count' => $statusCounts[\App\Models\TempatMakan::STATUS_DRAFT] ?? 0],
                ['key' => \App\Models\TempatMakan::STATUS_MENUNGGU_VERIFIKASI, 'label' => 'Menunggu Verifikasi', 'count' => $statusCounts[\App\Models\TempatMakan::STATUS_MENUNGGU_VERIFIKASI] ?? 0],
                ['key' => \App\Models\TempatMakan::STATUS_TERBIT, 'label' => 'Terbit', 'count' => $statusCounts[\App\Models\TempatMakan::STATUS_TERBIT] ?? 0],
                ['key' => \App\Models\TempatMakan::STATUS_DITOLAK, 'label' => 'Ditolak', 'count' => $statusCounts[\App\Models\TempatMakan::STATUS_DITOLAK] ?? 0],
            ];
        @endphp
        <div class="flex flex-wrap items-center gap-2">
            @foreach($filters as $filter)
                @php
                    $active = $statusFilter === $filter['key'];
                    $url = route('pemilik.tempat-makan.index', array_filter([
                        'status' => $filter['key'],
                        'q' => $search !== '' ? $search : null,
                    ]));
                @endphp
                <a href="{{ $url }}"
                   class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold border transition
                          {{ $active ? 'bg-secondary text-white border-secondary shadow-sm' : 'bg-bglight text-gray-700 border-accent hover:border-primary' }}">
                    <span>{{ $filter['label'] }}</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $active ? 'bg-white/20 text-white' : 'bg-accent text-secondary' }}">
                        {{ $filter['count'] }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Daftar Tempat Makan -->
    @if($tempatMakanList->isEmpty())
        <div class="bg-white rounded-3xl border border-accent p-12 text-center shadow-sm">
            <div class="w-16 h-16 rounded-2xl bg-accent text-secondary flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fa-solid fa-store-slash"></i>
            </div>
            <h2 class="text-lg font-bold text-secondary">Belum ada tempat makan yang sesuai</h2>
            <p class="text-xs text-gray-500 mt-2 max-w-md mx-auto">
                @if($search !== '' || $statusFilter)
                    Coba ubah kata kunci pencarian atau pilih tab status lainnya.
                @else
                    Daftarkan tempat makan pertama Anda, lengkapi alamat dan tautan Google Maps, serta unggah galeri foto.
                @endif
            </p>
            <div class="mt-5 flex items-center justify-center gap-3">
                @if($search !== '' || $statusFilter)
                    <a href="{{ route('pemilik.tempat-makan.index') }}" class="px-5 py-2.5 rounded-full bg-accent text-secondary text-xs font-bold hover:bg-amber-200 transition">
                        Lihat Semua
                    </a>
                @endif
                <a href="{{ route('pemilik.tempat-makan.create') }}" class="px-5 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-primary-dark transition shadow-sm">
                    <i class="fa-solid fa-plus mr-1"></i> Tambah Tempat Makan
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($tempatMakanList as $tempat)
                <div class="bg-white rounded-3xl border border-accent overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="relative aspect-[16/10] bg-gray-100">
                            <img src="{{ $tempat->fotoUtamaUrl() }}" alt="{{ $tempat->nama }}" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3">
                                @if($tempat->isTerbit())
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-600 text-white shadow-sm">
                                        Terbit (Publik)
                                    </span>
                                @elseif($tempat->isMenungguVerifikasi())
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-500 text-white shadow-sm">
                                        Menunggu Verifikasi
                                    </span>
                                @elseif($tempat->isDitolak())
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-red-600 text-white shadow-sm">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-gray-800/85 text-white shadow-sm">
                                        Draft
                                    </span>
                                @endif
                            </div>
                            <div class="absolute bottom-3 right-3">
                                <span class="px-2.5 py-1 rounded-xl text-[11px] font-bold bg-white/95 text-secondary shadow-sm">
                                    <i class="fa-regular fa-images mr-1 text-primary"></i>{{ $tempat->fotoTempat->count() }} Foto
                                </span>
                            </div>
                        </div>

                        <div class="p-5 space-y-3">
                            <div>
                                <h2 class="text-lg font-bold text-secondary leading-snug">
                                    <a href="{{ route('pemilik.tempat-makan.show', $tempat) }}" class="hover:text-primary transition">
                                        {{ $tempat->nama }}
                                    </a>
                                </h2>
                                <p class="text-xs text-gray-500 mt-1 line-clamp-2">
                                    {{ $tempat->deskripsi ?: 'Belum ada deskripsi tempat makan.' }}
                                </p>
                            </div>

                            <div class="p-3 rounded-2xl bg-bglight border border-accent/70 space-y-1.5 text-xs">
                                <div class="flex items-start gap-2 text-gray-700">
                                    <i class="fa-solid fa-location-dot text-primary shrink-0 mt-0.5"></i>
                                    <span class="line-clamp-2">{{ $tempat->alamat }}</span>
                                </div>
                                @if($tempat->google_maps_url)
                                    <a href="{{ $tempat->google_maps_url }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1 text-[11px] font-semibold text-primary hover:underline">
                                        <i class="fa-solid fa-map-location-dot"></i> Buka Google Maps
                                    </a>
                                @else
                                    <span class="inline-block text-[11px] text-gray-400 italic">Tautan Google Maps belum diatur</span>
                                @endif
                            </div>

                            @if($tempat->isDitolak() && $tempat->alasan_penolakan)
                                <div class="p-2.5 rounded-xl bg-red-50 border border-red-200 text-[11px] text-red-800">
                                    <strong>Catatan Admin:</strong> {{ $tempat->alasan_penolakan }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="px-5 pb-5 pt-3 border-t border-accent/60 space-y-2">
                        <div class="grid grid-cols-3 gap-2">
                            <a href="{{ route('pemilik.tempat-makan.show', $tempat) }}"
                               class="text-center py-2 rounded-xl bg-accent hover:bg-amber-200 text-secondary text-xs font-semibold transition">
                                Detail
                            </a>
                            <a href="{{ route('pemilik.tempat-makan.edit', $tempat) }}"
                               class="text-center py-2 rounded-xl bg-bglight border border-accent hover:border-primary text-secondary text-xs font-semibold transition">
                                Edit
                            </a>
                            <a href="{{ route('pemilik.tempat-makan.galeri.index', $tempat) }}"
                               class="text-center py-2 rounded-xl bg-bglight border border-accent hover:border-primary text-secondary text-xs font-semibold transition">
                                Galeri
                            </a>
                        </div>

                        <div class="flex items-center gap-2">
                            <form action="{{ route('pemilik.tempat-makan.status', $tempat) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                @if($tempat->isDraft())
                                    <input type="hidden" name="status_publikasi" value="{{ \App\Models\TempatMakan::STATUS_MENUNGGU_VERIFIKASI }}">
                                    <button type="submit"
                                            class="w-full py-2 rounded-xl bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-800 text-xs font-semibold transition">
                                        <i class="fa-solid fa-paper-plane mr-1"></i> Siap Verifikasi
                                    </button>
                                @else
                                    <input type="hidden" name="status_publikasi" value="{{ \App\Models\TempatMakan::STATUS_DRAFT }}">
                                    <button type="submit"
                                            class="w-full py-2 rounded-xl bg-gray-100 border border-gray-200 hover:bg-gray-200 text-gray-700 text-xs font-semibold transition">
                                        <i class="fa-solid fa-box-archive mr-1"></i> Simpan ke Draft
                                    </button>
                                @endif
                            </form>

                            <form action="{{ route('pemilik.tempat-makan.destroy', $tempat) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus tempat makan {{ addslashes($tempat->nama) }} beserta seluruh foto galerinya?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-2 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 text-xs font-semibold transition"
                                        title="Hapus tempat makan">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
