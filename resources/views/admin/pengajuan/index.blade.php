@extends('layouts.app')

@section('title', 'Verifikasi Pengajuan – JajanYuk')

@section('content')
@php
    $tab = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'];
@endphp
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-primary hover:text-primary-dark">
        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Dashboard
    </a>

    <h1 class="text-2xl sm:text-3xl font-black text-secondary mt-4 mb-6">Verifikasi Pengajuan</h1>

    <nav class="flex flex-wrap gap-2 mb-6" aria-label="Filter status">
        @foreach($tab as $kode => $nama)
            <a href="{{ route('admin.pengajuan.index', ['status' => $kode]) }}"
               @if($status === $kode) aria-current="page" @endif
               class="px-4 py-2 rounded-full text-xs font-bold border transition {{ $status === $kode ? 'bg-primary border-primary text-white' : 'bg-white border-accent text-secondary hover:bg-accent' }}">
                {{ $nama }} ({{ $jumlah[$kode] ?? 0 }})
            </a>
        @endforeach
    </nav>

    <div class="bg-white rounded-3xl border border-accent shadow-sm overflow-hidden">
        @if($pengajuan->isEmpty())
            <div class="p-10 text-center text-sm text-gray-500">Tidak ada pengajuan berstatus {{ strtolower($tab[$status]) }}.</div>
        @else
            <div class="divide-y divide-accent/60">
                @foreach($pengajuan as $p)
                    <div class="p-5 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="font-bold text-secondary">{{ $p->tempatMakan->nama ?? '-' }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">oleh {{ $p->user->name ?? '-' }}, diajukan {{ $p->created_at->format('d M Y') }}</div>
                        </div>
                        <a href="{{ route('admin.pengajuan.show', $p) }}" class="px-4 py-2.5 rounded-full bg-accent hover:bg-amber-200 text-secondary text-xs font-bold transition">
                            {{ $status === 'menunggu' ? 'Periksa' : 'Lihat' }}<span class="sr-only"> {{ $p->tempatMakan->nama ?? '' }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="mt-6">{{ $pengajuan->links() }}</div>
</div>
@endsection
