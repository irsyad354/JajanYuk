@extends('layouts.app')

@section('title', 'Kelola Menu Makanan – Panel Pemilik Toko JajanYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('pemilik.dashboard') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 hover:text-primary transition mb-2">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard Pemilik Toko
            </a>
            <h1 class="text-2xl sm:text-3xl font-black text-secondary">Kelola Menu & Harga</h1>
            <p class="text-xs text-gray-500 mt-1">
                Perubahan menu dan harga pada tempat makan yang sudah <strong>Terbit</strong> langsung tayang ke publik tanpa menunggu persetujuan admin.
            </p>
        </div>

        @if($tempatMakanList->isNotEmpty())
            <a href="{{ route('pemilik.menu.create', ['tempat_makan_id' => $selectedTempat]) }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold transition shadow-sm shrink-0">
                <i class="fa-solid fa-plus"></i> Tambah Menu Baru
            </a>
        @endif
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-3xl border border-accent p-5 shadow-sm mb-6">
        <form action="{{ route('pemilik.menu.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="text"
                   name="q"
                   value="{{ $search }}"
                   placeholder="Cari nama menu..."
                   class="px-4 py-2.5 rounded-xl border border-accent bg-bglight text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">

            <select name="tempat_makan_id"
                    class="px-4 py-2.5 rounded-xl border border-accent bg-bglight text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Semua Tempat Makan Saya</option>
                @foreach($tempatMakanList as $tempat)
                    <option value="{{ $tempat->id }}" @selected((int) $selectedTempat === $tempat->id)>
                        {{ $tempat->nama }}
                    </option>
                @endforeach
            </select>

            <select name="kategori_id"
                    class="px-4 py-2.5 rounded-xl border border-accent bg-bglight text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $kat)
                    <option value="{{ $kat->id }}" @selected((int) $selectedKategori === $kat->id)>
                        {{ $kat->nama }}
                    </option>
                @endforeach
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-secondary hover:bg-black text-white text-xs font-semibold transition">
                    Filter
                </button>
                @if($search !== '' || $selectedTempat || $selectedKategori)
                    <a href="{{ route('pemilik.menu.index') }}" class="px-4 py-2.5 rounded-xl bg-accent text-secondary text-xs font-semibold hover:bg-amber-200 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Daftar Menu -->
    <div class="bg-white rounded-3xl border border-accent shadow-sm overflow-hidden">
        @if($menuList->isEmpty())
            <div class="p-12 text-center text-gray-500">
                <div class="w-12 h-12 rounded-2xl bg-accent text-secondary flex items-center justify-center mx-auto mb-3 text-lg">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <p class="text-sm font-semibold text-secondary">Belum ada menu yang ditemukan</p>
                <p class="text-xs text-gray-400 mt-1">Tambahkan menu makanan atau minuman untuk tempat makan Anda.</p>
                @if($tempatMakanList->isNotEmpty())
                    <a href="{{ route('pemilik.menu.create', ['tempat_makan_id' => $selectedTempat]) }}"
                       class="inline-block mt-4 px-5 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-primary-dark transition">
                        + Tambah Menu Pertama
                    </a>
                @endif
            </div>
        @else
            <div class="divide-y divide-accent/60">
                @foreach($menuList as $menu)
                    @php
                        $avgRating = $menu->averageRating();
                        $ratingCount = $menu->ratingCount();
                        $fotoUrl = $menu->fotoUrl();
                    @endphp
                    <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-bglight/50 transition">
                        <div class="flex items-start gap-4">
                            <div class="w-20 h-20 rounded-2xl bg-accent/40 border border-accent overflow-hidden shrink-0 flex items-center justify-center">
                                @if($fotoUrl)
                                    <img src="{{ $fotoUrl }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fa-solid fa-bowl-food text-primary text-xl"></i>
                                @endif
                            </div>

                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-accent text-secondary">
                                        {{ $menu->kategori->nama ?? 'Tanpa Kategori' }}
                                    </span>
                                    @if($menu->is_tersedia)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700">
                                            Habis
                                        </span>
                                    @endif
                                    <span class="text-[11px] text-gray-500">
                                        &bull; {{ $menu->tempatMakan->nama ?? '-' }}
                                        @if($menu->tempatMakan && $menu->tempatMakan->isTerbit())
                                            <span class="text-emerald-700 font-semibold">(Terbit)</span>
                                        @endif
                                    </span>
                                </div>

                                <h3 class="text-base font-bold text-gray-900">{{ $menu->nama_menu }}</h3>
                                <div class="flex flex-wrap items-center gap-4 text-xs">
                                    <span class="font-extrabold text-primary">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                    <span class="text-amber-700 font-semibold">
                                        <i class="fa-solid fa-star text-amber-500 mr-1"></i>
                                        {{ $avgRating > 0 ? number_format($avgRating, 1) . " ({$ratingCount} rating)" : 'Belum ada rating' }}
                                    </span>
                                </div>
                                @if($menu->deskripsi)
                                    <p class="text-xs text-gray-500 line-clamp-1 max-w-xl">{{ $menu->deskripsi }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <form action="{{ route('pemilik.menu.toggle', $menu) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="px-3 py-2 rounded-xl border border-accent bg-white hover:bg-bglight text-xs font-semibold text-gray-700 transition">
                                    <i class="fa-solid fa-repeat mr-1 text-primary"></i>
                                    {{ $menu->is_tersedia ? 'Tandai Habis' : 'Tandai Tersedia' }}
                                </button>
                            </form>

                            <a href="{{ route('pemilik.menu.edit', $menu) }}"
                               class="px-3.5 py-2 rounded-xl bg-accent hover:bg-amber-200 text-secondary text-xs font-semibold transition">
                                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                            </a>

                            <form action="{{ route('pemilik.menu.destroy', $menu) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus menu {{ $menu->nama_menu }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold transition">
                                    <i class="fa-solid fa-trash mr-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($menuList->hasPages())
                <div class="p-4 border-t border-accent">
                    {{ $menuList->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
