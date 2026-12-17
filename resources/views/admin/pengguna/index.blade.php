@extends('layouts.app')

@section('title', 'Kelola Pengguna – JajanYuk')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-primary hover:text-primary-dark">
        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Dashboard
    </a>

    <div class="flex flex-wrap items-center justify-between gap-3 mt-4 mb-6">
        <h1 class="text-2xl sm:text-3xl font-black text-secondary">Kelola Pengguna</h1>
        <a href="{{ route('admin.pengguna.create') }}" class="px-5 py-2.5 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-sm transition">
            <i class="fa-solid fa-plus mr-1"></i> Tambah Pemilik Toko
        </a>
    </div>

    <nav class="flex flex-wrap gap-2 mb-6" aria-label="Filter peran">
        <a href="{{ route('admin.pengguna.index') }}" @if(! $peran) aria-current="page" @endif
           class="px-4 py-2 rounded-full text-xs font-bold border transition {{ ! $peran ? 'bg-primary border-primary text-white' : 'bg-white border-accent text-secondary hover:bg-accent' }}">Semua</a>
        @foreach($namaPeran as $kode => $nama)
            <a href="{{ route('admin.pengguna.index', ['peran' => $kode]) }}" @if($peran === $kode) aria-current="page" @endif
               class="px-4 py-2 rounded-full text-xs font-bold border transition {{ $peran === $kode ? 'bg-primary border-primary text-white' : 'bg-white border-accent text-secondary hover:bg-accent' }}">{{ $nama }}</a>
        @endforeach
    </nav>

    <div class="bg-white rounded-3xl border border-accent shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-bglight text-xs uppercase tracking-wider text-secondary">
                <tr>
                    <th scope="col" class="text-left px-5 py-3">Nama</th>
                    <th scope="col" class="text-left px-5 py-3">Email</th>
                    <th scope="col" class="text-left px-5 py-3">Peran</th>
                    <th scope="col" class="text-left px-5 py-3">Tempat</th>
                    <th scope="col" class="px-5 py-3"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-accent/60">
                @forelse($pengguna as $u)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-secondary">{{ $u->name }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $u->email }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $namaPeran[$u->role] ?? $u->role }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $u->role === 'pemilik_toko' ? $u->tempat_makan_count : '-' }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            @if(! $u->isAdmin())
                                <a href="{{ route('admin.pengguna.edit', $u) }}" class="px-3 py-1.5 rounded-full bg-accent hover:bg-amber-200 text-secondary text-xs font-bold transition">Ubah<span class="sr-only"> {{ $u->name }}</span></a>
                                @if($u->id !== Auth::id())
                                    <form action="{{ route('admin.pengguna.destroy', $u) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus akun {{ e($u->name) }}? Tempat makan milik akun ini ikut terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-1 px-3 py-1.5 rounded-full bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold transition">Hapus<span class="sr-only"> {{ $u->name }}</span></button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-gray-500">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $pengguna->links() }}</div>
</div>
@endsection
