@extends('layouts.app')

@section('title', 'Buat kata sandi baru')

@section('content')
    <div class="mx-auto max-w-md px-4 py-8 sm:py-12">
        <div class="card p-6 sm:p-8">
            <h1 class="text-3xl font-extrabold tracking-tight">Buat kata sandi baru</h1>
            <p class="mt-1 text-sm text-muted">Minimal 8 karakter.</p>

            <form method="POST" action="{{ route('auth.sandi-baru.simpan') }}" class="mt-6 space-y-4" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email" @class(['input', 'input-error' => $errors->has('email')])>
                    <x-field-error name="email" />
                </div>
                <div>
                    <label for="password" class="label">Kata sandi baru</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" @class(['input', 'input-error' => $errors->has('password')])>
                    <x-field-error name="password" />
                </div>
                <div>
                    <label for="password_confirmation" class="label">Ulangi kata sandi baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="input">
                </div>
                <button class="btn btn-primary w-full">Simpan kata sandi</button>
            </form>
        </div>
        <p class="mt-4 text-center text-sm"><a href="{{ route('auth.lupa-sandi') }}" class="tautan">Minta tautan baru</a></p>
    </div>
@endsection
