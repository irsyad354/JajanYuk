<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#c8201f">
<title>{{ trim($__env->yieldContent('title')) ? trim($__env->yieldContent('title')).' | ' : '' }}JajanYuk, tempat makan sekitar UMS</title>
<meta name="description" content="@yield('description', 'Temukan tempat makan di sekitar UMS lengkap dengan menu, harga, jam buka, dan lokasi Google Maps.')">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<script>document.documentElement.classList.add('js');</script>
@vite(['resources/css/app.css', 'resources/js/app.js'])
