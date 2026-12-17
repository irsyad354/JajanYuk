@extends('layouts.app')

@section('title', 'Jam Operasional – JajanYuk')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('pemilik.pengajuan.index') }}" class="text-xs font-semibold text-primary hover:text-primary-dark">
        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Pengajuan dan Jam Buka
    </a>

    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm mt-4">
        <h1 class="text-2xl font-black text-secondary">Jam Operasional</h1>
        <p class="text-sm text-gray-600 mt-1">{{ $tempatMakan->nama }}</p>
        <p class="text-xs text-gray-500 mt-1">Isi jam buka dan jam tutup tiap hari. Centang Libur jika tutup seharian.</p>

        <form action="{{ route('pemilik.jam-buka.update', $tempatMakan) }}" method="POST" class="mt-6 space-y-3">
            @csrf
            @method('PUT')

            @foreach($hari as $nama)
                @php
                    $baris = $jam->get($nama);
                    $libur = old("jam.$nama.is_libur", $baris?->is_libur ? '1' : null);
                    $buka = old("jam.$nama.jam_buka", $baris?->jam_buka ? substr($baris->jam_buka, 0, 5) : '08:00');
                    $tutup = old("jam.$nama.jam_tutup", $baris?->jam_tutup ? substr($baris->jam_tutup, 0, 5) : '21:00');
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-[110px_1fr_1fr_auto] gap-3 items-end p-4 rounded-2xl bg-bglight border border-accent">
                    <div class="font-bold text-secondary text-sm sm:pb-3">{{ $nama }}</div>

                    <div>
                        <label for="buka-{{ $nama }}" class="block text-[11px] font-bold uppercase tracking-wider text-secondary mb-1">Buka</label>
                        <input type="time" id="buka-{{ $nama }}" name="jam[{{ $nama }}][jam_buka]" value="{{ $buka }}"
                               class="w-full px-3 py-2.5 rounded-xl bg-white border border-accent text-sm focus:outline-none focus:ring-2 focus:ring-secondary">
                    </div>

                    <div>
                        <label for="tutup-{{ $nama }}" class="block text-[11px] font-bold uppercase tracking-wider text-secondary mb-1">Tutup</label>
                        <input type="time" id="tutup-{{ $nama }}" name="jam[{{ $nama }}][jam_tutup]" value="{{ $tutup }}"
                               class="w-full px-3 py-2.5 rounded-xl bg-white border border-accent text-sm focus:outline-none focus:ring-2 focus:ring-secondary">
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm text-gray-700 sm:pb-3">
                        <input type="checkbox" name="jam[{{ $nama }}][is_libur]" value="1" @checked($libur)
                               class="w-4 h-4 rounded border-accent text-primary focus:ring-primary">
                        Libur
                    </label>
                </div>
            @endforeach

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-6 py-3 rounded-full bg-primary hover:bg-primary-dark text-white text-sm font-bold shadow-sm transition">
                    <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Jam Operasional
                </button>
                <a href="{{ route('pemilik.pengajuan.index') }}" class="text-sm text-gray-600 hover:text-primary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
