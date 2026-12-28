@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6 sm:py-12">
        <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Masuk ke akun</h1>
        <p class="mt-2 text-muted">Mencari tempat makan tidak perlu akun. Pilih jenis akunmu:</p>

        <ul class="card mt-6 divide-y divide-line">
            @foreach ([
                ['customer', 'Mahasiswa dan umum', 'Memberi rating menu yang pernah dicoba.', true],
                ['pemilik', 'Pemilik warung', 'Mengisi data tempat, menu, harga, dan jam buka.', true],
            ] as [$kode, $judul, $sub, $bisaDaftar])
                <li class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:p-6">
                    <div class="flex-1">
                        <h2 class="text-xl font-bold">{{ $judul }}</h2>
                        <p class="text-sm text-muted">{{ $sub }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route("auth.$kode.login") }}" class="btn btn-primary max-sm:flex-1">Masuk<span class="sr-only"> sebagai {{ $judul }}</span></a>
                        <a href="{{ route("auth.$kode.register") }}" class="btn btn-outline max-sm:flex-1">Buat akun<span class="sr-only"> {{ $judul }}</span></a>
                    </div>
                </li>
            @endforeach
        </ul>
        <p class="mt-5 text-sm">Tim pengelola? <a href="{{ route('auth.admin.login') }}" class="tautan">Masuk sebagai admin</a></p>
    </div>
@endsection
