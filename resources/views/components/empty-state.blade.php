@props(['icon' => null, 'judul', 'h' => 'h2'])
<div {{ $attributes->class('card p-6 sm:p-8') }}>
    <{{ $h }} class="text-xl font-bold">{{ $judul }}</{{ $h }}>
    <div class="mt-1.5 max-w-xl text-sm text-muted">{{ $slot }}</div>
    @isset($aksi)
        <div class="mt-5 flex flex-wrap gap-2">{{ $aksi }}</div>
    @endisset
</div>
