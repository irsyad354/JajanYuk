@php
    $isEdit = isset($menu);
    $selectedTempatId = old('tempat_makan_id', $isEdit ? $menu->tempat_makan_id : ($defaultTempatId ?? null));
    $selectedKategoriId = old('kategori_id', $isEdit ? $menu->kategori_id : null);
    $isTersedia = old('is_tersedia', $isEdit ? $menu->is_tersedia : true);
    $existingFotoUrl = $isEdit ? $menu->fotoUrl() : null;
    $existingExternalUrl = ($isEdit && $menu->foto && (str_starts_with($menu->foto, 'http://') || str_starts_with($menu->foto, 'https://')))
        ? $menu->foto
        : '';
@endphp

<div class="space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="tempat_makan_id" class="block text-xs font-bold text-secondary mb-1.5">
                Tempat Makan <span class="text-red-500">*</span>
            </label>
            <select id="tempat_makan_id"
                    name="tempat_makan_id"
                    required
                    class="w-full px-4 py-2.5 rounded-xl border border-accent bg-bglight text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">-- Pilih Tempat Makan --</option>
                @foreach($tempatMakanList as $tempat)
                    <option value="{{ $tempat->id }}" @selected((int) $selectedTempatId === $tempat->id)>
                        {{ $tempat->nama }} ({{ ucfirst(str_replace('_', ' ', $tempat->status_publikasi)) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="kategori_id" class="block text-xs font-bold text-secondary mb-1.5">
                Kategori Makanan <span class="text-red-500">*</span>
            </label>
            <select id="kategori_id"
                    name="kategori_id"
                    required
                    class="w-full px-4 py-2.5 rounded-xl border border-accent bg-bglight text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoriList as $kat)
                    <option value="{{ $kat->id }}" @selected((int) $selectedKategoriId === $kat->id)>
                        {{ $kat->nama }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="nama_menu" class="block text-xs font-bold text-secondary mb-1.5">
                Nama Menu <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   id="nama_menu"
                   name="nama_menu"
                   value="{{ old('nama_menu', $isEdit ? $menu->nama_menu : '') }}"
                   required
                   maxlength="150"
                   placeholder="Contoh: Ayam Geprek Sambal Bawang"
                   class="w-full px-4 py-2.5 rounded-xl border border-accent bg-bglight text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label for="harga" class="block text-xs font-bold text-secondary mb-1.5">
                Harga (Rp) <span class="text-red-500">*</span>
            </label>
            <input type="number"
                   id="harga"
                   name="harga"
                   value="{{ old('harga', $isEdit ? (int) $menu->harga : '') }}"
                   required
                   min="0"
                   step="any"
                   placeholder="Contoh: 13000"
                   class="w-full px-4 py-2.5 rounded-xl border border-accent bg-bglight text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
    </div>

    <div>
        <label for="deskripsi" class="block text-xs font-bold text-secondary mb-1.5">
            Deskripsi Menu
        </label>
        <textarea id="deskripsi"
                  name="deskripsi"
                  rows="3"
                  maxlength="1000"
                  placeholder="Jelaskan cita rasa, porsi, atau pelengkap menu..."
                  class="w-full px-4 py-2.5 rounded-xl border border-accent bg-bglight text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">{{ old('deskripsi', $isEdit ? $menu->deskripsi : '') }}</textarea>
    </div>

    <div class="p-4 rounded-2xl bg-bglight border border-accent space-y-4">
        <div class="text-xs font-bold text-secondary flex items-center gap-2">
            <i class="fa-regular fa-image text-primary"></i>
            <span>Foto Menu (Opsional)</span>
        </div>

        @if($existingFotoUrl)
            <div class="flex flex-col sm:flex-row sm:items-center gap-4 pb-3 border-b border-accent/60">
                <img src="{{ $existingFotoUrl }}"
                     alt="{{ $menu->nama_menu }}"
                     class="w-24 h-24 rounded-2xl object-cover border border-accent shadow-sm">
                <div class="space-y-1.5 text-xs">
                    <div class="font-semibold text-gray-700">Foto menu saat ini</div>
                    <label class="inline-flex items-center gap-2 text-red-600 cursor-pointer">
                        <input type="checkbox" name="hapus_foto" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <span>Hapus foto saat ini</span>
                    </label>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="foto" class="block text-xs font-semibold text-gray-700 mb-1">
                    Upload File Gambar (JPG, PNG, WEBP, maks 2MB)
                </label>
                <input type="file"
                       id="foto"
                       name="foto"
                       accept="image/jpeg,image/png,image/webp"
                       class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-accent file:text-secondary hover:file:bg-amber-200">
            </div>

            <div>
                <label for="foto_url" class="block text-xs font-semibold text-gray-700 mb-1">
                    Atau Gunakan Tautan URL Foto
                </label>
                <input type="url"
                       id="foto_url"
                       name="foto_url"
                       value="{{ old('foto_url', $existingExternalUrl) }}"
                       placeholder="https://images.unsplash.com/..."
                       class="w-full px-3 py-2 rounded-xl border border-accent bg-white text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3 pt-1">
        <input type="hidden" name="is_tersedia" value="0">
        <input type="checkbox"
               id="is_tersedia"
               name="is_tersedia"
               value="1"
               @checked((bool) $isTersedia)
               class="w-4 h-4 rounded border-accent text-primary focus:ring-primary">
        <label for="is_tersedia" class="text-xs font-semibold text-gray-700 cursor-pointer">
            Menu sedang tersedia (centang jika siap dipesan, hapus centang jika sedang habis)
        </label>
    </div>
</div>
