<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#8a1218">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title>@yield('title', 'Masuk') — Kemahasiswaan UNUD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
<div class="ambient" aria-hidden="true"></div>
<div class="auth-grid">
    <aside class="auth-hero">
        <div class="auth-hero-in">
            <span class="brand-mark">UN</span>
            <h1>Satu pintu layanan kemahasiswaan.</h1>
            <p>Kelola prestasi dan PKM, jadwalkan bimbingan, serta berkonsultasi dengan dosen pembimbing — dalam satu aplikasi.</p>
            <ul>
                <li><x-icon name="trophy" /> Pengajuan prestasi dengan verifikasi bertahap</li>
                <li><x-icon name="flask" /> PKM terintegrasi: tim, proposal, dan seleksi</li>
                <li><x-icon name="chat" /> Chat dan jadwal bimbingan dengan dosen pembimbing</li>
            </ul>
        </div>
    </aside>
    <section class="auth-panel">
        <div class="auth-card glass">
            <div class="auth-card-head">
                <span class="brand-mark auth-mini">UN</span>
                <h2>@yield('heading', 'Masuk ke akun Anda')</h2>
                <p>Sistem Informasi Kemahasiswaan Universitas Udayana</p>
            </div>
            @yield('content')
            <p class="auth-verify"><a href="{{ route('prestasi.public.index') }}">Lihat galeri prestasi</a> · <a href="{{ route('pkm.public.index') }}">Informasi PKM</a></p>
        </div>
    </section>
</div>
</body>
</html>
