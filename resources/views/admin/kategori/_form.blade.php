@php
    $isEdit = isset($kategori);
@endphp

<div class="space-y-5">
    <div>
        <label for="nama" class="block text-xs font-bold text-secondary mb-1.5">
            Nama Kategori <span class="text-red-500">*</span>
        </label>
        <input type="text"
               id="nama"
               name="nama"
               value="{{ old('nama', $isEdit ? $kategori->nama : '') }}"
               required
               maxlength="100"
               placeholder="Contoh: Makanan Berat, Aneka Soto, Minuman Dingin"
               class="w-full px-4 py-2.5 rounded-xl border border-accent bg-bglight text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">
    </div>

    <div>
        <label for="slug" class="block text-xs font-bold text-secondary mb-1.5">
            Slug URL <span class="text-gray-400 font-normal">(opsional, dibuat otomatis jika dikosongkan)</span>
        </label>
        <input type="text"
               id="slug"
               name="slug"
               value="{{ old('slug', $isEdit ? $kategori->slug : '') }}"
               maxlength="120"
               placeholder="contoh-slug-kategori"
               class="w-full px-4 py-2.5 rounded-xl border border-accent bg-bglight text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary font-mono">
    </div>

    <div>
        <label for="icon" class="block text-xs font-bold text-secondary mb-1.5">
            Ikon Kategori (Font Awesome)
        </label>
        <select id="icon"
                name="icon"
                class="w-full px-4 py-2.5 rounded-xl border border-accent bg-bglight text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">
            @foreach($iconOptions as $iconKey => $iconLabel)
                <option value="{{ $iconKey }}" @selected(old('icon', $isEdit ? $kategori->icon : 'utensils') === $iconKey)>
                    {{ $iconLabel }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="deskripsi" class="block text-xs font-bold text-secondary mb-1.5">
            Deskripsi Singkat
        </label>
        <textarea id="deskripsi"
                  name="deskripsi"
                  rows="3"
                  maxlength="500"
                  placeholder="Jelaskan jenis makanan/minuman yang masuk ke kategori ini..."
                  class="w-full px-4 py-2.5 rounded-xl border border-accent bg-bglight text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary">{{ old('deskripsi', $isEdit ? $kategori->deskripsi : '') }}</textarea>
    </div>
</div>
