<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('titre'); ?> · <?php echo e(config('app.name')); ?></title>
    <?php echo $__env->make('partials.assets', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="d-flex flex-column min-vh-100">
<?php ($entree = auth()->check() ? (auth()->user()->role === 'gerant' ? route('dashboard') : route('produits.index')) : route('login')); ?>

<nav class="navbar navbar-expand-lg navbar-dark nav-public sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?php echo e(route('accueil')); ?>">
            <?php echo $__env->make('partials.logo', ['taille' => 36], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php echo e(config('app.name')); ?>

        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPublic" aria-label="<?php echo e(__('Menu')); ?>">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPublic">
            <ul class="navbar-nav ms-lg-4 me-auto">
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('accueil')); ?>#fonctions"><?php echo e(__('Fonctions')); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('accueil')); ?>#fonctionnement"><?php echo e(__('Comment ça marche')); ?></a></li>
            </ul>
            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <?php echo $__env->make('partials.langue', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php if(auth()->guard()->check()): ?>
                    <a class="btn btn-primary btn-sm px-3" href="<?php echo e($entree); ?>"><?php echo e(__("Ouvrir l'application")); ?></a>
                <?php else: ?>
                    <a class="btn btn-primary btn-sm px-3" href="<?php echo e(route('login')); ?>"><?php echo e(__('Connexion')); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <?php if(session('succes') || session('erreur')): ?>
        <div class="container pt-3"><?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    <?php endif; ?>
    <?php echo $__env->yieldContent('contenu'); ?>
</main>

<footer class="pied-public">
    <div class="bande-drapeau"></div>
    <div class="container py-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="d-flex align-items-center gap-2"><?php echo $__env->make('partials.logo', ['taille' => 28], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php echo e(config('app.name')); ?></span>
        <span class="small"><?php echo e(__('Fait au Congo-Brazzaville')); ?> · © <?php echo e(date('Y')); ?></span>
    </div>
</footer>

<?php echo $__env->make('partials.scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html><?php /**PATH C:\dev\boutique\resources\views/layouts/public.blade.php ENDPATH**/ ?>