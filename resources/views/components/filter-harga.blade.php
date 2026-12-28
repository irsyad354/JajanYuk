@props(['min' => null, 'max' => null, 'batas' => 50000, 'form' => null])
{{-- Penggeser dan kolom angka mengisi nilai yang sama. Tanpa JavaScript, kolom angkanya tetap bekerja. --}}
<fieldset data-rentang {{ $attributes }}>
    <legend class="font-judul text-2xl font-extrabold">Uangmu berapa?</legend>
    <div class="butuh-js mt-2 grid grid-cols-4 gap-2">
        @foreach ([10000, 15000, 20000, 30000] as $n)
            <button type="button" class="btn btn-soft px-1" data-harga-cepat="{{ $n }}">{{ $n / 1000 }} ribu</button>
        @endforeach
    </div>
    <div class="butuh-js mt-1 px-1">
        <div class="rentang">
            <input type="range" min="0" max="{{ $batas }}" step="1000" value="0" aria-label="Geser harga paling murah">
            <input type="range" min="0" max="{{ $batas }}" step="1000" value="{{ $batas }}" aria-label="Geser harga paling mahal">
        </div>
    </div>
    <details @if($min !== null || $errors->hasAny(['min', 'max'])) open @endif>
    <summary class="inline-flex min-h-11 items-center text-sm font-semibold underline underline-offset-4">Ketik angkanya sendiri</summary>
    <div class="mt-1 grid grid-cols-2 gap-3">
        <div>
            <label for="min" class="label">Dari (Rp)</label>
            <input id="min" name="min" data-harga="min" inputmode="numeric" autocomplete="off" value="{{ $min }}" placeholder="0" @if($form) form="{{ $form }}" @endif class="input">
        </div>
        <div>
            <label for="max" class="label">Sampai (Rp)</label>
            <input id="max" name="max" data-harga="max" inputmode="numeric" autocomplete="off" value="{{ $max }}" placeholder="Bebas" @if($form) form="{{ $form }}" @endif class="input">
        </div>
    </div>
    </details>
    <div id="galat-harga" aria-live="polite">
        <x-field-error name="min" />
        <x-field-error name="max" />
    </div>
</fieldset>
