@extends('layouts.app')

@section('title', 'Kelola Kategori Makanan – Admin JajanYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 hover:text-primary transition mb-2">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard Admin
            </a>
            <h1 class="text-2xl sm:text-3xl font-black text-secondary">Kelola Kategori Makanan</h1>
            <p class="text-xs text-gray-500 mt-1">Atur daftar kategori kuliner yang digunakan di seluruh menu JajanYuk.</p>
        </div>

        <a href="{{ route('admin.kategori.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold transition shadow-sm shrink-0">
            <i class="fa-solid fa-plus"></i> Tambah Kategori
        </a>
    </div>

    <!-- Search Bar -->
    <div class="bg-white rounded-3xl border border-accent p-5 shadow-sm mb-6">
        <form action="{{ route('admin.kategori.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass text-gray-400 absolute left-4 top-1/2 -translate-y-1/2 text-xs"></i>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari nama atau deskripsi kategori..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-accent bg-bglight text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-secondary hover:bg-black text-white text-xs font-semibold transition">
                    Cari
                </button>
                @if($search !== '')
                    <a href="{{ route('admin.kategori.index') }}" class="px-4 py-2.5 rounded-xl bg-accent text-secondary text-xs font-semibold hover:bg-amber-200 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Kategori -->
    <div class="bg-white rounded-3xl border border-accent shadow-sm overflow-hidden">
        @if($kategoriList->isEmpty())
            <div class="p-12 text-center text-gray-500">
                <div class="w-12 h-12 rounded-2xl bg-accent text-secondary flex items-center justify-center mx-auto mb-3 text-lg">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <p class="text-sm font-semibold text-secondary">Belum ada kategori ditemukan</p>
                <p class="text-xs text-gray-400 mt-1">Tambahkan kategori baru untuk mengelompokkan menu makanan.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-bglight border-b border-accent text-secondary uppercase tracking-wider text-[11px]">
                            <th class="py-4 px-6 font-bold">Kategori</th>
                            <th class="py-4 px-6 font-bold">Slug</th>
                            <th class="py-4 px-6 font-bold">Deskripsi</th>
                            <th class="py-4 px-6 font-bold text-center">Jumlah Menu</th>
                            <th class="py-4 px-6 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-accent/60">
                        @foreach($kategoriList as $kat)
                            <tr class="hover:bg-bglight/60 transition">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-accent text-primary flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-{{ $kat->icon ?: 'utensils' }}"></i>
                                        </div>
                                        <span class="font-bold text-gray-900">{{ $kat->nama }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 font-mono text-[11px] text-gray-500">{{ $kat->slug }}</td>
                                <td class="py-4 px-6 text-gray-600 max-w-xs">{{ $kat->deskripsi ?: '-' }}</td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-accent text-secondary">
                                        {{ $kat->menu_count }} menu
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.kategori.edit', $kat) }}"
                                           class="px-3 py-1.5 rounded-xl bg-accent hover:bg-amber-200 text-secondary font-semibold transition">
                                            <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                                        </a>

                                        <form action="{{ route('admin.kategori.destroy', $kat) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus kategori {{ $kat->nama }}?');">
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

            @if($kategoriList->hasPages())
                <div class="p-4 border-t border-accent">
                    {{ $kategoriList->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
