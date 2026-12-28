<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('kode') | JajanYuk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-cream px-4 font-sans antialiased">
    <main class="max-w-md">
        <p class="text-sm text-muted">Kode @yield('kode')</p>
        <h1 class="mt-1 text-3xl font-extrabold tracking-tight">@yield('judul')</h1>
        <p class="mt-2 text-muted">@yield('pesan')</p>
        <div class="mt-6 flex flex-wrap gap-2">
            @yield('aksi')
            <a href="/peta" class="btn btn-primary">Lihat daftar tempat makan</a>
        </div>
    </main>
</body>
</html>
