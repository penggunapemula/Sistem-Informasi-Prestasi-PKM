<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') — Kemahasiswaan UNUD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/pages/login.css'])
</head>
<body class="auth-body">
<div class="auth-grid">
    <aside class="auth-hero">
        <div class="auth-hero-in">
            <span class="brand-mark">UN</span>
            <h1>Satu pintu layanan kemahasiswaan.</h1>
            <p>Kelola kebutuhan administrasi dan akses informasi kemahasiswaan Universitas Udayana melalui satu aplikasi.</p>
            <ul>
                <li><x-icon name="mail" /> Layanan administrasi kemahasiswaan</li>
                <li><x-icon name="shield" /> Akses layanan yang terintegrasi</li>
                <li><x-icon name="trophy" /> Informasi prestasi mahasiswa</li>
            </ul>
        </div>
    </aside>
    <section class="auth-panel">
        <div class="auth-card">
            <div class="auth-card-head">
                <h2>@yield('heading', 'Masuk ke akun Anda')</h2>
                <p>Sistem Informasi Kemahasiswaan Universitas Udayana</p>
            </div>
            @yield('content')
            <p class="auth-verify"><a href="{{ route('home') }}">Kembali ke beranda</a></p>
        </div>
    </section>
</div>
</body>
</html>
