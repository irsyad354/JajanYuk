@extends('layouts.app')

@section('title', 'Edit Menu – Panel Pemilik Toko JajanYuk')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-6">
        <a href="{{ route('pemilik.menu.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 hover:text-primary transition mb-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Menu
        </a>
        <h1 class="text-2xl sm:text-3xl font-black text-secondary">Edit Menu: {{ $menu->nama_menu }}</h1>
        <p class="text-xs text-gray-500 mt-1">
            Perubahan menu & harga pada tempat makan berstatus <strong>Terbit</strong> langsung tayang ke publik.
        </p>
    </div>

    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm">
        <form action="{{ route('pemilik.menu.update', $menu) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('partials.menu-form', [
                'menu' => $menu,
                'tempatMakanList' => $tempatMakanList,
                'kategoriList' => $kategoriList,
            ])

            <div class="mt-8 pt-5 border-t border-accent flex items-center justify-end gap-3">
                <a href="{{ route('pemilik.menu.index') }}"
                   class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold transition shadow-sm">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Perbarui Menu
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
