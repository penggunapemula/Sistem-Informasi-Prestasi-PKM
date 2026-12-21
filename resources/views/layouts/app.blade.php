<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#102d46">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Kemahasiswaan UNUD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body data-page="@yield('page', '')" @class(['is-embedded' => config('simak.embedded.enabled')])>
<div class="ambient" aria-hidden="true"></div>
<div class="shell" id="shell">
    <x-sidebar />
    <div class="sidebar-scrim" data-nav-close></div>
    <div class="main">
        <x-topbar />
        <main class="content" id="content">
            @yield('breadcrumb')
            <x-alert />
            @yield('content')
        </main>
        <footer class="app-foot"><span><strong>Kemahasiswaan UNUD</strong> — Sistem Informasi Kemahasiswaan Universitas Udayana</span><span>Copyright &copy; {{ now()->year }} All rights reserved.</span></footer>
    </div>
    <x-bottom-nav />
</div>
@stack('scripts')
</body>
</html>
