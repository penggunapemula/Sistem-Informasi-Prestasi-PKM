<?php $__env->startSection('title', 'Struktur Organisasi'); ?>
<?php $__env->startSection('content'); ?>
<section class="public-page-head"><span>Organisasi</span><h1>Struktur Organisasi</h1></section>
<?php
    $render = function ($nodes) use (&$render) {
        foreach ($nodes as $node) {
            echo '<article class="org-node"><strong>'.e($node->name).'</strong><span>'.e($node->title).'</span>';
            $children = $node->subordinates()->where('is_active', true)->get();
            if ($children->isNotEmpty()) echo '<div class="org-children">'.$render($children).'</div>';
            echo '</article>';
        }
    };
?>
<div class="org-chart"><?php ($render($roots)); ?></div>
<?php if($positions->isEmpty()): ?><p class="muted">Struktur organisasi belum dipublikasikan.</p><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\sistem-kemahasiswaan\resources\views/public/organization.blade.php ENDPATH**/ ?>