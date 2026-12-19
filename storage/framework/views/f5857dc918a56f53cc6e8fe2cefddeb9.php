<?php if(is_file(public_path('img/accueil/' . $fichier))): ?>
    <img src="<?php echo e(asset('img/accueil/' . $fichier)); ?>" alt="<?php echo e($alt); ?>" class="photo-accueil">
<?php else: ?>
    <div class="photo-accueil photo-vide"><i class="bi <?php echo e($icone); ?>"></i></div>
<?php endif; ?><?php /**PATH C:\dev\boutique\resources\views/partials/photo.blade.php ENDPATH**/ ?>