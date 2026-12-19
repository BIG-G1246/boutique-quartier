

<?php $__env->startSection('titre', __('Accueil')); ?>

<?php $__env->startSection('contenu'); ?>
<?php
    $entree = auth()->check()
        ? (auth()->user()->role === 'gerant' ? route('dashboard') : route('produits.index'))
        : route('login');
    $libelleEntree = auth()->check() ? __("Ouvrir l'application") : __('Se connecter');
?>


<section class="hero-nuit">
    <div class="container position-relative py-5">
        <div class="row align-items-center g-5 py-lg-4">
            <div class="col-lg-7 text-center text-lg-start">
                <span class="pastille"><span class="point"></span><?php echo e(__('Pour les boutiques de quartier du Congo-Brazzaville')); ?></span>
                <h1 class="display-4 fw-bold mt-4">
                    <?php echo e(__('Gérez votre stock, vos ventes et vos crédits')); ?>

                    <span class="accent"><?php echo e(__('en toute simplicité.')); ?></span>
                </h1>
                <p class="lead text-white-50 mt-3">
                    <?php echo e(__("Remplacez le cahier par une application simple : le stock baisse tout seul à chaque vente, les dettes de vos clients sont suivies, et vous voyez votre situation d'un coup d'œil.")); ?>

                </p>
                <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start mt-4">
                    <a class="btn btn-primary btn-lg px-4" href="<?php echo e($entree); ?>"><?php echo e($libelleEntree); ?></a>
                    <a class="btn btn-outline-light btn-lg px-4" href="#fonctions"><?php echo e(__('Découvrir les fonctions')); ?></a>
                </div>
                <div class="d-flex flex-wrap gap-3 mt-4 justify-content-center justify-content-lg-start small text-white-50">
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i><?php echo e(__('Prix en FCFA')); ?></span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i><?php echo e(__('Utilisable sur téléphone')); ?></span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i><?php echo e(__('Français et Lingála')); ?></span>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="apercu">
                    <div class="apercu-barre"><span></span><span></span><span></span></div>
                    <div class="p-3">
                        <div class="row g-2 mb-3">
                            <div class="col-6"><div class="mini"><div class="small text-muted"><?php echo e(__('Ventes du jour')); ?></div><div class="fw-bold">45 000 FCFA</div></div></div>
                            <div class="col-6"><div class="mini"><div class="small text-muted"><?php echo e(__('Dettes à recouvrer')); ?></div><div class="fw-bold text-danger">12 500 FCFA</div></div></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <span>Farine 1 kg</span><span class="badge text-bg-danger"><?php echo e(__('Stock bas')); ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <span>Riz 1 kg</span><span class="badge text-bg-success"><?php echo e(__('En stock')); ?></span>
                        </div>
                        <div class="progress mt-3" style="height:10px"><div class="progress-bar" style="width:70%"></div></div>
                        <div class="progress mt-2" style="height:10px"><div class="progress-bar bg-success" style="width:45%"></div></div>
                    </div>
                    <div class="apercu-note"><?php echo e(__("Aperçu (données d'exemple)")); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="bande-drapeau"></div>
</section>


<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-4"><?php echo e(__('Fini le cahier, place à la clarté')); ?></h2>
        <div class="row g-3">
            <div class="col-md-4"><div class="carte p-4 h-100 text-center">
                <div class="fonction-icone"><i class="bi bi-journal-check"></i></div>
                <h3 class="h5"><?php echo e(__("Plus d'oublis")); ?></h3>
                <p class="text-muted mb-0"><?php echo e(__('Chaque vente et chaque dette est enregistrée avec sa date.')); ?></p>
            </div></div>
            <div class="col-md-4"><div class="carte p-4 h-100 text-center">
                <div class="fonction-icone"><i class="bi bi-bell"></i></div>
                <h3 class="h5"><?php echo e(__('Plus de rupture surprise')); ?></h3>
                <p class="text-muted mb-0"><?php echo e(__('Une alerte vous prévient quand un produit est bientôt épuisé.')); ?></p>
            </div></div>
            <div class="col-md-4"><div class="carte p-4 h-100 text-center">
                <div class="fonction-icone"><i class="bi bi-chat-square-heart"></i></div>
                <h3 class="h5"><?php echo e(__('Plus de disputes sur les dettes')); ?></h3>
                <p class="text-muted mb-0"><?php echo e(__('Vous voyez ce que chaque client doit, paiement après paiement.')); ?></p>
            </div></div>
        </div>
    </div>
</section>


