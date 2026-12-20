@extends('layouts.app')

@section('title', 'Kelola Semua Menu – Admin JajanYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 hover:text-primary transition mb-2">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard Admin
            </a>
            <h1 class="text-2xl sm:text-3xl font-black text-secondary">Kelola Semua Menu</h1>
            <p class="text-xs text-gray-500 mt-1">Kelola seluruh daftar menu makanan dan minuman dari semua mitra tempat makan.</p>
        </div>

        <a href="{{ route('admin.menu.create', ['tempat_makan_id' => $selectedTempat]) }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold transition shadow-sm shrink-0">
            <i class="fa-solid fa-plus"></i> Tambah Menu
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-3xl border border-accent p-5 shadow-sm mb-6">
        <form action="{{ route('admin.menu.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="text"
                   name="q"
                   value="{{ $search }}"
                   placeholder="Cari nama menu..."
                   class="px-4 py-2.5 rounded-xl border border-accent bg-bglight text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">

            <select name="tempat_makan_id"
                    class="px-4 py-2.5 rounded-xl border border-accent bg-bglight text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Semua Tempat Makan</option>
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
                    <a href="{{ route('admin.menu.index') }}" class="px-4 py-2.5 rounded-xl bg-accent text-secondary text-xs font-semibold hover:bg-amber-200 transition">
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
                <p class="text-sm font-semibold text-secondary">Belum ada menu ditemukan</p>
                <p class="text-xs text-gray-400 mt-1">Sesuaikan filter pencarian atau tambahkan menu baru.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-bglight border-b border-accent text-secondary uppercase tracking-wider text-[11px]">
                            <th class="py-4 px-5 font-bold">Menu</th>
                            <th class="py-4 px-5 font-bold">Tempat Makan</th>
                            <th class="py-4 px-5 font-bold">Kategori</th>
                            <th class="py-4 px-5 font-bold">Harga</th>
                            <th class="py-4 px-5 font-bold text-center">Rating</th>
                            <th class="py-4 px-5 font-bold text-center">Status</th>
                            <th class="py-4 px-5 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-accent/60">
                        @foreach($menuList as $menu)
                            @php
                                $avgRating = $menu->averageRating();
                                $ratingCount = $menu->ratingCount();
                                $fotoUrl = $menu->fotoUrl();
                            @endphp
                            <tr class="hover:bg-bglight/60 transition">
                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-xl bg-accent/40 border border-accent overflow-hidden shrink-0 flex items-center justify-center">
                                            @if($fotoUrl)
                                                <img src="{{ $fotoUrl }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                                            @else
                                                <i class="fa-solid fa-bowl-food text-primary"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900">{{ $menu->nama_menu }}</div>
                                            @if($menu->deskripsi)
                                                <div class="text-[11px] text-gray-500 line-clamp-1 max-w-xs">{{ $menu->deskripsi }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-5 font-medium text-secondary">{{ $menu->tempatMakan->nama ?? '-' }}</td>
                                <td class="py-4 px-5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-accent text-secondary">
                                        {{ $menu->kategori->nama ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 font-extrabold text-primary">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-5 text-center">
                                    @if($avgRating > 0)
                                        <span class="inline-flex items-center gap-1 font-bold text-amber-700">
                                            <i class="fa-solid fa-star text-amber-500"></i>
                                            {{ number_format($avgRating, 1) }}
                                            <span class="text-[10px] text-gray-400 font-normal">({{ $ratingCount }})</span>
                                        </span>
                                    @else
                                        <span class="text-gray-400 italic">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-center">
                                    @if($menu->is_tersedia)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700">
                                            Habis
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.menu.edit', $menu) }}"
                                           class="px-3 py-1.5 rounded-xl bg-accent hover:bg-amber-200 text-secondary font-semibold transition">
                                            <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                                        </a>

                                        <form action="{{ route('admin.menu.destroy', $menu) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus menu {{ $menu->nama_menu }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 font-semibold transition">
                                                <i class="fa-solid fa-trash mr-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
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
