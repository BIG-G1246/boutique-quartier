
<?php $__env->startSection('titre', '419'); ?>
<?php $__env->startSection('contenu'); ?>
<?php echo $__env->make('errors.contenu', ['code' => 419, 'titre' => __('Page expirée'), 'texte' => __('Votre session a expiré. Rechargez la page et réessayez.')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\boutique\resources\views/errors/419.blade.php ENDPATH**/ ?>