@extends('layouts.app')

@section('title', 'Tambah Kategori Makanan – Admin JajanYuk')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-6">
        <a href="{{ route('admin.kategori.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 hover:text-primary transition mb-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Kategori
        </a>
        <h1 class="text-2xl sm:text-3xl font-black text-secondary">Tambah Kategori Makanan</h1>
        <p class="text-xs text-gray-500 mt-1">Tambahkan kategori kuliner baru agar pemilik toko dapat mengelompokkan menunya.</p>
    </div>

    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm">
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf

            @include('admin.kategori._form')

            <div class="mt-8 pt-5 border-t border-accent flex items-center justify-end gap-3">
                <a href="{{ route('admin.kategori.index') }}"
                   class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold transition shadow-sm">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Kategori
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
