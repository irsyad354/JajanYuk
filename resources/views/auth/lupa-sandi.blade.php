@extends('layouts.app')

@section('title', 'Lupa kata sandi')

@section('content')
    <div class="mx-auto max-w-md px-4 py-8 sm:py-12">
        <div class="card p-6 sm:p-8">
            <h1 class="text-3xl font-extrabold tracking-tight">Lupa kata sandi</h1>
            <p class="mt-1 text-sm text-muted">Isi email akunmu. Kami kirim tautan untuk membuat kata sandi baru.</p>

            <form method="POST" action="{{ route('auth.lupa-sandi.kirim') }}" class="mt-6 space-y-4" novalidate>
                @csrf
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" @class(['input', 'input-error' => $errors->has('email')])>
                    <x-field-error name="email" />
                </div>
                <button class="btn btn-primary w-full">Kirim tautan</button>
            </form>
        </div>
        <p class="mt-4 text-center text-sm"><a href="{{ route('auth.select-role') }}" class="tautan">Kembali ke halaman masuk</a></p>
    </div>
@endsection
