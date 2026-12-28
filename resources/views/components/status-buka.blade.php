@props(['buka'])
@if ($buka === true)
    <span {{ $attributes->class('lencana bg-success-soft text-success') }}>Buka sekarang</span>
@elseif ($buka === false)
    <span {{ $attributes->class('lencana bg-netral-soft text-netral') }}>Tutup</span>
@endif
