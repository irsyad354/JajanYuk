@extends('layouts.app')

@section('title', $tempat->nama)
@section('description', \Illuminate\Support\Str::limit($tempat->deskripsi ?: $tempat->alamat, 150))

@section('content')
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <a href="{{ rtrim(strtok(url()->previous(), '?'), '/') === route('home') ? url()->previous() : route('home') }}" class="tautan inline-flex min-h-12 items-center text-sm">Kembali ke daftar</a>
    </div>
    @include('tempat._detail', ['preview' => false])
@endsection
