@extends('layouts.app')

@section('title', 'Dashboard Customer – JajanYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Welcome Header -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-amber-100 text-primary flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold uppercase tracking-wider mb-1">
                    Customer Terverifikasi
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-secondary">{{ $user->name }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">Email: {{ $user->email }} @if($user->no_telp) &bull; No: {{ $user->no_telp }} @endif</p>
            </div>
        </div>

        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold transition shadow-sm">
                <i class="fa-solid fa-magnifying-glass"></i> Jelajah Makanan UMS
            </a>
        </div>
    </div>

    <!-- Info Fitur Rating Customer -->
    <div class="p-4 rounded-2xl bg-accent/50 border border-amber-300 text-xs text-amber-950 mb-8 flex items-start gap-3">
        <i class="fa-solid fa-star text-primary text-base mt-0.5 shrink-0"></i>
        <div>
            <strong class="block text-secondary mb-0.5">Kelola Rating Menu Makanan Anda</strong>
            <span>Setiap akun Customer memiliki 1 rating aktif per menu. Klik bintang <strong>1–5</strong> pada riwayat di bawah untuk memperbarui rating Anda kapan saja, atau jelajahi rekomendasi kuliner pilihan untuk Anda.</span>
        </div>
    </div>

    <!-- Riwayat Rating Customer -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-secondary">Riwayat Rating Menu Saya</h2>
                <p class="text-xs text-gray-500 mt-1">Daftar rating menu kuliner yang telah Anda ulas</p>
            </div>
            <span class="text-xs font-bold px-3 py-1 rounded-full bg-accent text-secondary">
                {{ $ratings->count() }} Rating Diberikan
            </span>
        </div>

        @if($ratings->isEmpty())
            <div class="text-center py-12 text-gray-500">
                <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3 text-lg">
                    <i class="fa-regular fa-star"></i>
                </div>
                <p class="text-sm font-medium">Anda belum memberikan rating pada menu manapun.</p>
                <p class="text-xs text-gray-400 mt-1">Cari tempat makan favoritmu di sekitar UMS dan berikan rating pada menunya!</p>
                <a href="{{ route('home') }}" class="inline-block mt-4 text-xs font-bold text-primary hover:underline">
                    Lihat Tempat Makan &rarr;
                </a>
            </div>
        @else
            <div class="divide-y divide-accent/60">
                @foreach($ratings as $item)
                    <div class="py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full bg-accent text-secondary text-[10px] font-semibold">
                                    {{ $item->menu->kategori->nama ?? 'Menu' }}
                                </span>
                                <span class="text-sm font-bold text-gray-900">{{ $item->menu->nama_menu }}</span>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                Tempat Makan:
                                @if($item->menu->tempatMakan)
                                    <a href="{{ route('tempat-makan.detail', $item->menu->tempatMakan->slug) }}" class="font-semibold text-secondary hover:text-primary hover:underline">
                                        {{ $item->menu->tempatMakan->nama }}
                                    </a>
                                @else
                                    <span class="font-semibold text-secondary">-</span>
                                @endif
                                &bull; Harga: Rp {{ number_format($item->menu->harga, 0, ',', '.') }}
                                &bull; <span class="text-[11px] text-gray-400">Diperbarui {{ $item->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 shrink-0">
                            <form action="{{ route('customer.rating.store', $item->menu) }}" method="POST" class="flex items-center gap-1.5 bg-bglight px-3 py-1.5 rounded-2xl border border-accent">
                                @csrf
                                <span class="text-[11px] font-semibold text-secondary mr-1">Ubah:</span>
                                @for($star = 1; $star <= 5; $star++)
                                    <button type="submit"
                                            name="rating"
                                            value="{{ $star }}"
                                            title="Ubah ke {{ $star }} bintang"
                                            class="text-sm transition-transform hover:scale-125 focus:outline-none {{ $star <= $item->rating ? 'text-amber-500' : 'text-gray-300 hover:text-amber-400' }}">
                                        <i class="fa-solid fa-star"></i>
                                    </button>
                                @endfor
                                <span class="text-xs font-black text-secondary ml-1">{{ $item->rating }}.0</span>
                            </form>

                            <form action="{{ route('customer.rating.destroy', $item) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus rating Anda untuk {{ $item->menu->nama_menu }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold transition">
                                    <i class="fa-solid fa-trash mr-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Rekomendasi Kuliner Berdasarkan Favorit -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-secondary">Rekomendasi Kuliner Untukmu</h2>
                <p class="text-xs text-gray-500 mt-1">Menu terbit pilihan berdasarkan kategori favorit dan rating terbaik di sekitar UMS</p>
            </div>
        </div>

        @if($recommendations->isEmpty())
            <p class="text-xs text-gray-500 italic">Belum ada rekomendasi menu tambahan saat ini.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($recommendations as $rec)
                    @php
                        $avgRec = $rec->averageRating();
                        $countRec = $rec->ratingCount();
                        $recFoto = $rec->fotoUrl();
                    @endphp
                    <div class="rounded-2xl border border-accent bg-bglight p-4 flex flex-col justify-between">
                        <div>
                            @if($recFoto)
                                <div class="rounded-xl overflow-hidden aspect-[16/10] bg-white border border-accent/60 mb-3">
                                    <img src="{{ $recFoto }}" alt="{{ $rec->nama_menu }}" class="w-full h-full object-cover">
                                </div>
                            @endif
                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold bg-accent text-secondary">
                                {{ $rec->kategori->nama ?? 'Menu' }}
                            </span>
                            <h3 class="text-sm font-bold text-gray-900 mt-1.5">{{ $rec->nama_menu }}</h3>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $rec->tempatMakan->nama ?? '-' }}</p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-accent/60 flex items-center justify-between">
                            <div>
                                <div class="text-xs font-extrabold text-primary">Rp {{ number_format($rec->harga, 0, ',', '.') }}</div>
                                <div class="text-[11px] text-amber-700 font-semibold mt-0.5">
                                    <i class="fa-solid fa-star text-amber-500 mr-0.5"></i>
                                    {{ $avgRec > 0 ? number_format($avgRec, 1) . " ({$countRec})" : 'Baru' }}
                                </div>
                            </div>
                            @if($rec->tempatMakan)
                                <a href="{{ route('tempat-makan.detail', $rec->tempatMakan->slug) }}"
                                   class="px-3 py-1.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-[11px] font-bold transition">
                                    Lihat & Nilai
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
