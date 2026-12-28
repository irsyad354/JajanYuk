@extends('layouts.panel')

@php $baru = ! $user->exists; @endphp

@section('title', $baru ? 'Tambah akun' : 'Ubah akun')
@section('breadcrumb')
    <a href="{{ route('admin.pengguna.index', $user->isCustomer() ? ['peran' => 'customer'] : []) }}" class="tautan">Pengguna</a>
@endsection
@section('heading', $baru ? 'Tambah akun' : $user->name)

@section('content')
    <form method="POST" action="{{ $baru ? route('admin.pengguna.store') : route('admin.pengguna.update', $user) }}" class="card max-w-2xl space-y-5 p-5 sm:p-6" novalidate>
        @csrf
        @unless ($baru) @method('PUT') @endunless

        @if ($baru)
            <fieldset>
                <legend class="label">Jenis akun</legend>
                <div class="flex flex-wrap gap-2">
                    @foreach (['pemilik_toko' => 'Pemilik toko', 'customer' => 'Customer'] as $nilai => $teks)
                        <label class="relative">
                            <input type="radio" name="role" value="{{ $nilai }}" class="peer absolute inset-0 opacity-0" @checked(old('role', $user->role) === $nilai)>
                            <span class="chip"><i class="fa-solid fa-check centang" aria-hidden="true"></i>{{ $teks }}</span>
                        </label>
                    @endforeach
                </div>
                <x-field-error name="role" />
            </fieldset>
        @endif

        <div>
            <label for="name" class="label">Nama</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="off" @class(['input', 'input-error' => $errors->has('name')])>
            <x-field-error name="name" />
        </div>
        <div>
            <label for="email" class="label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="off" @class(['input', 'input-error' => $errors->has('email')])>
            <x-field-error name="email" />
        </div>
        <div>
            <label for="no_telp" class="label">Nomor WhatsApp <span class="font-normal text-muted">(boleh kosong)</span></label>
            <input id="no_telp" name="no_telp" type="tel" value="{{ old('no_telp', $user->no_telp) }}" maxlength="20" autocomplete="off" @class(['input', 'input-error' => $errors->has('no_telp')])>
            <x-field-error name="no_telp" />
        </div>
        <div>
            <label for="password" class="label">{{ $baru ? 'Kata sandi' : 'Kata sandi baru' }}</label>
            <input id="password" name="password" type="text" autocomplete="off" spellcheck="false" @class(['input', 'input-error' => $errors->has('password')])>
            <x-field-error name="password" />
            <p class="hint">Minimal 8 karakter. {{ $baru ? 'Terlihat di layar supaya bisa disampaikan ke pemilik akun.' : 'Kosongkan jika tidak ingin menggantinya.' }}</p>
        </div>

        <div class="flex flex-wrap gap-2 border-t border-line pt-5">
            <button class="btn btn-primary">{{ $baru ? 'Buat akun' : 'Simpan perubahan' }}</button>
            <a href="{{ route('admin.pengguna.index', $user->isCustomer() ? ['peran' => 'customer'] : []) }}" class="btn btn-outline">Batal</a>
        </div>
    </form>

    @if (! $baru && $user->isPemilikToko())
        <section class="card mt-6 max-w-2xl p-5 sm:p-6">
            <h2 class="text-xl font-bold">Tempat yang dikelola</h2>
            <ul class="mt-3 divide-y divide-line">
                @forelse ($user->tempatMakan as $t)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-3"><a href="{{ route('kelola.tempat.edit', $t) }}" class="tautan">{{ $t->nama }}</a> <x-badge-status :status="$t->status" /></li>
                @empty
                    <li class="py-2 text-sm text-muted">Belum ada. Tetapkan pemilik lewat halaman kelola tempat.</li>
                @endforelse
            </ul>
        </section>
    @endif
@endsection
