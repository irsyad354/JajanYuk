@extends('layouts.panel')

@section('title', 'Pengguna')
@section('heading', 'Pengguna')
@section('subheading', 'Daftar pemilik toko beserta tempat yang mereka kelola, dan akun customer.')

@section('actions')
    <a href="{{ route('admin.pengguna.create', $peran === 'customer' ? ['peran' => 'customer'] : []) }}" class="btn btn-primary"><i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah akun</a>
@endsection

@section('content')
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex gap-1 rounded-xl bg-cream-deep p-1 text-sm">
            <a href="{{ route('admin.pengguna.index') }}" @class(['flex min-h-11 flex-1 items-center justify-center rounded-lg px-4 whitespace-nowrap', 'bg-accent font-bold' => $peran === 'pemilik_toko', 'text-muted' => $peran !== 'pemilik_toko'])>Pemilik toko</a>
            <a href="{{ route('admin.pengguna.index', ['peran' => 'customer']) }}" @class(['flex min-h-11 flex-1 items-center justify-center rounded-lg px-4 whitespace-nowrap', 'bg-accent font-bold' => $peran === 'customer', 'text-muted' => $peran !== 'customer'])>Customer</a>
        </div>
        <form method="GET" class="relative sm:w-64">
            @if ($peran === 'customer')<input type="hidden" name="peran" value="customer">@endif
            <i class="fa-solid fa-magnifying-glass absolute top-1/2 left-3 -translate-y-1/2 text-xs text-muted" aria-hidden="true"></i>
            <input name="q" value="{{ $q }}" type="search" aria-label="Cari nama atau email" placeholder="Cari nama atau email" class="input py-2 pl-8">
        </form>
    </div>

    @if ($penggunaList->isEmpty())
        <x-empty-state icon="fa-users" judul="Belum ada pengguna">Belum ada akun dengan peran ini.</x-empty-state>
    @else
        <div class="card table-wrap">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Nama</th><th>Terdaftar</th>
                        <th>{{ $peran === 'pemilik_toko' ? 'Tempat dikelola' : 'Rating' }}</th>
                        <th><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penggunaList as $u)
                        <tr>
                            <td>
                                <p class="font-semibold">{{ $u->name }}</p>
                                <p class="text-xs text-muted">{{ $u->email }}{{ $u->no_telp ? ', '.$u->no_telp : '' }}</p>
                            </td>
                            <td class="text-muted" data-label="Terdaftar">{{ $u->created_at->translatedFormat('j M Y') }}</td>
                            <td data-label="{{ $peran === 'pemilik_toko' ? 'Tempat' : 'Rating' }}">
                                @if ($peran === 'pemilik_toko')<div>@endif
                                @if ($peran === 'pemilik_toko')
                                    @forelse ($u->tempatMakan as $t)
                                        <a href="{{ route('kelola.tempat.edit', $t) }}" class="mb-1 flex items-center gap-2 text-sm hover:text-primary">{{ $t->nama }} <x-badge-status :status="$t->status" /></a>
                                    @empty
                                        <span class="text-muted">Belum ada</span>
                                    @endforelse
                                    </div>
                                @else
                                    <span class="tabular-nums">{{ $u->ratings_count }}</span>
                                @endif
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('admin.pengguna.edit', $u) }}" class="btn btn-outline btn-sm">Ubah<span class="sr-only"> {{ $u->name }}</span></a>
                                <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" class="inline"
                                    data-confirm="Hapus akun {{ $u->name }}? {{ $u->isPemilikToko() ? 'Tempat miliknya tidak ikut terhapus, tetapi menjadi tanpa pemilik.' : 'Semua rating darinya ikut terhapus.' }}" data-confirm-label="Hapus akun">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-ghost btn-sm text-danger">Hapus<span class="sr-only"> {{ $u->name }}</span></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $penggunaList->links() }}</div>
    @endif
@endsection
