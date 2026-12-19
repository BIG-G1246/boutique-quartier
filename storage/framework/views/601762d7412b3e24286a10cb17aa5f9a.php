

<?php $__env->startSection('titre', $produit->exists ? __('Modifier un produit') : __('Ajouter un produit')); ?>

<?php $__env->startSection('contenu'); ?>
<h1 class="h3 mb-3"><?php echo e($produit->exists ? __('Modifier un produit') : __('Ajouter un produit')); ?></h1>

<form method="POST"
      action="<?php echo e($produit->exists ? route('produits.update', $produit) : route('produits.store')); ?>"
      enctype="multipart/form-data" class="carte p-4 row g-3" style="max-width: 720px;">
    <?php echo csrf_field(); ?>
    <?php if($produit->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="col-12">
        <label for="nom" class="form-label"><?php echo e(__('Nom du produit')); ?></label>
        <input type="text" id="nom" name="nom" value="<?php echo e(old('nom', $produit->nom)); ?>"
               class="form-control <?php $__errorArgs = ['nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" maxlength="100" required>
        <?php $__errorArgs = ['nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-6">
        <label for="categorie" class="form-label"><?php echo e(__('Catégorie')); ?></label>
        <select id="categorie" name="categorie" class="form-select <?php $__errorArgs = ['categorie'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
            <option value=""><?php echo e(__('— Choisir —')); ?></option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cle => $libelle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($cle); ?>" <?php if(old('categorie', $produit->categorie) === $cle): echo 'selected'; endif; ?>><?php echo e(__($libelle)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['categorie'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-6">
        <label for="prix_vente" class="form-label"><?php echo e(__('Prix de vente (FCFA)')); ?></label>
        <input type="number" id="prix_vente" name="prix_vente" min="0" step="1"
               value="<?php echo e(old('prix_vente', $produit->prix_vente)); ?>"
               class="form-control <?php $__errorArgs = ['prix_vente'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
        <?php $__errorArgs = ['prix_vente'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-6">
        <label for="stock" class="form-label"><?php echo e(__('Quantité en stock')); ?></label>
        <input type="number" id="stock" name="stock" min="0" step="1"
               value="<?php echo e(old('stock', $produit->stock)); ?>"
               class="form-control <?php $__errorArgs = ['stock'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
        <?php $__errorArgs = ['stock'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-6">
        <label for="seuil_alerte" class="form-label"><?php echo e(__("Seuil d'alerte")); ?></label>
        <input type="number" id="seuil_alerte" name="seuil_alerte" min="0" step="1"
               value="<?php echo e(old('seuil_alerte', $produit->seuil_alerte)); ?>"
               class="form-control <?php $__errorArgs = ['seuil_alerte'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
        <div class="form-text"><?php echo e(__("« Stock bas » s'affiche quand la quantité atteint ce seuil.")); ?></div>
        <?php $__errorArgs = ['seuil_alerte'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-12">
        <label for="fournisseur_id" class="form-label"><?php echo e(__('Fournisseur')); ?> <span class="text-muted small"><?php echo e(__('(facultatif)')); ?></span></label>
        <select id="fournisseur_id" name="fournisseur_id" class="form-select <?php $__errorArgs = ['fournisseur_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <option value=""><?php echo e(__('— Aucun fournisseur —')); ?></option>
            <?php $__currentLoopData = $fournisseurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($f->id); ?>" <?php if((int) old('fournisseur_id', $produit->fournisseur_id) === $f->id): echo 'selected'; endif; ?>><?php echo e($f->nom); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['fournisseur_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-12">
        <label for="photo" class="form-label"><?php echo e(__('Photo')); ?> <span class="text-muted small"><?php echo e(__('(JPG, PNG ou WebP, 2 Mo maximum)')); ?></span></label>
        <?php if($produit->photo): ?>
            <div class="mb-2">
                <img src="<?php echo e(asset('photos/produits/' . $produit->photo)); ?>" alt="" class="rounded" style="width:72px;height:72px;object-fit:cover">
                <span class="text-muted small ms-2"><?php echo e(__('Photo actuelle (en choisir une autre la remplace)')); ?></span>
            </div>
        <?php endif; ?>
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
               class="form-control <?php $__errorArgs = ['photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        <?php $__errorArgs = ['photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-12 d-flex gap-2 pt-2">
        <button class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i><?php echo e(__('Enregistrer')); ?></button>
        <a class="btn btn-outline-secondary" href="<?php echo e(route('produits.index')); ?>"><?php echo e(__('Annuler')); ?></a>
    </div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\boutique\resources\views/produits/formulaire.blade.php ENDPATH**/ ?>