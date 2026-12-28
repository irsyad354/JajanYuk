@php
    $user = auth()->user();
    $menuPanel = $user->isAdmin()
        ? [
            ['admin.dashboard', 'Ringkasan', 'fa-gauge', 'admin.dashboard'],
            ['admin.pengajuan.index', 'Pengajuan', 'fa-inbox', 'admin.pengajuan.*'],
            ['admin.tempat.index', 'Tempat makan', 'fa-store', 'admin.tempat.*|kelola.tempat.*'],
            ['admin.menu.index', 'Menu', 'fa-bowl-food', 'admin.menu.*|kelola.menu.*'],
            ['admin.kategori.index', 'Kategori', 'fa-tags', 'admin.kategori.*'],
            ['admin.pengguna.index', 'Pengguna', 'fa-users', 'admin.pengguna.*'],
            ['admin.rating.index', 'Rating', 'fa-star', 'admin.rating.*'],
        ]
        : [
            ['pemilik.dashboard', 'Tempat saya', 'fa-store', 'pemilik.dashboard|kelola.*'],
            ['kelola.tempat.create', 'Tambah tempat', 'fa-plus', '__none'],
        ];
    $menunggu = $user->isAdmin() ? \App\Models\Pengajuan::where('status', 'menunggu')->count() : 0;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <script>
        try { if (localStorage.getItem('sidebar') === 'tutup') document.documentElement.classList.add('menu-ringkas'); } catch (e) {}
    </script>
</head>
<body class="min-h-screen font-sans antialiased">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[70] btn btn-primary">Lewati ke isi</a>

    <header class="flex min-h-16 items-center justify-between gap-3 border-b border-line bg-white px-4 lg:hidden">
        @include('partials.logo')
        <button type="button" class="btn btn-outline butuh-js" data-laci-buka aria-controls="sidebar" aria-expanded="false">
            <i class="fa-solid fa-bars" aria-hidden="true"></i> <span>Menu</span>
            @if ($menunggu)<span class="lencana bg-accent text-ink">{{ $menunggu }}<span class="sr-only"> pengajuan menunggu</span></span>@endif
        </button>
    </header>

    <div class="panel-wrap">
        <aside id="sidebar" class="laci" aria-label="Menu panel" tabindex="-1">
            <div class="laci-atas flex min-h-16 items-center justify-between gap-2 border-b border-line px-4">
                <div class="sembunyi-ringkas">@include('partials.logo')</div>
                <button type="button" class="btn btn-ghost butuh-js max-lg:hidden! px-3" data-menu-ringkas aria-controls="sidebar" aria-expanded="true" title="Kecilkan atau lebarkan menu">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i><span class="sr-only">Kecilkan atau lebarkan menu</span>
                </button>
                <button type="button" class="btn btn-outline butuh-js lg:hidden!" data-laci-tutup>
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i> Tutup
                </button>
            </div>

            <nav class="gulir-y flex-1 space-y-1 p-3" aria-label="Menu {{ $user->isAdmin() ? 'admin' : 'pemilik toko' }}">
                @foreach ($menuPanel as [$rute, $label, $icon, $pola])
                    @php $aktif = request()->routeIs(...explode('|', $pola)); @endphp
                    <a href="{{ route($rute) }}" @class(['nav-link', 'nav-link-active' => $aktif]) @if($aktif) aria-current="page" @endif title="{{ $label }}">
                        <i class="fa-solid {{ $icon }} w-5 text-center" aria-hidden="true"></i>
                        <span class="nav-teks flex-1">{{ $label }}</span>
                        @if ($rute === 'admin.pengajuan.index' && $menunggu)
                            <span class="nav-angka lencana bg-primary text-white">{{ $menunggu }}<span class="sr-only"> menunggu</span></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="space-y-1 border-t border-line p-3">
                <p class="sembunyi-ringkas px-3 pb-1 text-sm">
                    <span class="block truncate font-semibold">{{ $user->name }}</span>
                    <span class="text-xs text-muted">{{ $user->isAdmin() ? 'Admin' : 'Pemilik toko' }}</span>
                </p>
                <a href="{{ route('home') }}" class="nav-link" title="Lihat situs"><i class="fa-solid fa-globe w-5 text-center" aria-hidden="true"></i><span class="nav-teks">Lihat situs</span></a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="nav-link w-full" title="Keluar"><i class="fa-solid fa-arrow-right-from-bracket w-5 text-center" aria-hidden="true"></i><span class="nav-teks">Keluar</span></button>
                </form>
            </div>
        </aside>

        <main id="konten" class="min-w-0 px-4 py-6 sm:px-8 sm:py-8">
            <div class="mx-auto max-w-6xl">
                <x-flash class="mb-6" />
                @hasSection('heading')
                    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                        <div>
                            @hasSection('breadcrumb')
                                <div class="mb-1 text-sm text-muted">@yield('breadcrumb')</div>
                            @endif
                            <h1 class="text-3xl leading-tight font-extrabold tracking-tight">@yield('heading')</h1>
                            @hasSection('subheading')
                                <p class="mt-1 max-w-2xl text-sm text-muted">@yield('subheading')</p>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-2">@yield('actions')</div>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    @include('partials.dialog')
</body>
</html>
