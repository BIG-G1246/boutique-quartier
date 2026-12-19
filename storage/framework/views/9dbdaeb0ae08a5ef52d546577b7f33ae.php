

<?php $__env->startSection('titre', __('Connexion')); ?>

<?php $__env->startSection('contenu'); ?>
<div class="auth-fond py-5">
    <div class="container d-flex justify-content-center">
        <div class="w-100" style="max-width: 430px;">
            <div class="text-center mb-4">
                <div class="mb-3"><?php echo $__env->make('partials.logo', ['taille' => 76], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                <h1 class="h3 fw-bold"><?php echo e(config('app.name')); ?></h1>
                <p class="text-muted"><?php echo e(__('Connectez-vous pour gérer votre boutique')); ?></p>
            </div>
            <div class="carte p-4">
                <form method="POST" action="<?php echo e(url('/connexion')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="email" class="form-label"><?php echo e(__('Adresse e-mail')); ?></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>"
                                   class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required autofocus>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label"><?php echo e(__('Mot de passe')); ?></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i><?php echo e(__('Se connecter')); ?></button>
                </form>
            </div>
            <p class="text-center mt-3 mb-0">
                <a class="text-decoration-none small" href="<?php echo e(route('accueil')); ?>"><i class="bi bi-arrow-left"></i> <?php echo e(__("Retour à l'accueil")); ?></a>
            </p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\boutique\resources\views/auth/connexion.blade.php ENDPATH**/ ?>