<section id="fonctions" class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center fw-bold"><?php echo e(__('Tout pour piloter votre boutique')); ?></h2>
        <p class="text-center text-muted mb-4"><?php echo e(__('Des outils simples, pensés pour le commerce de quartier.')); ?></p>
        <div class="row g-3">
            <?php $__currentLoopData = [
                ['bi-box-seam', 'Gestion du stock', 'Quantités à jour, seuil d\'alerte par produit, catégories et photos.'],
                ['bi-lightning-charge', 'Vente rapide', 'Plusieurs produits par vente, total en direct, comptant ou à crédit.'],
                ['bi-cash-coin', 'Crédits et dettes', 'Dette de chaque client, paiements partiels en espèces, MTN MoMo ou Airtel Money.'],
                ['bi-person-vcard', 'Fiche client', 'Photo, téléphone, achats du mois, dette et historique complet.'],
                ['bi-truck', 'Fournisseurs', 'Contacts, horaires d\'ouverture et produits fournis, au même endroit.'],
                ['bi-graph-up-arrow', 'Rapports et statistiques', 'Chiffre d\'affaires par période, produits les plus vendus, ventes par catégorie.'],
                ['bi-translate', 'Deux langues', 'Toute l\'application en français ou en lingala, d\'un simple clic.'],
                ['bi-shield-lock', 'Accès sécurisé', 'Connexion obligatoire, rôles gérant et vendeur, mots de passe protégés.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icone, $titre, $texte]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="carte p-4 h-100">
                        <div class="fonction-icone"><i class="bi <?php echo e($icone); ?>"></i></div>
                        <h3 class="h6 fw-bold"><?php echo e(__($titre)); ?></h3>
                        <p class="text-muted small mb-0"><?php echo e(__($texte)); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section id="fonctionnement" class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-4"><?php echo e(__('Comment ça marche')); ?></h2>
        <div class="row g-3">
            <?php $__currentLoopData = [
                ['Enregistrez vos produits', 'Ajoutez nom, prix, quantité et photo.'],
                ['Vendez', 'Choisissez les produits, comptant ou crédit.'],
                ['Suivez les dettes', 'Encaissez les paiements au fur et à mesure.'],
                ['Consultez vos rapports', "Voyez vos ventes et vos stocks en un coup d'œil."],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => [$titre, $texte]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-sm-6 col-lg-3 text-center">
                    <div class="etape-numero"><?php echo e($i + 1); ?></div>
                    <h3 class="h6 fw-bold"><?php echo e(__($titre)); ?></h3>
                    <p class="text-muted small"><?php echo e(__($texte)); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center fw-bold mb-4"><?php echo e(__('Pensé pour les boutiques de quartier')); ?></h2>
        <div class="row g-3">
            <div class="col-md-4"><?php echo $__env->make('partials.photo', ['fichier' => 'boutique.jpg', 'alt' => __('La boutique'), 'icone' => 'bi-shop'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><div class="text-center text-muted mt-2"><?php echo e(__('La boutique')); ?></div></div>
            <div class="col-md-4"><?php echo $__env->make('partials.photo', ['fichier' => 'stock.jpg', 'alt' => __('Le stock'), 'icone' => 'bi-boxes'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><div class="text-center text-muted mt-2"><?php echo e(__('Le stock')); ?></div></div>
            <div class="col-md-4"><?php echo $__env->make('partials.photo', ['fichier' => 'caisse.jpg', 'alt' => __('La caisse'), 'icone' => 'bi-cash-stack'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><div class="text-center text-muted mt-2"><?php echo e(__('La caisse')); ?></div></div>
        </div>
    </div>
</section>


<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <h2 class="h4 fw-bold mb-3"><?php echo e(__('Deux profils, des droits clairs')); ?></h2>
                <div class="carte p-4 mb-3">
                    <h3 class="h6 fw-bold"><i class="bi bi-person-gear text-primary me-2"></i><?php echo e(__('Gérant')); ?></h3>
                    <p class="text-muted mb-0"><?php echo e(__('Accès complet : produits, prix, fournisseurs, rapports et statistiques.')); ?></p>
                </div>
                <div class="carte p-4">
                    <h3 class="h6 fw-bold"><i class="bi bi-person-check text-success me-2"></i><?php echo e(__('Vendeur')); ?></h3>
                    <p class="text-muted mb-0"><?php echo e(__('Enregistre les ventes et les paiements, consulte le stock et les clients.')); ?></p>
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="h4 fw-bold mb-3"><?php echo e(__('Bon à savoir')); ?></h2>
                <div class="carte p-4">
                    <?php $__currentLoopData = [
                        'Tous les prix sont en FCFA.',
                        'Le stock ne peut jamais devenir négatif.',
                        'Un paiement ne peut pas dépasser la dette du client.',
                        'Un produit déjà vendu est archivé, jamais effacé.',
                        'Chaque vente garde le prix du jour où elle a été faite.',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="d-flex gap-2 py-2 <?php echo e(! $loop->last ? 'border-bottom' : ''); ?>">
                            <i class="bi bi-check-circle-fill text-success"></i><span><?php echo e(__($point)); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="pb-5">
    <div class="container">
        <div class="bloc-cta text-center p-5">
            <h2 class="fw-bold"><?php echo e(__('Prêt à remplacer le cahier ?')); ?></h2>
            <a class="btn btn-light btn-lg px-4 mt-3" href="<?php echo e($entree); ?>"><?php echo e($libelleEntree); ?></a>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\boutique\resources\views/accueil.blade.php ENDPATH**/ ?>