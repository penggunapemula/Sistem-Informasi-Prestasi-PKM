<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#8a1218">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title>@yield('title', 'Informasi') — Kemahasiswaan UNUD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="public">
<div class="ambient" aria-hidden="true"></div>
<header class="pub-nav">
    <div class="pub-nav-in">
        <a href="{{ route('home') }}" class="pub-brand"><span class="brand-mark">UN</span><span><strong>Kemahasiswaan</strong><small>Universitas Udayana</small></span></a>
        <nav>
            <a href="{{ route('prestasi.public.index') }}" @class(['is-active' => request()->routeIs('prestasi.public.*')])>Prestasi</a>
            <a href="{{ route('pkm.public.index') }}" @class(['is-active' => request()->routeIs('pkm.public.*')])>PKM</a>
            @auth <a href="{{ route('dashboard') }}" class="btn btn-glass btn-sm">Dashboard</a>
            @elseif (config('simak.mode') === 'simak') <a href="{{ config('simak.portal_url') }}" class="btn btn-glass btn-sm">Buka SIMAK-NG</a>
            @else <a href="{{ route('login') }}" class="btn btn-glass btn-sm">Masuk</a> @endauth
        </nav>
    </div>
</header>
<main class="pub-main">@yield('content')</main>
<footer class="pub-foot">&copy; {{ now()->year }} Sistem Informasi Kemahasiswaan Universitas Udayana</footer>
</body>
</html>
