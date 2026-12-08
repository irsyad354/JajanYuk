@extends('layouts.app')

@section('title', 'Galeri Foto ' . $tempatMakan->nama . ' – JajanYuk')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                <a href="{{ route('pemilik.dashboard') }}" class="hover:text-primary transition">
                    <i class="fa-solid fa-store mr-1"></i> Dashboard Pemilik
                </a>
                <span>/</span>
                <a href="{{ route('pemilik.tempat-makan.show', $tempatMakan) }}" class="hover:text-primary transition">{{ $tempatMakan->nama }}</a>
                <span>/</span>
                <span class="text-secondary font-semibold">Galeri Foto</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-secondary">Galeri Foto: {{ $tempatMakan->nama }}</h1>
            <p class="text-xs text-gray-500 mt-1">
                Unggah foto suasana warung, area parkir, atau tempat duduk. Maksimal {{ $maxFotos }} foto per tempat makan.
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <span class="px-4 py-2 rounded-full bg-accent text-secondary text-xs font-bold">
                {{ $tempatMakan->fotoTempat->count() }} / {{ $maxFotos }} Foto
            </span>
            <a href="{{ route('pemilik.tempat-makan.show', $tempatMakan) }}"
               class="px-4 py-2 rounded-full border border-accent bg-white hover:bg-bglight text-secondary text-xs font-bold transition">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Form Upload Foto Baru -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm mb-8">
        <h2 class="text-lg font-bold text-secondary mb-1 flex items-center gap-2">
            <i class="fa-solid fa-cloud-arrow-up text-primary"></i>
            <span>Unggah Foto Baru</span>
        </h2>
        <p class="text-xs text-gray-500 mb-5">Format yang didukung: JPG, JPEG, PNG, WEBP (maksimal 2 MB per foto, maks. 8 foto per unggahan).</p>

        @if($tempatMakan->fotoTempat->count() >= $maxFotos)
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                Galeri sudah mencapai batas maksimal ({{ $maxFotos }} foto). Hapus salah satu foto terlebih dahulu untuk mengunggah foto baru.
            </div>
        @else
            <form action="{{ route('pemilik.tempat-makan.galeri.store', $tempatMakan) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="fotos" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1.5">
                            Pilih File Foto <span class="text-red-500">*</span>
                        </label>
                        <input type="file"
                               id="fotos"
                               name="fotos[]"
                               multiple
                               required
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                               onchange="previewUploadFiles(this)"
                               class="block w-full text-xs text-gray-600 p-2.5 rounded-2xl bg-bglight border @error('fotos') border-red-400 @else border-accent @enderror file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-primary file:text-white hover:file:bg-primary-dark cursor-pointer">
                        @error('fotos')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                        @error('fotos.*')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="caption" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1.5">
                            Keterangan / Caption (Opsional)
                        </label>
                        <input type="text"
                               id="caption"
                               name="caption"
                               value="{{ old('caption') }}"
                               maxlength="255"
                               placeholder="Contoh: Area makan indoor ber-AC"
                               class="w-full px-4 py-3 rounded-2xl bg-bglight border @error('caption') border-red-400 @else border-accent @enderror text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">
                        @error('caption')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div id="galeri-upload-preview" class="grid grid-cols-3 sm:grid-cols-6 gap-3 hidden"></div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                    <label class="inline-flex items-center gap-2 text-xs text-gray-700 cursor-pointer">
                        <input type="checkbox"
                               name="is_utama"
                               value="1"
                               {{ old('is_utama') ? 'checked' : '' }}
                               class="rounded border-accent text-primary focus:ring-primary">
                        <span>Jadikan foto pertama yang diunggah sebagai <strong>Foto Utama</strong></span>
                    </label>

                    <button type="submit"
                            class="px-6 py-3 rounded-2xl bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-md shadow-primary/20 transition">
                        <i class="fa-solid fa-upload mr-1.5"></i> Unggah ke Galeri
                    </button>
                </div>
            </form>
        @endif
    </div>

    <!-- Daftar Foto Galeri -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg font-bold text-secondary">Daftar Foto Galeri</h2>
                <p class="text-xs text-gray-500">Foto Utama ditampilkan sebagai sampul di halaman beranda dan detail tempat makan.</p>
            </div>
        </div>

        @if($tempatMakan->fotoTempat->isEmpty())
            <div class="text-center py-12 text-gray-500">
                <div class="w-14 h-14 rounded-2xl bg-accent/60 text-secondary flex items-center justify-center mx-auto mb-3 text-xl">
                    <i class="fa-regular fa-images"></i>
                </div>
                <p class="text-sm font-semibold text-secondary">Belum ada foto dalam galeri tempat makan ini.</p>
                <p class="text-xs text-gray-400 mt-1">Gunakan form di atas untuk mengunggah foto pertama.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($tempatMakan->fotoTempat as $foto)
                    <div class="rounded-3xl border {{ $foto->is_utama ? 'border-primary ring-2 ring-primary/20' : 'border-accent' }} bg-bglight/40 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="relative aspect-[16/10] bg-gray-100">
                                <img src="{{ $foto->url }}" alt="{{ $foto->caption ?: $tempatMakan->nama }}" class="w-full h-full object-cover">
                                @if($foto->is_utama)
                                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-600 text-white shadow-sm">
                                        <i class="fa-solid fa-star mr-1"></i> Foto Utama
                                    </span>
                                @endif
                            </div>

                            <!-- Form Edit Caption -->
                            <form action="{{ route('pemilik.tempat-makan.galeri.update', [$tempatMakan, $foto]) }}" method="POST" class="p-4 space-y-2">
                                @csrf
                                @method('PATCH')
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-secondary">
                                    Keterangan Foto
                                </label>
                                <div class="flex gap-2">
                                    <input type="text"
                                           name="caption"
                                           value="{{ $foto->caption }}"
                                           maxlength="255"
                                           placeholder="Tambahkan keterangan foto..."
                                           class="flex-1 px-3 py-2 rounded-xl bg-white border border-accent text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">
                                    <button type="submit"
                                            class="px-3 py-2 rounded-xl bg-accent hover:bg-amber-200 text-secondary text-xs font-bold transition shrink-0">
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Action Set Utama & Hapus -->
                        <div class="px-4 pb-4 pt-2 border-t border-accent/60 flex items-center justify-between gap-2">
                            @if(! $foto->is_utama)
                                <form action="{{ route('pemilik.tempat-makan.galeri.utama', [$tempatMakan, $foto]) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="w-full py-2 rounded-xl bg-white border border-accent hover:border-primary text-secondary text-xs font-semibold transition">
                                        <i class="fa-regular fa-star text-primary mr-1"></i> Jadikan Utama
                                    </button>
                                </form>
                            @else
                                <span class="text-[11px] font-semibold text-emerald-700 flex-1">
                                    <i class="fa-solid fa-circle-check mr-1"></i> Sedang dipakai sebagai sampul
                                </span>
                            @endif

                            <form action="{{ route('pemilik.tempat-makan.galeri.destroy', [$tempatMakan, $foto]) }}" method="POST"
                                  onsubmit="return confirm('Hapus foto ini dari galeri?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-2 rounded-xl border border-red-200 bg-white text-red-600 hover:bg-red-50 text-xs font-semibold transition"
                                        title="Hapus foto">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

<script>
    function previewUploadFiles(input) {
        const container = document.getElementById('galeri-upload-preview');
        container.innerHTML = '';

        if (!input.files || input.files.length === 0) {
            container.classList.add('hidden');
            return;
        }

        container.classList.remove('hidden');

        Array.from(input.files).slice(0, 8).forEach((file) => {
            const box = document.createElement('div');
            box.className = 'rounded-xl overflow-hidden aspect-square bg-gray-100 border border-accent';
            const img = document.createElement('img');
            img.className = 'w-full h-full object-cover';
            img.alt = file.name;
            img.src = URL.createObjectURL(file);
            img.onload = () => URL.revokeObjectURL(img.src);
            box.appendChild(img);
            container.appendChild(box);
        });
    }
</script>
@endsection
