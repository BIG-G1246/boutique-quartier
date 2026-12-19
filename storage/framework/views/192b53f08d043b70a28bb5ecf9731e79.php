<?php ($actif = fn (string ...$motifs) => request()->routeIs(...$motifs) ? 'active' : ''); ?>

<div class="menu-contenu">
    <a href="<?php echo e(route('accueil')); ?>" class="marque">
        <?php echo $__env->make('partials.logo', ['taille' => 42], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <span><?php echo e(config('app.name')); ?></span>
    </a>

    <a class="btn btn-primary w-100 mb-3" href="<?php echo e(route('ventes.create')); ?>">
        <i class="bi bi-cart-plus me-2"></i><?php echo e(__('Nouvelle vente')); ?>

    </a>

    <nav class="d-flex flex-column gap-1">
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer')): ?>
            <a class="menu-lien <?php echo e($actif('dashboard')); ?>" href="<?php echo e(route('dashboard')); ?>"><i class="bi bi-speedometer2"></i><?php echo e(__('Tableau de bord')); ?></a>
        <?php endif; ?>
        <a class="menu-lien <?php echo e($actif('produits.*')); ?>" href="<?php echo e(route('produits.index')); ?>"><i class="bi bi-box-seam"></i><?php echo e(__('Produits')); ?></a>
        <a class="menu-lien <?php echo e($actif('ventes.*')); ?>" href="<?php echo e(route('ventes.index')); ?>"><i class="bi bi-cart-check"></i><?php echo e(__('Ventes')); ?></a>
        <a class="menu-lien <?php echo e($actif('clients.*')); ?>" href="<?php echo e(route('clients.index')); ?>"><i class="bi bi-people"></i><?php echo e(__('Clients')); ?></a>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer')): ?>
            <a class="menu-lien <?php echo e($actif('fournisseurs.*')); ?>" href="<?php echo e(route('fournisseurs.index')); ?>"><i class="bi bi-truck"></i><?php echo e(__('Fournisseurs')); ?></a>
            <a class="menu-lien <?php echo e($actif('rapports.*')); ?>" href="<?php echo e(route('rapports.index')); ?>"><i class="bi bi-graph-up-arrow"></i><?php echo e(__('Rapports')); ?></a>
        <?php endif; ?>
    </nav>

    <div class="mt-auto pt-3">
        <div class="mb-3"><?php echo $__env->make('partials.langue', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
        <div class="utilisateur">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-person-circle fs-4"></i>
                <div class="lh-sm">
                    <div class="fw-semibold text-white"><?php echo e(auth()->user()->name); ?></div>
                    <small><?php echo e(auth()->user()->role === 'gerant' ? __('Gérant') : __('Vendeur')); ?></small>
                </div>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i><?php echo e(__('Déconnexion')); ?></button>
            </form>
        </div>
    </div>
</div><?php /**PATH C:\dev\boutique\resources\views/partials/menu.blade.php ENDPATH**/ ?>