@extends('layouts.app')

@section('title', 'Periksa Pengajuan – JajanYuk')

@section('content')
@php
    $tempat = $pengajuan->tempatMakan;
    $menunggu = $pengajuan->status === 'menunggu';
    $labelPengajuan = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'];
@endphp
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('admin.pengajuan.index') }}" class="text-xs font-semibold text-primary hover:text-primary-dark">
        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke daftar
    </a>

    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm mt-4">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-black text-secondary">{{ $tempat->nama }}</h1>
                <p class="text-xs text-gray-500 mt-1">Diajukan oleh {{ $pengajuan->user->name ?? '-' }} pada {{ $pengajuan->created_at->format('d M Y H:i') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">{{ $labelPengajuan[$pengajuan->status] ?? $pengajuan->status }}</span>
        </div>

        <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-xs font-bold uppercase tracking-wider text-secondary">Alamat</dt>
                <dd class="mt-1 text-gray-700">{{ $tempat->alamat ?: 'Belum diisi' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-bold uppercase tracking-wider text-secondary">Tautan Google Maps</dt>
                <dd class="mt-1">
                    @if($tempat->google_maps_url)
                        <a href="{{ $tempat->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline">Buka di Google Maps</a>
                    @else
                        <span class="text-gray-700">Belum diisi</span>
                    @endif
                </dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-bold uppercase tracking-wider text-secondary">Deskripsi</dt>
                <dd class="mt-1 text-gray-700">{{ $tempat->deskripsi ?: 'Belum diisi' }}</dd>
            </div>
            @if($pengajuan->catatan_pemilik)
                <div class="sm:col-span-2">
                    <dt class="text-xs font-bold uppercase tracking-wider text-secondary">Catatan pemilik</dt>
                    <dd class="mt-1 text-gray-700">{{ $pengajuan->catatan_pemilik }}</dd>
                </div>
            @endif
        </dl>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-sm font-bold text-secondary mb-2">Menu ({{ $tempat->menu->count() }})</h2>
                @forelse($tempat->menu as $m)
                    <div class="flex justify-between text-sm py-1.5 border-b border-accent/50">
                        <span>{{ $m->nama_menu }}</span>
                        <span class="text-gray-600">Rp {{ number_format($m->harga, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada menu.</p>
                @endforelse
            </div>
            <div>
                <h2 class="text-sm font-bold text-secondary mb-2">Jam operasional</h2>
                @forelse($tempat->jamBuka as $j)
                    <div class="flex justify-between text-sm py-1.5 border-b border-accent/50">
                        <span>{{ $j->hari }}</span>
                        <span class="text-gray-600">{{ $j->is_libur ? 'Libur' : substr($j->jam_buka, 0, 5) . ' sampai ' . substr($j->jam_tutup, 0, 5) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum diatur.</p>
                @endforelse
            </div>
        </div>

        @if($menunggu)
            <div class="mt-8 pt-6 border-t border-accent grid grid-cols-1 md:grid-cols-2 gap-6">
                <form action="{{ route('admin.pengajuan.setujui', $pengajuan) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-5 py-3 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">
                        <i class="fa-solid fa-circle-check mr-1"></i> Setujui dan terbitkan
                    </button>
                </form>

                <form action="{{ route('admin.pengajuan.tolak', $pengajuan) }}" method="POST">
                    @csrf
                    <label for="catatan_admin" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1">Alasan penolakan</label>
                    <textarea id="catatan_admin" name="catatan_admin" rows="3" required minlength="10" maxlength="1000"
                              class="w-full px-4 py-3 rounded-2xl bg-bglight border border-accent text-sm focus:outline-none focus:ring-2 focus:ring-secondary">{{ old('catatan_admin') }}</textarea>
                    <button type="submit" class="mt-3 w-full px-5 py-3 rounded-full bg-red-600 hover:bg-red-700 text-white text-sm font-bold transition">
                        <i class="fa-solid fa-circle-xmark mr-1"></i> Tolak pengajuan
                    </button>
                </form>
            </div>
        @else
            <div class="mt-8 pt-6 border-t border-accent text-sm text-gray-700">
                Keputusan: <strong>{{ $labelPengajuan[$pengajuan->status] ?? $pengajuan->status }}</strong>
                @if($pengajuan->tanggal_verifikasi) pada {{ $pengajuan->tanggal_verifikasi->format('d M Y H:i') }}@endif
                @if($pengajuan->adminVerifikator) oleh {{ $pengajuan->adminVerifikator->name }}@endif.
                @if($pengajuan->catatan_admin)<div class="mt-2 text-gray-600">Catatan: {{ $pengajuan->catatan_admin }}</div>@endif
            </div>
        @endif

        @if($riwayat->count() > 1)
            <div class="mt-8 pt-6 border-t border-accent">
                <h2 class="text-sm font-bold text-secondary mb-2">Riwayat tempat ini</h2>
                <ul class="space-y-1.5 text-xs text-gray-700">
                    @foreach($riwayat as $r)
                        <li>{{ $r->created_at->format('d M Y') }}: {{ $labelPengajuan[$r->status] ?? $r->status }}@if($r->catatan_admin), {{ $r->catatan_admin }}@endif</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
@endsection
