@extends('layouts.app')

@section('title', $tempatMakan->nama . ' – JajanYuk Sekitar UMS')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Tombol Kembali -->
    <div class="mb-6">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 hover:text-primary transition">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda Rekomendasi
        </a>
    </div>

    <!-- Header Tempat Makan -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Foto Utama & Galeri -->
            <div class="lg:col-span-5 space-y-4">
                <div class="relative rounded-2xl overflow-hidden aspect-[4/3] bg-gray-100 shadow-md">
                    @php
                        $fotoUtama = $tempatMakan->fotoTempat->where('is_utama', true)->first()?->url
                            ?? $tempatMakan->fotoTempat->first()?->url
                            ?? \App\Models\TempatMakan::DEFAULT_FOTO_URL;
                    @endphp
                    <img id="main-gallery-image" src="{{ $fotoUtama }}" alt="{{ $tempatMakan->nama }}" class="w-full h-full object-cover">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-600 text-white shadow-sm">
                            <i class="fa-solid fa-check text-[10px]"></i> Terbit & Terverifikasi
                        </span>
                    </div>
                </div>

                @if($tempatMakan->fotoTempat->count() > 1)
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($tempatMakan->fotoTempat as $foto)
                            <button type="button"
                                    onclick="document.getElementById('main-gallery-image').src = this.dataset.src; document.getElementById('main-gallery-image').alt = this.dataset.alt;"
                                    data-src="{{ $foto->url }}"
                                    data-alt="{{ $foto->caption ?: 'Galeri ' . $tempatMakan->nama }}"
                                    class="rounded-xl overflow-hidden aspect-square bg-gray-100 border border-accent hover:border-primary focus:outline-none focus:ring-2 focus:ring-primary transition"
                                    title="{{ $foto->caption ?: 'Klik untuk perbesar' }}">
                                <img src="{{ $foto->url }}" alt="{{ $foto->caption ?: 'Galeri ' . $tempatMakan->nama }}" class="w-full h-full object-cover hover:scale-105 transition">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Informasi Tempat Makan -->
            <div class="lg:col-span-7 flex flex-col justify-between">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-black text-secondary leading-tight">{{ $tempatMakan->nama }}</h1>
                    <p class="text-xs text-amber-800 font-medium mt-1">
                        Dikelola oleh: <span class="font-bold">{{ $tempatMakan->user->name }}</span>
                    </p>

                    <p class="text-sm text-gray-600 mt-4 leading-relaxed">
                        {{ $tempatMakan->deskripsi ?: 'Belum ada deskripsi tempat makan.' }}
                    </p>

                    <!-- Alamat & Google Maps -->
                    <div class="mt-6 p-4 rounded-2xl bg-bglight border border-accent space-y-3">
                        <div class="flex items-start gap-3 text-xs text-gray-700">
                            <i class="fa-solid fa-location-dot text-primary text-base shrink-0 mt-0.5"></i>
                            <div>
                                <strong class="block text-secondary mb-0.5">Alamat Lokasi:</strong>
                                <span>{{ $tempatMakan->alamat }}</span>
                            </div>
                        </div>

                        @if($tempatMakan->google_maps_url)
                            <div class="pt-2 border-t border-accent/60">
                                <a href="{{ $tempatMakan->google_maps_url }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer" 
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-semibold transition shadow-sm">
                                    <i class="fa-solid fa-map-location-dot"></i> Buka Rute di Google Maps
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Jam Operasional -->
                <div class="mt-6 pt-4 border-t border-accent">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-secondary mb-3 flex items-center gap-1.5">
                        <i class="fa-regular fa-clock text-primary"></i> Jam Operasional
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                        @forelse($tempatMakan->jamBuka as $jam)
                            <div class="p-2 rounded-xl {{ $jam->is_libur ? 'bg-red-50 text-red-700 border border-red-100' : 'bg-gray-50 text-gray-700 border border-gray-100' }}">
                                <div class="font-bold">{{ $jam->hari }}</div>
                                <div class="text-[11px] mt-0.5">
                                    @if($jam->is_libur)
                                        Tutup / Libur
                                    @else
                                        {{ substr($jam->jam_buka, 0, 5) }} - {{ substr($jam->jam_tutup, 0, 5) }}
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-xs text-gray-500 italic">Jadwal belum ditambahkan.</div>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Daftar Menu & Rating -->
    <div class="mt-12">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-black text-secondary">Daftar Menu Makanan & Minuman</h2>
                <p class="text-xs text-gray-500 mt-1">Setiap menu memiliki rating mandiri dari customer yang telah mencoba</p>
            </div>
            
            <!-- Note Rating Requirement -->
            <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 max-w-md">
                <i class="fa-solid fa-info-circle text-amber-600 mr-1"></i>
                @auth
                    @if(Auth::user()->isCustomer())
                        Masuk sebagai <strong>Customer</strong>. Klik bintang <strong>1–5</strong> pada menu di bawah untuk memberi atau memperbarui rating Anda.
                    @else
                        Hanya akun <strong>Customer</strong> yang dapat memberikan rating menu makanan.
                    @endif
                @else
                    Ingin memberi rating menu? Silakan <a href="{{ route('auth.customer.login') }}" class="font-bold text-primary underline">Login sebagai Customer</a>.
                @endauth
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($tempatMakan->menu as $menu)
                @php
                    $avgRating = $menu->averageRating();
                    $ratingCount = $menu->ratingCount();
                    $fotoUrl = $menu->fotoUrl();
                    $userRating = (Auth::check() && Auth::user()->isCustomer())
                        ? $menu->ratingByUser(Auth::id())
                        : null;
                @endphp
                <div class="bg-white rounded-3xl border border-accent p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        @if($fotoUrl)
                            <div class="relative rounded-2xl overflow-hidden aspect-[16/10] bg-gray-100 mb-4 border border-accent/60">
                                <img src="{{ $fotoUrl }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                                <div class="absolute top-2.5 right-2.5">
                                    @if($menu->is_tersedia)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-600 text-white shadow-sm">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-600 text-white shadow-sm">
                                            Habis
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded-full bg-accent text-secondary">
                                        {{ $menu->kategori->nama ?? 'Menu' }}
                                    </span>
                                    @if(!$fotoUrl)
                                        @if($menu->is_tersedia)
                                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Tersedia</span>
                                        @else
                                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-red-100 text-red-700">Habis</span>
                                        @endif
                                    @endif
                                </div>
                                <h3 class="text-base font-bold text-gray-900 mt-1.5">{{ $menu->nama_menu }}</h3>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-sm font-extrabold text-primary">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <p class="text-xs text-gray-500 leading-relaxed">
                            {{ $menu->deskripsi ?: 'Menu lezat siap saji khas warung makan.' }}
                        </p>
                    </div>

                    <!-- Rating Section -->
                    <div class="mt-5 pt-3 border-t border-accent/60 space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5">
                                @if($avgRating > 0)
                                    <div class="flex items-center text-amber-500 text-xs">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= round($avgRating))
                                                <i class="fa-solid fa-star"></i>
                                            @else
                                                <i class="fa-regular fa-star text-gray-300"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="text-xs font-bold text-secondary">{{ number_format($avgRating, 1) }}</span>
                                    <span class="text-[10px] text-gray-400">({{ $ratingCount }} rating)</span>
                                @else
                                    <span class="text-xs text-gray-400 italic">Belum ada rating</span>
                                @endif
                            </div>

                            @guest
                                <a href="{{ route('auth.customer.login') }}" class="text-[11px] font-semibold text-primary hover:underline">
                                    Login untuk Rating &rarr;
                                </a>
                            @endguest
                        </div>

                        @auth
                            @if(Auth::user()->isCustomer())
                                <div class="p-3 rounded-2xl bg-bglight border border-accent/80 flex items-center justify-between gap-2">
                                    <form action="{{ route('customer.rating.store', $menu) }}" method="POST" class="flex items-center gap-1.5 flex-wrap">
                                        @csrf
                                        <span class="text-[11px] font-semibold text-secondary mr-1">
                                            {{ $userRating ? 'Rating Anda:' : 'Beri Rating:' }}
                                        </span>
                                        <div class="flex items-center gap-1" data-rating-group>
                                            @for($star = 1; $star <= 5; $star++)
                                                <button type="submit"
                                                        name="rating"
                                                        value="{{ $star }}"
                                                        title="Beri {{ $star }} bintang"
                                                        aria-label="Beri {{ $star }} bintang untuk {{ $menu->nama_menu }}"
                                                        class="text-base transition-transform hover:scale-125 focus:outline-none {{ $userRating && $star <= $userRating->rating ? 'text-amber-500' : 'text-gray-300 hover:text-amber-400' }}">
                                                    <i class="fa-solid fa-star"></i>
                                                </button>
                                            @endfor
                                        </div>
                                        @if($userRating)
                                            <span class="text-[11px] font-bold text-amber-800 ml-1">({{ $userRating->rating }}/5)</span>
                                        @endif
                                    </form>

                                    @if($userRating)
                                        <form action="{{ route('customer.rating.destroy', $userRating) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus rating saya"
                                                    class="text-[11px] font-semibold text-red-600 hover:text-red-700 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        @endauth
                    </div>

                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
