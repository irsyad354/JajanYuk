@extends('layouts.app')

@section('title', 'Pengajuan dan Jam Buka – JajanYuk')

@section('content')
@php
    $label = [
        'draft' => ['Draft', 'bg-gray-100 text-gray-700'],
        'menunggu_verifikasi' => ['Menunggu verifikasi', 'bg-amber-100 text-amber-800'],
        'terbit' => ['Terbit', 'bg-emerald-100 text-emerald-800'],
        'ditolak' => ['Ditolak', 'bg-red-100 text-red-700'],
    ];
    $labelPengajuan = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'];
@endphp
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('pemilik.dashboard') }}" class="text-xs font-semibold text-primary hover:text-primary-dark">
        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Dashboard
    </a>

    <div class="mt-4 mb-6">
        <h1 class="text-2xl sm:text-3xl font-black text-secondary">Pengajuan dan Jam Buka</h1>
        <p class="text-sm text-gray-600 mt-1">Atur jam operasional, lalu ajukan tempat ke admin. Tempat tampil ke publik setelah disetujui.</p>
    </div>

    @if($tempatList->isEmpty())
        <div class="bg-white rounded-3xl border border-accent p-10 text-center text-sm text-gray-500 shadow-sm">
            <i class="fa-solid fa-store text-2xl text-gray-400 mb-2 block"></i>
            Anda belum punya tempat makan. Tambahkan tempat dulu, lalu kembali ke halaman ini.
        </div>
    @endif

    <div class="space-y-5">
        @foreach($tempatList as $tempat)
            @php
                [$teksStatus, $kelasStatus] = $label[$tempat->status_publikasi] ?? [$tempat->status_publikasi, 'bg-gray-100 text-gray-700'];
                $bisaDiajukan = in_array($tempat->status_publikasi, ['draft', 'ditolak'], true);
            @endphp
            <section class="bg-white rounded-3xl border border-accent p-6 shadow-sm" aria-labelledby="tempat-{{ $tempat->id }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 id="tempat-{{ $tempat->id }}" class="text-lg font-bold text-secondary">{{ $tempat->nama }}</h2>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $tempat->menu_count }} menu, {{ $tempat->jam_buka_count }} hari terjadwal</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $kelasStatus }}">{{ $teksStatus }}</span>
                </div>

                @if($tempat->status_publikasi === 'ditolak' && $tempat->alasan_penolakan)
                    <div class="mt-4 p-4 rounded-2xl bg-red-50 border border-red-200 text-sm text-red-800">
                        <div class="font-bold mb-1">Alasan penolakan dari admin</div>
                        {{ $tempat->alasan_penolakan }}
                    </div>
                @endif

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <a href="{{ route('pemilik.jam-buka.edit', $tempat) }}" class="px-4 py-2.5 rounded-full bg-accent hover:bg-amber-200 text-secondary text-xs font-bold transition">
                        <i class="fa-regular fa-clock mr-1"></i> Atur jam buka<span class="sr-only"> {{ $tempat->nama }}</span>
                    </a>
                </div>

                @if($bisaDiajukan)
                    <form action="{{ route('pemilik.pengajuan.store', $tempat) }}" method="POST" class="mt-5 pt-5 border-t border-accent/60">
                        @csrf
                        <label for="catatan-{{ $tempat->id }}" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1">
                            Catatan untuk admin (boleh kosong)
                        </label>
                        <textarea id="catatan-{{ $tempat->id }}" name="catatan_pemilik" rows="2" maxlength="1000"
                                  class="w-full px-4 py-3 rounded-2xl bg-bglight border border-accent text-sm focus:outline-none focus:ring-2 focus:ring-secondary"></textarea>
                        <button type="submit" class="mt-3 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-sm transition">
                            <i class="fa-solid fa-paper-plane mr-1"></i> {{ $tempat->status_publikasi === 'ditolak' ? 'Ajukan ulang' : 'Ajukan ke admin' }}<span class="sr-only"> {{ $tempat->nama }}</span>
                        </button>
                    </form>
                @elseif($tempat->status_publikasi === 'menunggu_verifikasi')
                    <p class="mt-4 text-xs text-amber-800">Pengajuan sedang diperiksa admin.</p>
                @endif

                @if($tempat->pengajuan->isNotEmpty())
                    <div class="mt-5 pt-5 border-t border-accent/60">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-secondary mb-2">Riwayat pengajuan</h3>
                        <ul class="space-y-2 text-xs text-gray-700">
                            @foreach($tempat->pengajuan as $p)
                                <li class="flex flex-wrap gap-x-3">
                                    <span class="font-semibold">{{ $p->created_at->format('d M Y') }}</span>
                                    <span>{{ $labelPengajuan[$p->status] ?? $p->status }}</span>
                                    @if($p->catatan_admin)<span class="text-gray-500">Catatan admin: {{ $p->catatan_admin }}</span>@endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>
        @endforeach
    </div>
</div>
@endsection
