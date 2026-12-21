<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#8a1218">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title><?php echo $__env->yieldContent('title', 'Informasi'); ?> — Kemahasiswaan UNUD</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="public">
<div class="ambient" aria-hidden="true"></div>
<header class="pub-nav">
    <div class="pub-nav-in">
        <a href="<?php echo e(route('home')); ?>" class="pub-brand"><span class="brand-mark">UN</span><span><strong>Kemahasiswaan</strong><small>Universitas Udayana</small></span></a>
        <nav>
            <a href="<?php echo e(route('prestasi.public.index')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('prestasi.public.*')]); ?>">Prestasi</a>
            <a href="<?php echo e(route('pkm.public.index')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('pkm.public.*')]); ?>">PKM</a>
            <?php if(auth()->guard()->check()): ?> <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-glass btn-sm">Dashboard</a>
            <?php elseif(config('simak.mode') === 'simak'): ?> <a href="<?php echo e(config('simak.portal_url')); ?>" class="btn btn-glass btn-sm">Buka SIMAK-NG</a>
            <?php else: ?> <a href="<?php echo e(route('login')); ?>" class="btn btn-glass btn-sm">Masuk</a> <?php endif; ?>
        </nav>
    </div>
</header>
<main class="pub-main"><?php echo $__env->yieldContent('content'); ?></main>
<footer class="pub-foot">&copy; <?php echo e(now()->year); ?> Sistem Informasi Kemahasiswaan Universitas Udayana</footer>
</body>
</html>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\sistem-kemahasiswaan\resources\views/layouts/public.blade.php ENDPATH**/ ?>