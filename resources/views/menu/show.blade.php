@extends('layouts.app')

@section('title', $menu->nama_menu.' di '.$tempat->nama)
@section('description', $menu->nama_menu.' '.rupiah($menu->harga).' di '.$tempat->nama.'. '.$tempat->alamat)

@section('content')
    <div class="mx-auto max-w-4xl px-4 pb-10 sm:px-6">
        <a href="{{ route('tempat.show', $tempat->slug) }}#menu" class="tautan inline-flex min-h-12 items-center text-sm">Semua menu {{ $tempat->nama }}</a>

        <div class="mt-2 grid items-center gap-6 sm:grid-cols-[17rem_minmax(0,1fr)] sm:gap-10">
            <img src="{{ $menu->foto_url ?? $menu->kategori?->gambar }}" alt="{{ $menu->foto_url ? 'Foto '.$menu->nama_menu : '' }}" width="272" height="272" fetchpriority="high" class="size-48 rounded-full object-cover sm:size-68">
            <div>
                <h1 class="text-4xl font-extrabold text-balance sm:text-5xl">{{ $menu->nama_menu }}</h1>
                <p class="font-judul mt-2 text-3xl font-extrabold text-primary">{{ rupiah($menu->harga) }}</p>
                <p class="mt-2 text-sm font-semibold">{{ $menu->is_tersedia ? 'Tersedia' : 'Sedang habis' }}@if ($menu->kategori), kategori {{ $menu->kategori->nama }}@endif</p>
                @if ($menu->deskripsi)
                    <p class="mt-3 whitespace-pre-line">{{ $menu->deskripsi }}</p>
                @endif
                <div class="mt-4"><x-bintang :nilai="$menu->ratings_avg_rating" :jumlah="(int) $menu->ratings_count" /></div>
                @if ($customer)
                    <div class="mt-2"><x-beri-rating :menu="$menu" :nilai="$ratingSaya" /></div>
                @elseif (! auth()->check())
                    <p class="mt-2 text-sm"><a href="{{ route('auth.customer.login', ['kembali' => route('menu.show', [$tempat->slug, $menu], false)]) }}" class="tautan">Masuk untuk memberi rating</a></p>
                @endif
            </div>
        </div>

        <a href="{{ route('tempat.show', $tempat->slug) }}" class="bidang warna-{{ $tempat->warna }} mt-8 block rounded-2xl p-5 hover:underline">
            <span class="font-judul block text-2xl leading-tight font-extrabold">{{ $tempat->nama }}</span>
            @if ($tempat->status_buka)<span class="mt-1 block text-sm font-semibold">{{ $tempat->status_buka }}</span>@endif
            <span class="mt-1 block text-sm">{{ $tempat->alamat }}</span>
        </a>

        @if ($lainnya->isNotEmpty())
            <h2 class="mt-8 text-2xl font-bold">Menu {{ $menu->kategori?->nama }} lainnya</h2>
            <ul class="mt-3 divide-y divide-line/70 rounded-2xl border border-line">
                @foreach ($lainnya as $m)
                    <li>
                        <a href="{{ route('menu.show', [$tempat->slug, $m]) }}" class="flex min-h-12 items-center justify-between gap-4 px-4 py-3 hover:bg-cream-deep">
                            <span class="font-semibold">{{ $m->nama_menu }}</span>
                            <span class="shrink-0 font-extrabold text-primary tabular-nums">{{ rupiah($m->harga) }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
