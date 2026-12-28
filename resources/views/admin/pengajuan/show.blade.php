@extends('layouts.panel')

@section('title', 'Periksa pengajuan')
@section('breadcrumb')
    <a href="{{ route('admin.pengajuan.index') }}" class="hover:text-primary">Pengajuan</a> / #{{ $pengajuan->id }}
@endsection
@section('heading', 'Periksa pengajuan')
@section('subheading')
    Dari {{ $pengajuan->pengaju?->name ?? '-' }} ({{ $pengajuan->pengaju?->email }}), {{ $pengajuan->created_at->translatedFormat('j F Y, H:i') }}
@endsection

@section('content')
    @php $kekurangan = $tempat->kekurangan(); @endphp

    @if ($pengajuan->status === 'menunggu')
        <div class="card mb-6 p-5">
            <div class="grid gap-5 md:grid-cols-2 md:items-start">
                <div>
                    <h2 class="font-semibold">Keputusan</h2>
                    <p class="mt-1 text-sm text-muted">Pratinjau di bawah persis seperti yang akan tampil ke publik. Data dikunci selama pemeriksaan.</p>
                    @if ($kekurangan)
                        <p class="mt-3 rounded-lg bg-warn-soft px-3 py-2 text-sm text-warn"><i class="fa-solid fa-triangle-exclamation mr-1" aria-hidden="true"></i> Kurang: {{ implode(', ', $kekurangan) }}</p>
                    @endif
                    <form method="POST" action="{{ route('admin.pengajuan.setujui', $pengajuan) }}" class="mt-4" data-confirm="Setujui dan terbitkan {{ $tempat->nama }}?" data-confirm-label="Setujui">
                        @csrf
                        <button class="btn btn-primary w-full sm:w-auto">Setujui dan terbitkan</button>
                    </form>
                </div>
                <form method="POST" action="{{ route('admin.pengajuan.tolak', $pengajuan) }}" class="rounded-xl bg-cream p-4">
                    @csrf
                    <label for="alasan_penolakan" class="label">Tolak dengan alasan</label>
                    <textarea id="alasan_penolakan" name="alasan_penolakan" rows="3" minlength="10" maxlength="1000" placeholder="Contoh: Foto tempat buram dan alamat belum menyebut patokan. Mohon perbaiki." @class(['input', 'input-error' => $errors->has('alasan_penolakan')])>{{ old('alasan_penolakan') }}</textarea>
                    <x-field-error name="alasan_penolakan" />
                    <p class="hint">Minimal 10 karakter. Alasan ini dibaca pemilik.</p>
                    <button class="btn btn-danger mt-3">Tolak pengajuan</button>
                </form>
            </div>
        </div>
    @else
        <div class="card mb-6 flex flex-wrap items-center gap-3 p-5 text-sm">
            <x-badge-status :status="$pengajuan->status" />
            <span class="text-muted">
                @if ($pengajuan->status === 'ditarik')
                    Ditarik oleh pemilik.
                @else
                    Diproses {{ $pengajuan->pemeriksa?->name ? 'oleh '.$pengajuan->pemeriksa->name : '' }} {{ $pengajuan->diperiksa_pada?->translatedFormat('j F Y, H:i') }}.
                @endif
            </span>
            @if ($pengajuan->alasan_penolakan)
                <p class="w-full text-muted">Alasan: “{{ $pengajuan->alasan_penolakan }}”</p>
            @endif
            <a href="{{ route('kelola.tempat.edit', $tempat) }}" class="btn btn-outline btn-sm ml-auto">Kelola tempat</a>
        </div>
    @endif

    @if ($riwayat->count() > 1)
        <details class="card mb-6 p-5 text-sm">
            <summary class="cursor-pointer font-semibold">Riwayat pengajuan tempat ini ({{ $riwayat->count() }}×)</summary>
            <ul class="mt-3 space-y-2">
                @foreach ($riwayat as $r)
                    <li class="flex flex-wrap items-center gap-2">
                        <span class="text-muted">{{ $r->created_at->translatedFormat('j M Y H:i') }}</span>
                        <x-badge-status :status="$r->status" />
                        @if ($r->alasan_penolakan)<span class="text-muted">“{{ $r->alasan_penolakan }}”</span>@endif
                    </li>
                @endforeach
            </ul>
        </details>
    @endif

    <div class="overflow-hidden rounded-2xl border border-line bg-cream">
        <div class="flex items-center gap-2 border-b border-line bg-white px-4 py-2 text-xs text-muted">
            <i class="fa-solid fa-eye" aria-hidden="true"></i> Pratinjau publik
        </div>
        @include('tempat._detail', ['preview' => true])
    </div>
@endsection
