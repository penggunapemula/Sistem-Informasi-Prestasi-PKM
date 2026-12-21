<?php $__env->startSection('title', 'Surat Masuk'); ?>
<?php $__env->startSection('page', 'surat-prodi'); ?>
<?php $__env->startPush('head'); ?> <?php echo app('Illuminate\Foundation\Vite')(['resources/css/pages/dashboard.css', 'resources/css/pages/surat-index.css', 'resources/css/pages/prodi.css']); ?> <?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<?php echo $__env->make('modules.surat.staff._index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\sistem-kemahasiswaan\resources\views/modules/surat/prodi/index.blade.php ENDPATH**/ ?>