{{-- Satu laci untuk semua tautan situs, dibuka tombol Menu di pojok kiri atas. --}}
@php $di = fn (string $pola) => request()->routeIs($pola); @endphp
<div id="menu-situs" class="laci-situs" tabindex="-1" role="dialog" aria-label="Menu">
    <div class="flex items-center justify-between gap-2 p-3">
        @include('partials.logo')
        <button type="button" class="btn btn-outline butuh-js" data-menu-tutup><i class="fa-solid fa-xmark" aria-hidden="true"></i> Tutup</button>
    </div>
    <nav class="gulir-y flex-1 space-y-1 p-3" aria-label="Menu utama">
        <a href="{{ route('sambutan') }}" @class(['nav-link', 'nav-link-active' => $di('sambutan')]) @if($di('sambutan')) aria-current="page" @endif>Halaman awal</a>
        <a href="{{ route('home') }}" @class(['nav-link', 'nav-link-active' => $di('home')]) @if($di('home')) aria-current="page" @endif>Cari makan</a>
        @auth
            <a href="{{ auth()->user()->dashboardRoute() }}" @class(['nav-link', 'nav-link-active' => $di('customer.dashboard')]) @if($di('customer.dashboard')) aria-current="page" @endif>
                {{ auth()->user()->isAdmin() ? 'Dashboard admin' : (auth()->user()->isPemilikToko() ? 'Tempat saya' : 'Rating saya') }}
            </a>
        @else
            <a href="{{ route('auth.select-role') }}" @class(['nav-link', 'nav-link-active' => $di('auth.select-role')])>Masuk</a>
            <a href="{{ route('auth.pemilik.register') }}" @class(['nav-link', 'nav-link-active' => $di('auth.pemilik.register')])>Daftarkan warung</a>
        @endauth
    </nav>
    <div class="border-t border-line p-3">
        @auth
            <p class="px-3 pb-1 text-sm font-semibold">{{ auth()->user()->name }}</p>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link w-full">Keluar</button></form>
        @endauth
        <p class="px-3 py-2 text-xs text-muted">Proyek mahasiswa Universitas Muhammadiyah Surakarta, {{ date('Y') }}</p>
    </div>
</div>
