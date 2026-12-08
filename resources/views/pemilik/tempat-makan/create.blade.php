@extends('layouts.app')

@section('title', 'Tambah Tempat Makan – JajanYuk')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-xs text-gray-500 mb-6">
        <a href="{{ route('pemilik.dashboard') }}" class="hover:text-primary transition">
            <i class="fa-solid fa-store mr-1"></i> Dashboard Pemilik
        </a>
        <span>/</span>
        <a href="{{ route('pemilik.tempat-makan.index') }}" class="hover:text-primary transition">Tempat Makan</a>
        <span>/</span>
        <span class="text-secondary font-semibold">Tambah Baru</span>
    </div>

    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm">
        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-black text-secondary">Daftarkan Tempat Makan</h1>
            <p class="text-xs text-gray-500 mt-1">
                Lengkapi informasi warung, alamat sekitar UMS, tautan Google Maps, dan galeri foto. Anda dapat menyimpannya sebagai Draft terlebih dahulu atau langsung menandai Siap Verifikasi.
            </p>
        </div>

        <form action="{{ route('pemilik.tempat-makan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Informasi Dasar -->
            <div class="space-y-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-secondary border-b border-accent pb-2">
                    <i class="fa-solid fa-utensils text-primary mr-1.5"></i> Informasi Dasar Tempat Makan
                </h2>

                <div>
                    <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1.5">
                        Nama Tempat Makan <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           value="{{ old('nama') }}"
                           required
                           minlength="3"
                           maxlength="150"
                           placeholder="Contoh: Warung Ayam Geprek Mas Budi UMS"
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
                              placeholder="Ceritakan menu andalan, suasana tempat, fasilitas (WiFi, parkir, lesehan), dan keunggulan warung Anda..."
                              class="w-full px-4 py-3 rounded-2xl bg-bglight border @error('deskripsi') border-red-400 @else border-accent @enderror text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Alamat & Tautan Google Maps -->
            <div class="space-y-4 pt-2">
                <h2 class="text-sm font-bold uppercase tracking-wider text-secondary border-b border-accent pb-2">
                    <i class="fa-solid fa-map-location-dot text-primary mr-1.5"></i> Alamat &amp; Tautan Google Maps
                </h2>

                <div>
                    <label for="alamat" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1.5">
                        Alamat Lengkap (Radius ~3 km Sekitar UMS) <span class="text-red-500">*</span>
                    </label>
                    <textarea id="alamat"
                              name="alamat"
                              rows="3"
                              required
                              minlength="10"
                              maxlength="1000"
                              placeholder="Contoh: Jl. Garuda Mas No. 18, Pabelan, Kartasura (200m utara Kampus 2 UMS)"
                              class="w-full px-4 py-3 rounded-2xl bg-bglight border @error('alamat') border-red-400 @else border-accent @enderror text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">{{ old('alamat') }}</textarea>
                    <p class="text-[11px] text-gray-500 mt-1">
                        Sertakan nama jalan, desa/kelurahan (Pabelan, Gonilan, Kartasura, Mendungan), dan patokan terdekat agar mudah ditemukan mahasiswa.
                    </p>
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
                               value="{{ old('google_maps_url') }}"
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
                        Gunakan tautan resmi Google Maps (domain <code>maps.google.com</code>, <code>google.com/maps</code>, atau <code>maps.app.goo.gl</code>).
                    </p>
                    @error('google_maps_url')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Upload Galeri Foto Awal -->
            <div class="space-y-4 pt-2">
                <h2 class="text-sm font-bold uppercase tracking-wider text-secondary border-b border-accent pb-2">
                    <i class="fa-regular fa-images text-primary mr-1.5"></i> Galeri Foto Tempat Makan (Opsional)
                </h2>

                <div class="p-5 rounded-2xl bg-bglight border border-dashed border-primary/50">
                    <label for="fotos" class="block text-xs font-bold text-secondary mb-2">
                        Unggah Foto Tempat Makan (Maksimal 8 foto sekaligus, JPG/JPEG/PNG/WEBP, maks. 2 MB per foto)
                    </label>
                    <input type="file"
                           id="fotos"
                           name="fotos[]"
                           multiple
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           onchange="renderFotoPreviews(this)"
                           class="block w-full text-xs text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-primary file:text-white hover:file:bg-primary-dark cursor-pointer">
                    <p class="text-[11px] text-gray-500 mt-2">
                        Foto pertama yang Anda pilih otomatis ditetapkan sebagai <strong>Foto Utama</strong> tempat makan.
                    </p>
                    @error('fotos')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                    @error('fotos.*')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    <div id="foto-preview-container" class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 hidden"></div>
                </div>
            </div>

            <!-- Pilihan Aksi & Status Awal -->
            <div class="pt-4 border-t border-accent flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <a href="{{ route('pemilik.tempat-makan.index') }}"
                   class="text-center px-5 py-3 rounded-2xl border border-accent text-gray-600 hover:bg-bglight text-xs font-bold transition">
                    Batal
                </a>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <button type="submit"
                            name="action"
                            value="{{ \App\Models\TempatMakan::STATUS_DRAFT }}"
                            class="px-6 py-3 rounded-2xl bg-gray-800 hover:bg-gray-900 text-white text-xs font-bold transition shadow-sm">
                        <i class="fa-solid fa-file-pen mr-1.5"></i> Simpan sebagai Draft
                    </button>
                    <button type="submit"
                            name="action"
                            value="{{ \App\Models\TempatMakan::STATUS_MENUNGGU_VERIFIKASI }}"
                            class="px-6 py-3 rounded-2xl bg-primary hover:bg-primary-dark text-white text-xs font-bold transition shadow-md shadow-primary/20">
                        <i class="fa-solid fa-paper-plane mr-1.5"></i> Simpan &amp; Siap Verifikasi
                    </button>
                </div>
            </div>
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

    function renderFotoPreviews(input) {
        const container = document.getElementById('foto-preview-container');
        container.innerHTML = '';

        if (!input.files || input.files.length === 0) {
            container.classList.add('hidden');
            return;
        }

        container.classList.remove('hidden');

        Array.from(input.files).slice(0, 8).forEach((file, index) => {
            const card = document.createElement('div');
            card.className = 'p-3 rounded-2xl bg-white border border-accent flex items-center gap-3';

            const img = document.createElement('img');
            img.className = 'w-16 h-16 rounded-xl object-cover bg-gray-100 shrink-0';
            img.alt = file.name;
            img.src = URL.createObjectURL(file);
            img.onload = () => URL.revokeObjectURL(img.src);

            const info = document.createElement('div');
            info.className = 'flex-1 min-w-0 space-y-1.5';

            const badge = document.createElement('div');
            badge.className = 'text-[10px] font-bold ' + (index === 0 ? 'text-emerald-700' : 'text-gray-500');
            badge.textContent = index === 0 ? '★ Akan menjadi Foto Utama' : `Foto Galeri #${index + 1}`;

            const captionInput = document.createElement('input');
            captionInput.type = 'text';
            captionInput.name = `captions[${index}]`;
            captionInput.maxLength = 255;
            captionInput.placeholder = 'Keterangan foto (opsional)...';
            captionInput.className = 'w-full px-3 py-1.5 rounded-xl bg-bglight border border-accent text-xs text-gray-800 focus:outline-none focus:ring-1 focus:ring-primary';

            info.appendChild(badge);
            info.appendChild(captionInput);
            card.appendChild(img);
            card.appendChild(info);
            container.appendChild(card);
        });
    }
</script>
@endsection
