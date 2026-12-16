<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Informasi') — Kemahasiswaan UNUD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/pages/public.css'])
</head>
<body class="public">
<header class="pub-nav">
    <div class="pub-nav-in">
        <a href="{{ route('home') }}" class="pub-brand"><span class="brand-mark">UN</span><span><strong>Kemahasiswaan</strong><small>Universitas Udayana</small></span></a>
        <nav>
            <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')])>Beranda</a>
            @guest <a href="{{ route('login') }}" class="btn btn-gold btn-sm">Masuk</a>
            @else
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-gold btn-sm" type="submit">Keluar</button></form>
            @endguest
        </nav>
    </div>
</header>
<main class="pub-main">@yield('content')</main>
<footer class="pub-foot">&copy; {{ now()->year }} Sistem Informasi Kemahasiswaan Universitas Udayana</footer>
</body>
</html>
