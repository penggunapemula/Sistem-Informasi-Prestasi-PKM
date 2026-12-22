<button type="button" class="org-node is-<?php echo e($tone); ?>" data-name="<?php echo e($n->name); ?>" data-info="<?php echo e(collect([$n->title, $n->description, $n->email, $n->phone])->filter()->implode("\n")); ?>">
    <?php if($n->photo): ?><img src="<?php echo e(asset('storage/'.$n->photo)); ?>" alt=""><?php endif; ?>
    <strong><?php echo e($n->name); ?></strong><span><?php echo e($n->title); ?></span>
</button>
<?php /**PATH D:\Kuliah\01. Akademik\SMT 6\PKL - DIREKTORAT KEMAHASISWAAN\Sistem-Informasi-Prestasi-PKM\resources\views/public/org-node.blade.php ENDPATH**/ ?>