@props(['min', 'max'])
@php
    $teks = match (true) {
        $min === null => 'Belum ada harga',
        $min == $max => rupiah($min),
        default => rupiah($min).' sampai '.rupiah($max),
    };
@endphp
{{-- Spasi tetap, supaya "Rp" tidak terpisah dari angkanya di ujung baris --}}
{{ str_replace('Rp ', "Rp\u{00A0}", $teks) }}
