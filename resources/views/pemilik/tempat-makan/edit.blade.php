@extends('layouts.app')

@section('title', 'Edit ' . $tempatMakan->nama . ' – JajanYuk')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-2 text-xs text-gray-500">
            <a href="{{ route('pemilik.dashboard') }}" class="hover:text-primary transition">
                <i class="fa-solid fa-store mr-1"></i> Dashboard Pemilik
            </a>
            <span>/</span>
            <a href="{{ route('pemilik.tempat-makan.show', $tempatMakan) }}" class="hover:text-primary transition">{{ $tempatMakan->nama }}</a>
            <span>/</span>
            <span class="text-secondary font-semibold">Edit Informasi</span>
        </div>

        <a href="{{ route('pemilik.tempat-makan.galeri.index', $tempatMakan) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-accent hover:bg-amber-200 text-secondary text-xs font-bold transition">
            <i class="fa-regular fa-images"></i> Kelola Galeri Foto ({{ $tempatMakan->fotoTempat->count() }})
        </a>
    </div>

    <!-- Banner Status Publikasi -->
    <div class="mb-6 p-4 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3
        @if($tempatMakan->isTerbit()) bg-emerald-50 border-emerald-200 text-emerald-900
        @elseif($tempatMakan->isMenungguVerifikasi()) bg-amber-50 border-amber-200 text-amber-900
        @elseif($tempatMakan->isDitolak()) bg-red-50 border-red-200 text-red-900
        @else bg-gray-100 border-gray-200 text-gray-800 @endif">
        <div class="text-xs space-y-1">
            <div class="font-bold flex items-center gap-2">
                <i class="fa-solid fa-circle-info"></i>
                <span>Status Publikasi Saat Ini: {{ $tempatMakan->statusLabel() }}</span>
            </div>
            @if($tempatMakan->isDitolak() && $tempatMakan->alasan_penolakan)
                <p><strong>Alasan Penolakan:</strong> {{ $tempatMakan->alasan_penolakan }}</p>
            @elseif($tempatMakan->isTerbit())
                <p>Tempat makan ini sudah tampil secara publik. Anda dapat memperbarui informasi atau memindahkannya kembali ke Draft.</p>
            @elseif($tempatMakan->isDraft())
                <p>Tempat makan berstatus Draft tidak ditampilkan kepada publik hingga siap diverifikasi dan disetujui admin.</p>
            @endif
        </div>

        <form action="{{ route('pemilik.tempat-makan.status', $tempatMakan) }}" method="POST" class="shrink-0">
            @csrf
            @method('PATCH')
            @if($tempatMakan->isDraft())
                <input type="hidden" name="status_publikasi" value="{{ \App\Models\TempatMakan::STATUS_MENUNGGU_VERIFIKASI }}">
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                    <i class="fa-solid fa-paper-plane mr-1"></i> Tandai Siap Verifikasi
                </button>
            @else
                <input type="hidden" name="status_publikasi" value="{{ \App\Models\TempatMakan::STATUS_DRAFT }}">
                <button type="submit"
                        @if($tempatMakan->isTerbit()) onclick="return confirm('Memindahkan ke Draft akan menyembunyikan tempat makan ini dari halaman publik. Lanjutkan?')" @endif
                        class="px-4 py-2 rounded-xl bg-gray-800 hover:bg-black text-white text-xs font-bold transition">
                    <i class="fa-solid fa-box-archive mr-1"></i> Kembalikan ke Draft
                </button>
            @endif
        </form>
    </div>

    <!-- Form Edit Utama -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm mb-8">
        <h1 class="text-2xl font-black text-secondary mb-1">Edit Tempat Makan</h1>
        <p class="text-xs text-gray-500 mb-6">Perbarui nama, deskripsi, alamat lengkap, tautan Google Maps, serta pengaturan status draft.</p>

        <form action="{{ route('pemilik.tempat-makan.update', $tempatMakan) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1.5">
                    Nama Tempat Makan <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="nama"
                       name="nama"
                       value="{{ old('nama', $tempatMakan->nama) }}"
                       required
                       minlength="3"
                       maxlength="150"
                       class="w-full px-4 py-3 rounded-2xl bg-bglight border @error('nama') border-red-400 @else border-accent @enderror text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">
                @error('nama')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1.5">
                    Deskripsi Tempat Makan
                </label>
                <textarea id="deskripsi"
                          name="deskripsi"
                          rows="4"
                          maxlength="2000"
                          class="w-full px-4 py-3 rounded-2xl bg-bglight border @error('deskripsi') border-red-400 @else border-accent @enderror text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">{{ old('deskripsi', $tempatMakan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="alamat" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1.5">
                    Alamat Lengkap <span class="text-red-500">*</span>
                </label>
                <textarea id="alamat"
                          name="alamat"
                          rows="3"
                          required
                          minlength="10"
                          maxlength="1000"
                          class="w-full px-4 py-3 rounded-2xl bg-bglight border @error('alamat') border-red-400 @else border-accent @enderror text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">{{ old('alamat', $tempatMakan->alamat) }}</textarea>
                @error('alamat')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="google_maps_url" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1.5">
                    Tautan Google Maps
                </label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="url"
                           id="google_maps_url"
                           name="google_maps_url"
                           value="{{ old('google_maps_url', $tempatMakan->google_maps_url) }}"
                           maxlength="1000"
                           placeholder="https://maps.app.goo.gl/... atau https://maps.google.com/?q=..."
                           class="flex-1 px-4 py-3 rounded-2xl bg-bglight border @error('google_maps_url') border-red-400 @else border-accent @enderror text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">
                    <button type="button"
                            onclick="testGoogleMapsUrl()"
                            class="px-4 py-3 rounded-2xl bg-accent hover:bg-amber-200 text-secondary text-xs font-bold transition shrink-0">
                        <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Cek Tautan
                    </button>
                </div>
                <p class="text-[11px] text-gray-500 mt-1">
                    Kosongkan jika belum ada tautan, atau masukkan URL valid dari Google Maps.
                </p>
                @error('google_maps_url')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            @if(! $tempatMakan->isTerbit())
                <div class="p-4 rounded-2xl bg-bglight border border-accent space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-secondary">
                        Manajemen Status Draft
                    </label>
                    @php
                        $selectedStatus = old('status_publikasi', $tempatMakan->isDraft() ? \App\Models\TempatMakan::STATUS_DRAFT : \App\Models\TempatMakan::STATUS_MENUNGGU_VERIFIKASI);
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <label class="flex items-start gap-2.5 p-3 rounded-xl bg-white border border-accent cursor-pointer">
                            <input type="radio"
                                   name="status_publikasi"
                                   value="{{ \App\Models\TempatMakan::STATUS_DRAFT }}"
                                   {{ $selectedStatus === \App\Models\TempatMakan::STATUS_DRAFT ? 'checked' : '' }}
                                   class="mt-0.5 text-primary focus:ring-primary">
                            <div>
                                <div class="font-bold text-secondary">Simpan sebagai Draft</div>
                                <div class="text-[11px] text-gray-500">Masih disiapkan, belum diajukan ke admin.</div>
                            </div>
                        </label>
                        <label class="flex items-start gap-2.5 p-3 rounded-xl bg-white border border-accent cursor-pointer">
                            <input type="radio"
                                   name="status_publikasi"
                                   value="{{ \App\Models\TempatMakan::STATUS_MENUNGGU_VERIFIKASI }}"
                                   {{ $selectedStatus === \App\Models\TempatMakan::STATUS_MENUNGGU_VERIFIKASI ? 'checked' : '' }}
                                   class="mt-0.5 text-primary focus:ring-primary">
                            <div>
                                <div class="font-bold text-secondary">Menunggu Verifikasi</div>
                                <div class="text-[11px] text-gray-500">Siap ditinjau admin untuk diterbitkan.</div>
                            </div>
                        </label>
                    </div>
                    @error('status_publikasi')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <div class="pt-4 border-t border-accent flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <a href="{{ route('pemilik.tempat-makan.show', $tempatMakan) }}"
                   class="text-center px-5 py-3 rounded-2xl border border-accent text-gray-600 hover:bg-bglight text-xs font-bold transition">
                    Kembali ke Detail
                </a>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <button type="submit"
                            name="action"
                            value="{{ \App\Models\TempatMakan::STATUS_DRAFT }}"
                            class="px-5 py-3 rounded-2xl bg-gray-100 border border-gray-200 hover:bg-gray-200 text-gray-800 text-xs font-bold transition">
                        <i class="fa-solid fa-box-archive mr-1"></i> Simpan ke Draft
                    </button>
                    <button type="submit"
                            name="action"
                            value="save"
                            class="px-6 py-3 rounded-2xl bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-md shadow-primary/20 transition">
                        <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Pratinjau Singkat Galeri Foto -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm mb-8">
        <div class="flex items-center justify-between gap-4 mb-4">
            <div>
                <h2 class="text-lg font-bold text-secondary">Galeri Foto Tempat Makan</h2>
                <p class="text-xs text-gray-500">Tambah, hapus, ubah caption, atau tentukan foto utama tempat makan.</p>
            </div>
            <a href="{{ route('pemilik.tempat-makan.galeri.index', $tempatMakan) }}"
               class="px-4 py-2 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold transition shrink-0">
                Kelola Galeri
            </a>
        </div>

        @if($tempatMakan->fotoTempat->isEmpty())
            <p class="text-xs text-gray-500 italic">Belum ada foto yang diunggah. Klik "Kelola Galeri" untuk mengunggah foto.</p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach($tempatMakan->fotoTempat->take(4) as $foto)
                    <div class="relative rounded-2xl overflow-hidden aspect-[4/3] bg-gray-100 border border-accent">
                        <img src="{{ $foto->url }}" alt="{{ $foto->caption ?: $tempatMakan->nama }}" class="w-full h-full object-cover">
                        @if($foto->is_utama)
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-600 text-white">
                                Utama
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Zona Berbahaya: Hapus Tempat Makan -->
    <div class="bg-red-50/70 rounded-3xl border border-red-200 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-red-900">Hapus Tempat Makan</h2>
            <p class="text-xs text-red-700 mt-0.5">Menghapus tempat makan akan menghapus permanen data dan seluruh file foto galerinya.</p>
        </div>
        <form action="{{ route('pemilik.tempat-makan.destroy', $tempatMakan) }}" method="POST"
              onsubmit="return confirm('Apakah Anda yakin ingin menghapus {{ addslashes($tempatMakan->nama) }} secara permanen?');">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="px-5 py-2.5 rounded-2xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition shrink-0">
                <i class="fa-solid fa-trash-can mr-1"></i> Hapus Permanen
            </button>
        </form>
    </div>

</div>

<script>
    function testGoogleMapsUrl() {
        const input = document.getElementById('google_maps_url');
        const url = (input.value || '').trim();
        if (!url) {
            alert('Silakan masukkan tautan Google Maps terlebih dahulu.');
            input.focus();
            return;
        }
        if (!/^https?:\/\//i.test(url)) {
            alert('Tautan harus diawali dengan https:// atau http://');
            input.focus();
            return;
        }
        window.open(url, '_blank', 'noopener,noreferrer');
    }
</script>
@endsection
