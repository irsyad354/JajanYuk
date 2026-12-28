@props(['daftar', 'pilih' => [], 'form' => null])
<fieldset {{ $attributes }} data-geser>
    <legend class="sr-only">Kategori makanan</legend>
    <div class="kategori-baris">
    <button type="button" class="geser-tombol butuh-js left-0" data-geser-ke="-1" hidden><i class="fa-solid fa-chevron-left" aria-hidden="true"></i><span class="sr-only">Kategori sebelumnya</span></button>
    <div class="gulir-x -mx-5 gap-1! px-5 sm:-mx-6 sm:px-6">
        @foreach ($daftar as $k)
            <label class="relative">
                <input type="checkbox" name="kategori[]" value="{{ $k->slug }}" class="absolute inset-0 size-full opacity-0" @if($form) form="{{ $form }}" @endif @checked(in_array($k->slug, $pilih, true))>
                <span class="kategori"><img src="{{ $k->gambar }}" alt="" width="76" height="76"><i class="fa-solid fa-check centang text-primary" aria-hidden="true"></i> {{ $k->nama }}</span>
            </label>
        @endforeach
    </div>
    <button type="button" class="geser-tombol butuh-js right-0" data-geser-ke="1" hidden><i class="fa-solid fa-chevron-right" aria-hidden="true"></i><span class="sr-only">Kategori berikutnya</span></button>
    </div>
</fieldset>
