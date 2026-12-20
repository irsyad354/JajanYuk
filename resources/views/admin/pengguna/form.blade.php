@extends('layouts.app')

@section('title', ($pengguna->exists ? 'Ubah Akun' : 'Tambah Pemilik Toko') . ' – JajanYuk')

@section('content')
@php
    $field = 'w-full px-4 py-3 rounded-2xl bg-bglight border border-accent text-sm focus:outline-none focus:ring-2 focus:ring-secondary';
    $label = 'block text-xs font-bold uppercase tracking-wider text-secondary mb-1';
@endphp
<div class="max-w-lg mx-auto px-4 py-10">
    <a href="{{ route('admin.pengguna.index') }}" class="text-xs font-semibold text-primary hover:text-primary-dark">
        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke daftar
    </a>

    <div class="bg-white rounded-3xl border border-accent p-8 shadow-sm mt-4">
        <h1 class="text-2xl font-black text-secondary mb-6">{{ $pengguna->exists ? 'Ubah Akun' : 'Tambah Pemilik Toko' }}</h1>

        <form action="{{ $pengguna->exists ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.store') }}" method="POST" class="space-y-4">
            @csrf
            @if($pengguna->exists) @method('PUT') @endif

            <div>
                <label for="name" class="{{ $label }}">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name', $pengguna->name) }}" required class="{{ $field }}">
            </div>
            <div>
                <label for="email" class="{{ $label }}">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $pengguna->email) }}" required class="{{ $field }}">
            </div>
            <div>
                <label for="no_telp" class="{{ $label }}">Nomor WhatsApp</label>
                <input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp', $pengguna->no_telp) }}" class="{{ $field }}">
            </div>
            <div>
                <label for="password" class="{{ $label }}">{{ $pengguna->exists ? 'Password baru (boleh dikosongkan)' : 'Password' }}</label>
                <input type="password" id="password" name="password" @if(! $pengguna->exists) required @endif autocomplete="new-password" class="{{ $field }}">
                <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter.</p>
            </div>

            <button type="submit" class="w-full px-6 py-3 rounded-full bg-primary hover:bg-primary-dark text-white text-sm font-bold shadow-sm transition">
                {{ $pengguna->exists ? 'Simpan Perubahan' : 'Buat Akun' }}
            </button>
        </form>
    </div>
</div>
@endsection
