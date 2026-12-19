<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('titre'); ?> · <?php echo e(config('app.name')); ?></title>
    <?php echo $__env->make('partials.assets', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar d-none d-lg-flex">
        <?php echo $__env->make('partials.menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </aside>

    <div class="app-main">
        <header class="barre-mobile d-lg-none d-flex align-items-center justify-content-between px-3 py-2">
            <button class="btn btn-outline-light btn-sm" data-bs-toggle="offcanvas" data-bs-target="#menuMobile" aria-label="<?php echo e(__('Menu')); ?>">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="text-white fw-semibold d-flex align-items-center gap-2">
                <?php echo $__env->make('partials.logo', ['taille' => 30], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php echo e(config('app.name')); ?>

            </span>
            <span style="width:38px"></span>
        </header>

        <main class="contenu">
            <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->yieldContent('contenu'); ?>
        </main>

        <footer class="pied-app">
            © <?php echo e(date('Y')); ?> <?php echo e(config('app.name')); ?> · <?php echo e(__('Gestion des stocks et des crédits')); ?>

        </footer>
    </div>
</div>

<div class="offcanvas offcanvas-start offcanvas-menu d-lg-none" tabindex="-1" id="menuMobile">
    <div class="offcanvas-header justify-content-end pb-0">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
    </div>
    <div class="offcanvas-body">
        <?php echo $__env->make('partials.menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</div>

<?php echo $__env->make('partials.scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html><?php /**PATH C:\dev\boutique\resources\views/layouts/app.blade.php ENDPATH**/ ?>