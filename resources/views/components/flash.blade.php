@php
    $gaya = [
        'success' => ['fa-circle-check', 'border-success/20 bg-success-soft text-success'],
        'error' => ['fa-circle-exclamation', 'border-danger/20 bg-danger-soft text-danger'],
        'warning' => ['fa-triangle-exclamation', 'border-warn/30 bg-warn-soft text-warn'],
        'info' => ['fa-circle-info', 'border-line bg-white text-ink'],
    ];
@endphp
@foreach ($gaya as $kunci => [$icon, $kelas])
    @if (session($kunci))
        <div data-flash role="{{ $kunci === 'error' ? 'alert' : 'status' }}" {{ $attributes->class(['flex items-start gap-3 rounded-xl border px-4 py-3 text-sm', $kelas]) }}>
            <i class="fa-solid {{ $icon }} mt-0.5" aria-hidden="true"></i>
            <p class="flex-1">{{ session($kunci) }}</p>
            <button type="button" data-dismiss class="-my-2 grid size-11 place-items-center rounded-lg hover:bg-white" aria-label="Tutup pesan"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
    @endif
@endforeach
