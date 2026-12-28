<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="flex min-h-screen flex-col font-sans antialiased" @if(request()->routeIs('tempat.show', 'menu.show')) data-gelembung @endif>
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[70] btn btn-primary">Lewati ke isi</a>

    @include('partials.menu-situs')

    <header class="border-b border-line bg-white">
        <div class="mx-auto flex min-h-16 max-w-7xl items-center gap-3 px-4 sm:px-6">
            <button type="button" class="btn btn-outline butuh-js px-3.5" data-menu-buka aria-controls="menu-situs" aria-expanded="false">
                <i class="fa-solid fa-bars" aria-hidden="true"></i><span class="max-sm:sr-only">Menu</span>
            </button>
            @include('partials.logo')
            @guest<a href="{{ route('auth.select-role') }}" class="btn btn-ghost ml-auto">Masuk</a>@endguest
        </div>
    </header>

    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6">
        <x-flash class="mt-4" />
    </div>

    <main id="konten" class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-line bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 text-sm sm:px-6 lg:flex-row lg:items-center lg:justify-between">
            <p class="max-w-xl text-muted">Tempat makan dalam radius 3 km dari Universitas Muhammadiyah Surakarta. Proyek mahasiswa UMS, {{ date('Y') }}.</p>
            @guest
                <p>Punya warung? <a class="tautan" href="{{ route('auth.pemilik.register') }}">Daftarkan warung Anda</a></p>
            @endguest
        </div>
    </footer>

    @include('partials.dialog')
</body>
</html>
