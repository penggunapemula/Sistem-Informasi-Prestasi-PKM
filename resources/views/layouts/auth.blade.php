<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0a1f5c">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">
    <title>@yield('title', 'Masuk') — Kemahasiswaan UNUD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
<div class="ambient" aria-hidden="true"></div>
<div class="auth-grid">
    <aside class="auth-hero">
        <div class="auth-hero-in">
            <x-brand />
            <h2>Selamat Datang</h2>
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
                <x-brand class="auth-mini" />
                <h2>@yield('heading', 'Masuk ke akun Anda')</h2>
                <p>Sistem Informasi Kemahasiswaan Universitas Udayana</p>
            </div>
            @yield('content')
            <p class="auth-verify">Kendala masuk? Hubungi administrator Direktorat Kemahasiswaan. · <a href="https://www.unud.ac.id" target="_blank" rel="noopener noreferrer">unud.ac.id</a></p>
            <p class="auth-verify"><a href="{{ route('prestasi.public.index') }}">Lihat galeri prestasi</a> · <a href="{{ route('pkm.public.index') }}">Informasi PKM</a></p>
        </div>
    </section>
</div>
</body>
</html>
