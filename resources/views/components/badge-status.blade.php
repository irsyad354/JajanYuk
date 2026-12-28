@props(['status'])
@php
    $kelas = [
        'draft' => 'bg-netral-soft text-netral',
        'menunggu' => 'bg-warn-soft text-warn',
        'terbit' => 'bg-success-soft text-success',
        'ditolak' => 'bg-danger-soft text-danger',
        'disembunyikan' => 'bg-netral-soft text-netral',
        'disetujui' => 'bg-success-soft text-success',
        'ditarik' => 'bg-netral-soft text-netral',
    ][$status] ?? 'bg-netral-soft text-netral';
    $label = [
        'disetujui' => 'Disetujui', 'ditarik' => 'Ditarik',
    ][$status] ?? (\App\Models\TempatMakan::STATUS_LABEL[$status] ?? ucfirst($status));
@endphp
<span {{ $attributes->class(['lencana', $kelas]) }}>
    {{ $label }}
</span>
