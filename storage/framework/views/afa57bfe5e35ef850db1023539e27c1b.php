<div class="btn-group btn-group-sm" role="group" aria-label="<?php echo e(__('Langue')); ?>">
    <a href="<?php echo e(route('langue', 'fr')); ?>" class="btn <?php echo e(app()->getLocale() === 'fr' ? 'btn-light' : 'btn-outline-light'); ?>">Français</a>
    <a href="<?php echo e(route('langue', 'ln')); ?>" class="btn <?php echo e(app()->getLocale() === 'ln' ? 'btn-light' : 'btn-outline-light'); ?>">Lingála</a>
</div><?php /**PATH C:\dev\boutique\resources\views/partials/langue.blade.php ENDPATH**/ ?>