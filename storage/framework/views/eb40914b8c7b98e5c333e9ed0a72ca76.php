<?php if(session('succes')): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm">
        <?php echo e(session('succes')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if(session('erreur')): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm">
        <?php echo e(session('erreur')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?><?php /**PATH C:\dev\boutique\resources\views/partials/flash.blade.php ENDPATH**/ ?>