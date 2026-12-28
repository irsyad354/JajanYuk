@extends('layouts.panel')

@section('title', 'Menu')
@section('heading', 'Menu')
@section('subheading', 'Semua menu dari semua tempat. Perubahan pada tempat yang sudah terbit langsung tayang.')

@section('content')
    <form method="GET" action="{{ route('admin.menu.baru') }}" class="card mb-6 flex flex-col gap-3 p-4 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label for="tempat" class="label">Tambah menu untuk tempat</label>
            <select id="tempat" name="tempat" required @class(['input', 'input-error' => $errors->has('tempat')])>
                <option value="">Pilih tempat</option>
                @foreach ($tempatList as $t)<option value="{{ $t->id }}">{{ $t->nama }}</option>@endforeach
            </select>
            <x-field-error name="tempat" />
        </div>
        <button class="btn btn-primary"><i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah menu</button>
    </form>

    <form method="GET" role="search" class="mb-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_13rem_10rem_auto] sm:items-end">
        <div>
            <label for="q" class="label">Cari menu atau tempat</label>
            <input id="q" name="q" type="search" value="{{ $q }}" class="input">
        </div>
        <div>
            <label for="kategori" class="label">Kategori</label>
            <select id="kategori" name="kategori" class="input">
                <option value="">Semua</option>
                @foreach ($kategoriList as $k)<option value="{{ $k->slug }}" @selected($kategori === $k->slug)>{{ $k->nama }}</option>@endforeach
            </select>
        </div>
        <div>
            <label for="stok" class="label">Stok</label>
            <select id="stok" name="stok" class="input">
                <option value="">Semua</option>
                <option value="tersedia" @selected($stok === 'tersedia')>Tersedia</option>
                <option value="habis" @selected($stok === 'habis')>Habis</option>
            </select>
        </div>
        <button class="btn btn-outline">Saring</button>
    </form>

    @if ($menuList->isEmpty())
        <x-empty-state judul="Tidak ada menu yang cocok">
            Coba kata kunci atau kategori lain.
            <x-slot:aksi><a href="{{ route('admin.menu.index') }}" class="btn btn-outline">Tampilkan semua menu</a></x-slot:aksi>
        </x-empty-state>
    @else
        <p class="mb-2 text-sm text-muted">{{ $menuList->total() }} menu</p>
        <div class="card table-wrap">
            <table class="tabel">
                <thead><tr><th>Menu</th><th>Kategori</th><th class="text-right">Harga</th><th>Stok</th><th><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($menuList as $m)
                        <tr>
                            <td>
                                <p class="font-bold">{{ $m->nama_menu }}</p>
                                <p class="text-xs text-muted">{{ $m->tempatMakan?->nama }}</p>
                            </td>
                            <td class="text-muted" data-label="Kategori">{{ $m->kategori?->nama }}</td>
                            <td class="text-right font-bold whitespace-nowrap text-primary tabular-nums" data-label="Harga">{{ rupiah($m->harga) }}</td>
                            <td data-label="Stok">
                                <span @class(['lencana', 'bg-success-soft text-success' => $m->is_tersedia, 'bg-netral-soft text-netral' => ! $m->is_tersedia])>{{ $m->is_tersedia ? 'Tersedia' : 'Habis' }}</span>
                            </td>
                            <td class="sm:text-right">
                                <div class="flex flex-wrap gap-1 sm:justify-end">
                                    <form method="POST" action="{{ route('admin.menu.stok', $m) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-ghost btn-sm">{{ $m->is_tersedia ? 'Tandai habis' : 'Tandai tersedia' }}<span class="sr-only">: {{ $m->nama_menu }}</span></button>
                                    </form>
                                    <a href="{{ route('kelola.menu.edit', [$m->tempat_makan_id, $m, 'dari' => 'admin']) }}" class="btn btn-outline btn-sm">Ubah<span class="sr-only"> {{ $m->nama_menu }}</span></a>
                                    <form method="POST" action="{{ route('kelola.menu.destroy', [$m->tempat_makan_id, $m]) }}" data-confirm="Hapus menu {{ $m->nama_menu }}? Data tidak bisa dikembalikan." data-confirm-label="Hapus menu">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="dari" value="admin">
                                        <button class="btn btn-ghost btn-sm text-danger">Hapus<span class="sr-only"> {{ $m->nama_menu }}</span></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $menuList->links() }}</div>
    @endif
@endsection
