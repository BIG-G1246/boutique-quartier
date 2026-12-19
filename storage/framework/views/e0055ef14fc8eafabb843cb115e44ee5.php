

<?php $__env->startSection('titre', __('Tableau de bord')); ?>

<?php $__env->startSection('contenu'); ?>
<?php ($fcfa = fn ($n) => number_format($n, 0, ',', ' ') . ' FCFA'); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0"><?php echo e(__('Tableau de bord')); ?></h1>
        <div class="text-muted"><?php echo e(__('Mbote, :nom', ['nom' => auth()->user()->name])); ?> · <?php echo e(now()->format('d/m/Y')); ?></div>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-primary" href="<?php echo e(route('ventes.create')); ?>"><i class="bi bi-cart-plus me-1"></i><?php echo e(__('Nouvelle vente')); ?></a>
        <a class="btn btn-outline-primary" href="<?php echo e(route('produits.create')); ?>"><i class="bi bi-plus-lg me-1"></i><?php echo e(__('Ajouter un produit')); ?></a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <div class="carte p-4 h-100">
            <div class="text-muted small text-uppercase"><?php echo e(__('Ventes du jour')); ?></div>
            <div class="fs-3 fw-bold"><?php echo e($fcfa($ventesJour)); ?></div>
            <div class="text-muted small"><?php echo e(__(':count vente(s)', ['count' => $nbVentesJour])); ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="carte p-4 h-100">
            <div class="text-muted small text-uppercase"><?php echo e(__('Ventes du mois')); ?></div>
            <div class="fs-3 fw-bold"><?php echo e($fcfa($ventesMois)); ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="carte p-4 h-100">
            <div class="text-muted small text-uppercase"><?php echo e(__('Dettes à recouvrer')); ?></div>
            <div class="fs-3 fw-bold <?php echo e($dettes > 0 ? 'text-danger' : 'text-success'); ?>"><?php echo e($fcfa($dettes)); ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="carte p-4 h-100">
            <div class="text-muted small text-uppercase"><?php echo e(__('Produits en stock bas')); ?></div>
            <div class="fs-3 fw-bold <?php echo e($alertes->count() > 0 ? 'text-danger' : 'text-success'); ?>"><?php echo e($alertes->count()); ?></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-uppercase text-muted mb-3"><?php echo e(__('Ventes des 7 derniers jours')); ?></h2>
            <?php $__currentLoopData = $semaine; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="text-muted small" style="width:48px"><?php echo e($jour['label']); ?></div>
                    <div class="progress flex-grow-1" style="height:18px">
                        <div class="progress-bar" style="width: <?php echo e(round($jour['total'] / $maxSemaine * 100)); ?>%"></div>
                    </div>
                    <div class="small fw-semibold text-end" style="width:110px"><?php echo e($fcfa($jour['total'])); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-uppercase text-muted mb-3"><?php echo e(__('Alertes de stock')); ?></h2>
            <?php $__empty_1 = true; $__currentLoopData = $alertes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <a class="text-decoration-none" href="<?php echo e(route('produits.edit', $produit)); ?>"><?php echo e($produit->nom); ?></a>
                    <span class="badge text-bg-danger"><?php echo e($produit->stock); ?> / <?php echo e($produit->seuil_alerte); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-success mb-0"><i class="bi bi-check-circle me-1"></i><?php echo e(__('Aucune alerte : tous les stocks sont suffisants.')); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-uppercase text-muted mb-3"><?php echo e(__('Produits les plus vendus (ce mois)')); ?></h2>
            <?php $__empty_1 = true; $__currentLoopData = $plusVendus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $ligne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span><span class="text-muted me-2"><?php echo e($i + 1); ?>.</span><?php echo e($ligne->nom); ?></span>
                    <span class="fw-semibold"><?php echo e(__(':qte vendu(s)', ['qte' => $ligne->quantite_vendue])); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted mb-0"><?php echo e(__('Aucune vente ce mois-ci.')); ?></p>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-uppercase text-muted mb-3"><?php echo e(__('Ventes par catégorie (ce mois)')); ?></h2>
            <?php ($totalCategories = max(1, $parCategorie->sum('montant'))); ?>
            <?php $__empty_1 = true; $__currentLoopData = $parCategorie; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ligne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small">
                        <span><?php echo e(__($categories[$ligne->categorie] ?? $ligne->categorie)); ?></span>
                        <span class="fw-semibold"><?php echo e(round($ligne->montant / $totalCategories * 100)); ?> %</span>
                    </div>
                    <div class="progress" style="height:8px">
                        <div class="progress-bar bg-success" style="width: <?php echo e(round($ligne->montant / $totalCategories * 100)); ?>%"></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted mb-0"><?php echo e(__('Aucune vente ce mois-ci.')); ?></p>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="carte p-4 h-100">
            <h2 class="h6 text-uppercase text-muted mb-3"><?php echo e(__('Clients les plus endettés')); ?></h2>
            <?php $__empty_1 = true; $__currentLoopData = $endettes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <a class="text-decoration-none" href="<?php echo e(route('clients.show', $client)); ?>"><?php echo e($client->nom); ?></a>
                    <span class="fw-semibold text-danger"><?php echo e($fcfa($client->dette())); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted mb-0"><?php echo e(__('Aucune dette.')); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\boutique\resources\views/dashboard.blade.php ENDPATH**/ ?>