@extends('layouts.app')

@section('title', $cfg['judul'])

@section('content')
    <div class="mx-auto max-w-md px-4 py-8 sm:py-12">
        <div class="card p-6 sm:p-8">
            <h1 class="text-3xl font-extrabold tracking-tight">{{ $cfg['judul'] }}</h1>
            <p class="mt-1 text-sm text-muted">{{ $cfg['sub'] }}</p>

            <form method="POST" action="{{ route("auth.$peran.login.submit") }}" class="mt-6 space-y-4" novalidate>
                @csrf
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" @class(['input', 'input-error' => $errors->has('email')])>
                    <x-field-error name="email" />
                </div>
                <div>
                    <label for="password" class="label">Kata sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" @class(['input', 'input-error' => $errors->has('password')])>
                    <x-field-error name="password" />
                </div>
                <label class="flex min-h-11 items-center gap-3 text-sm">
                    <input type="checkbox" name="remember" value="1" class="size-6 rounded accent-primary"> Ingat saya
                </label>
                <button class="btn btn-primary w-full">Masuk</button>
                <p class="text-center text-sm"><a href="{{ route('auth.lupa-sandi') }}" class="tautan inline-flex min-h-11 items-center">Lupa kata sandi?</a></p>
            </form>

            <div class="mt-6 border-t border-line pt-5 text-center text-sm text-muted">
                @if ($cfg['register'])
                    Belum punya akun? <a href="{{ route("auth.$peran.register") }}" class="tautan">Daftar</a>
                @else
                    Akun admin dibuat oleh tim.
                @endif
            </div>
        </div>
        <p class="mt-4 text-center text-sm"><a href="{{ route('auth.select-role') }}" class="tautan">Pilih jenis akun lain</a></p>
    </div>
@endsection
