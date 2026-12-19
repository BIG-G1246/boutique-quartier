

<?php $__env->startSection('titre', __('Produits')); ?>

<?php $__env->startSection('contenu'); ?>
<?php
    $icones = ['boissons' => 'bi-cup-straw', 'alimentaire' => 'bi-basket', 'hygiene' => 'bi-droplet', 'petits_articles' => 'bi-pencil', 'autres' => 'bi-grid'];
    $parametres = fn ($cat) => array_filter(['categorie' => $cat, 'q' => $recherche ?: null]);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0"><?php echo e(__('Produits en stock')); ?></h1>
        <div class="text-muted"><?php echo e(__(':count produit(s)', ['count' => $produits->count()])); ?>

            <?php if($nbAlertes > 0): ?>
                · <span class="text-danger fw-semibold"><i class="bi bi-exclamation-triangle"></i> <?php echo e(__(':count bientôt épuisé(s)', ['count' => $nbAlertes])); ?></span>
            <?php endif; ?>
        </div>
    </div>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer')): ?>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="<?php echo e(route('produits.archives')); ?>"><i class="bi bi-archive me-1"></i><?php echo e(__('Archives')); ?> (<?php echo e($nbArchives); ?>)</a>
            <a class="btn btn-primary" href="<?php echo e(route('produits.create')); ?>"><i class="bi bi-plus-lg me-1"></i><?php echo e(__('Ajouter un produit')); ?></a>
        </div>
    <?php endif; ?>
</div>

<h2 class="h6 text-uppercase text-muted mb-2"><?php echo e(__('Lolenge ya biloko') === 'Lolenge ya biloko' ? __('Catégories') : __('Catégories')); ?></h2>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <a class="cat-carte <?php echo e(! $categorie ? 'active' : ''); ?>" href="<?php echo e(route('produits.index', $parametres(null))); ?>">
            <span class="cat-icone"><i class="bi bi-shop"></i></span>
            <div class="fw-semibold"><?php echo e(__('Tous les produits')); ?></div>
            <div class="text-muted small"><?php echo e(__(':count produit(s)', ['count' => $comptes->sum()])); ?></div>
        </a>
    </div>
    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cle => $libelle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-md-4 col-xl-2">
            <a class="cat-carte <?php echo e($categorie === $cle ? 'active' : ''); ?>" href="<?php echo e(route('produits.index', $parametres($cle))); ?>">
                <span class="cat-icone"><i class="bi <?php echo e($icones[$cle] ?? 'bi-grid'); ?>"></i></span>
                <div class="fw-semibold"><?php echo e(__($libelle)); ?></div>
                <div class="text-muted small"><?php echo e(__(':count produit(s)', ['count' => $comptes[$cle] ?? 0])); ?></div>
            </a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<form method="GET" action="<?php echo e(route('produits.index')); ?>" class="row g-2 mb-3">
    <?php if($categorie): ?> <input type="hidden" name="categorie" value="<?php echo e($categorie); ?>"> <?php endif; ?>
    <div class="col-sm-8 col-md-6">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" name="q" value="<?php echo e($recherche); ?>" class="form-control" placeholder="<?php echo e(__('Rechercher un produit')); ?>">
        </div>
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-primary"><?php echo e(__('Rechercher')); ?></button>
        <?php if($recherche !== '' || $categorie): ?>
            <a class="btn btn-link" href="<?php echo e(route('produits.index')); ?>"><?php echo e(__('Effacer')); ?></a>
        <?php endif; ?>
    </div>
</form>

<div class="carte p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th></th>
                    <th><?php echo e(__('Produit')); ?></th>
                    <th><?php echo e(__('Catégorie')); ?></th>
                    <th class="text-end"><?php echo e(__('Prix')); ?></th>
                    <th class="text-end"><?php echo e(__('Stock')); ?></th>
                    <th><?php echo e(__('État')); ?></th>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer')): ?> <th class="text-end"><?php echo e(__('Actions')); ?></th> <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $produits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="width:56px">
                            <?php if($produit->photo): ?>
                                <img src="<?php echo e(asset('photos/produits/' . $produit->photo)); ?>" alt="" class="rounded" style="width:44px;height:44px;object-fit:cover">
                            <?php else: ?>
                                <span class="d-inline-flex align-items-center justify-content-center rounded bg-light text-secondary" style="width:44px;height:44px"><i class="bi <?php echo e($icones[$produit->categorie] ?? 'bi-box'); ?>"></i></span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold"><?php echo e($produit->nom); ?></td>
                        <td><?php echo e(__($categories[$produit->categorie] ?? $produit->categorie)); ?></td>
                        <td class="text-end"><?php echo e(number_format($produit->prix_vente, 0, ',', ' ')); ?> FCFA</td>
                        <td class="text-end"><?php echo e($produit->stock); ?></td>
                        <td>
                            <?php if($produit->stockBas()): ?>
                                <span class="badge text-bg-danger"><i class="bi bi-exclamation-triangle me-1"></i><?php echo e(__('Stock bas')); ?></span>
                            <?php else: ?>
                                <span class="badge text-bg-success"><?php echo e(__('En stock')); ?></span>
                            <?php endif; ?>
                        </td>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer')): ?>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('produits.edit', $produit)); ?>"><i class="bi bi-pencil"></i> <?php echo e(__('Modifier')); ?></a>
                                <form method="POST" action="<?php echo e(route('produits.archiver', $produit)); ?>" class="d-inline"
                                      data-confirm="<?php echo e(__('Archiver ce produit ? Il sera déplacé dans les archives et pourra être restauré à tout moment.')); ?>">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-outline-danger" title="<?php echo e(__('Archiver')); ?>"><i class="bi bi-archive"></i></button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4"><?php echo e(__('Aucun produit trouvé.')); ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\boutique\resources\views/produits/index.blade.php ENDPATH**/ ?>