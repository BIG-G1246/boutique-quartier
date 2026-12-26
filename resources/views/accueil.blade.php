@extends('layouts.public')

@section('titre', __('Gérer son stock, ses ventes et ses crédits'))

@section('contenu')
@php
    $entree = auth()->check()
        ? (auth()->user()->role === 'gerant' ? route('dashboard') : route('produits.index'))
        : route('login');
    $libelleEntree = auth()->check() ? __("Ouvrir l'application") : __('Se connecter');
@endphp

{{-- Haut de page : le ticket sort de l'imprimante --}}
<section class="vitrine">
    {{-- x, y : place ; t : taille ; dx, dy : mouvement ; depart : le moment où le cercle apparaît --}}
    <div class="cercles" aria-hidden="true">
        <span style="--x: 88%; --y: -12%; --t: clamp(170px, 24vw, 340px); --dx: -70px; --dy: 60px; --depart: .5s; --duree: 11s; --fond: var(--nuit-600); --o: .38"></span>
        <span style="--x: -7%; --y: 66%; --t: clamp(150px, 20vw, 290px); --dx: 80px; --dy: -50px; --depart: 1s; --duree: 13s; --c: var(--nuit-300); --trait: 2px; --o: .5"></span>
        <span class="onde" style="--x: 53%; --y: 9%; --t: 26px; --dx: 60px; --dy: 40px; --depart: 2s; --duree: 8s; --c: var(--azur-vif); --fond: var(--azur-vif)"></span>
        <span style="--x: 47%; --y: 80%; --t: clamp(70px, 8vw, 116px); --dx: 60px; --dy: -46px; --depart: 2.5s; --duree: 9s; --c: var(--azur-vif); --trait: 3px; --o: .75"></span>
        <span class="onde" style="--x: 93%; --y: 72%; --t: 18px; --dx: -50px; --dy: -60px; --depart: 3s; --duree: 7s; --c: var(--nuit-100); --fond: var(--nuit-100)"></span>
        <span style="--x: 24%; --y: 5%; --t: 44px; --dx: -70px; --dy: 24px; --depart: 4s; --duree: 10s; --fond: var(--nuit-600); --o: .7"></span>
    </div>
    <div class="container py-5">
        <div class="row align-items-center g-5 py-lg-4">
            <div class="col-lg-7">
                <h1>{{ __('Gérez votre stock, vos ventes et vos crédits') }} {{ __('en toute simplicité.') }}</h1>
                <p class="lead mt-4">{{ __("Remplacez le cahier par une application simple : le stock baisse tout seul à chaque vente, les dettes de vos clients sont suivies, et vous voyez votre situation d'un coup d'œil.") }}</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a class="btn btn-vendre btn-lg" href="{{ $entree }}">{{ $libelleEntree }}</a>
                    <a class="btn btn-clair btn-lg" href="#fonctions">{{ __('Découvrir les fonctions') }}</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="imprimante" role="img" aria-label="{{ __('Exemple de ticket de vente') }}">
                    <div class="fente"></div>
                    <div class="sortie">
                        <div class="papier">
                            <div class="text-center mb-3">
                                <img src="{{ asset('img/logo.png') }}" alt="" width="104" height="104">
                                <div class="small text-muted">{{ __('Exemple de ticket') }}</div>
                            </div>
                            @foreach ([['2 × Riz 1 kg', '2 000'], ['1 × Huile 1 L', '1 800'], ['4 × Pain', '300']] as [$nom, $prix])
                                <div class="rang"><span>{{ $nom }}</span><span>{{ $prix }}</span></div>
                            @endforeach
                            <div class="rang total"><span>{{ __('Total') }}</span><span>4 100 FCFA</span></div>
                            <div class="text-center mt-3">{{ __('Merci et à bientôt !') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- L'étagère --}}
<div class="etagere" aria-hidden="true">
    <div class="defile">
        @foreach ([1, 2] as $tour)
            @foreach ([['riz-1-kg', 'Riz 1 kg', '1 000'], ['huile-1-l', 'Huile 1 L', '1 800'], ['pain', 'Pain', '75'], ['boisson-gazeuse-50-cl', 'Boisson', '500'], ['sucre-1-kg', 'Sucre 1 kg', '1 200'],
                ['sardines-125-g', 'Sardines', '400'], ['savon-de-menage', 'Savon', '300'], ['cahier-100-pages', 'Cahier', '500'], ['biscuits', 'Biscuits', '100'], ['eau-minerale-15-l', 'Eau 1,5 L', '500']] as [$photo, $nom, $prix])
                <figure><img src="{{ asset("img/accueil/{$photo}.jpg") }}" alt="" width="168" height="168"><figcaption><span>{{ $nom }}</span><span>{{ $prix }} F</span></figcaption></figure>
            @endforeach
        @endforeach
    </div>
</div>

{{-- Le cahier et l'application --}}
<section class="partie pb-0">
    <div class="container">
        <h2 class="mb-5" style="max-width: 18ch">{{ __('Le même travail, sans le cahier') }}</h2>
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6 apparait">
                <div class="cahier h-100">
                    <h3>{{ __('Avec le cahier') }}</h3>
                    @foreach (['On compte le stock à la main, produit par produit.', 'On relit des pages pour retrouver une dette.', 'Une page perdue, et le compte est faux.', 'On voit les ventes, mais pas ce que l\'on gagne.', 'On ne sait pas qui a fait quoi.'] as $phrase)
                        <p>{{ __($phrase) }}</p>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6 apparait">
                <div class="avec h-100">
                    <h3>{{ __("Avec l'application") }}</h3>
                    @foreach (['Le stock baisse tout seul à chaque vente.', 'La dette de chaque client est toujours à jour.', 'Tout est enregistré, même après une coupure.', 'Le bénéfice du mois est calculé pour vous.', 'Chaque vente porte le nom de la personne.'] as $phrase)
                        <p><i class="bi bi-check-lg"></i>{{ __($phrase) }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Fonctions --}}
<section id="fonctions" class="partie">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <h2 class="sticky-lg-top" style="top: 110px; z-index: 0">{{ __('Fini le cahier, place à la clarté') }}</h2>
            </div>
            <div class="col-lg-8">
                <div class="row gx-5">
                    @foreach ([
                        ['bi-box-seam', 'Gestion du stock', 'Quantités à jour, historique des entrées et sorties, alerte quand un produit est bientôt épuisé.'],
                        ['bi-cart-plus', 'Vente rapide', 'Touchez les produits, le total se calcule tout seul, comptant ou à crédit.'],
                        ['bi-receipt', 'Ticket de vente', 'Un ticket à imprimer après chaque vente, avec le nom de votre boutique.'],
                        ['bi-cash-coin', 'Crédits et dettes', 'Dette de chaque client, paiements partiels en espèces, MTN MoMo ou Airtel Money.'],
                        ['bi-graph-up', 'Bénéfice et rapports', 'Ce que vous gagnez vraiment, par mois et par produit.'],
                        ['bi-cash-stack', 'Caisse du jour', "Le soir, comptez l'argent : l'application vous dit s'il en manque."],
                        ['bi-people', 'Équipe', 'Un compte par personne, que vous ouvrez et fermez vous-même.'],
                        ['bi-wifi-off', 'Marche sans Internet', 'La vente continue pendant une coupure, puis part toute seule au retour du réseau.'],
                        ['bi-truck', 'Fournisseurs', "Contacts, horaires d'ouverture et produits fournis, au même endroit."],
                        ['bi-translate', 'Deux langues', "Toute l'application en français ou en lingala, d'un simple clic."],
                    ] as [$icone, $titre, $texte])
                        <div class="col-md-6"><div class="atout apparait">
                            <i class="bi {{ $icone }}"></i>
                            <div><h3>{{ __($titre) }}</h3><p class="text-muted mb-0">{{ __($texte) }}</p></div>
                        </div></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Aperçu : de vraies captures de l'application --}}
<section id="apercu" class="partie apercu">
    <div class="container">
        <h2 class="mb-4">{{ __("Regardez l'application") }}</h2>
        @php($ecrans = [
            ['tableau-de-bord', 'Tableau de bord', 'Les ventes du jour, le bénéfice, les dettes et les produits à racheter.'],
            ['vente', 'Vente', 'Touchez les photos, le panier se remplit et le total se calcule.'],
            ['caisse', 'Caisse', "L'argent attendu, l'argent compté et l'écart."],
            ['rapports', 'Rapports', 'Une période, tous vos chiffres, à imprimer ou à ouvrir dans Excel.'],
        ])
        <div class="nav filtres mb-4" role="tablist">
            @foreach ($ecrans as $i => [$cle, $titre])
                <button type="button" class="filtre {{ $i === 0 ? 'active' : '' }}" role="tab" id="onglet-{{ $cle }}" data-bs-toggle="tab" data-bs-target="#ecran-{{ $cle }}" aria-controls="ecran-{{ $cle }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ __($titre) }}</button>
            @endforeach
        </div>
        <div class="tab-content">
            @foreach ($ecrans as $i => [$cle, $titre, $texte])
                <div class="tab-pane fade {{ $i === 0 ? 'show active' : '' }}" id="ecran-{{ $cle }}" role="tabpanel" aria-labelledby="onglet-{{ $cle }}" tabindex="0">
                    <p class="mb-3">{{ __($texte) }}</p>
                    <img class="ecran" src="{{ asset("img/accueil/ecran-{$cle}.jpg") }}" width="1400" height="875" loading="lazy" alt="{{ __($titre) }}">
                </div>
            @endforeach
        </div>
        <p class="small mt-3 mb-0">{{ __("Les chiffres affichés sont des exemples.") }}</p>
    </div>
</section>

{{-- Comment ça marche --}}
<section id="fonctionnement" class="partie bg-white">
    <div class="container">
        <h2 class="mb-5">{{ __('Comment ça marche') }}</h2>
        <div class="row g-4">
            @foreach ([
                ['Enregistrez vos produits', 'Ajoutez nom, prix, quantité et photo.'],
                ['Vendez', 'Choisissez les produits, comptant ou crédit.'],
                ['Suivez les dettes', 'Encaissez les paiements au fur et à mesure.'],
                ['Consultez vos rapports', "Voyez vos ventes et vos stocks en un coup d'œil."],
            ] as $i => [$titre, $texte])
                <div class="col-sm-6 col-lg-3 apparait">
                    <div class="etape-numero">{{ $i + 1 }}</div>
                    <h3 class="h5 fw-bold">{{ __($titre) }}</h3>
                    <p class="text-muted">{{ __($texte) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Application pour téléphone --}}
<section id="telephone" class="partie">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 order-lg-2 text-center apparait">
                <img class="telephone" src="{{ asset('img/accueil/ecran-telephone.jpg') }}" width="390" height="844" loading="lazy" alt="{{ __("L'application Android, page de vente") }}">
            </div>
            <div class="col-lg-7 apparait">
                <h2 class="mb-4">{{ __('La boutique dans votre poche') }}</h2>
                <p class="lead">{{ __("Une application Android pour vendre, donner le ticket et suivre les dettes, même quand le réseau est coupé.") }}</p>
                <ol class="pas-a-pas">
                    <li>{{ __("Téléchargez l'application sur votre téléphone Android.") }}</li>
                    <li>{{ __("Ouvrez le fichier et acceptez l'installation.") }}</li>
                    <li>{{ __("Écrivez l'adresse de la boutique, puis votre e-mail et votre mot de passe.") }}</li>
                </ol>
                <a class="btn btn-primary btn-lg mt-3" href="{{ config('boutique.apk') }}" rel="noopener"><i class="bi bi-android2 me-2"></i>{{ __("Télécharger pour Android") }}</a>
                <h3 class="h5 mt-5 mb-2">{{ __('Ou sur le PC de la boutique') }}</h3>
                <p class="mb-3">{{ __("Un seul fichier à installer sur Windows 10 ou 11. La boutique marche ensuite sans Internet.") }}</p>
                <a class="btn btn-outline-primary btn-lg" href="{{ config('boutique.setup') }}" rel="noopener"><i class="bi bi-windows me-2"></i>{{ __('Télécharger pour Windows') }}</a>
                <p class="text-muted mt-3 mb-0">{{ __("Sur iPhone et sur Mac, ouvrez ce site dans le navigateur : il s'utilise sans rien installer.") }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Profils et bon à savoir --}}
<section class="partie bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 apparait">
                <h2 class="mb-4">{{ __('Deux profils, des droits clairs') }}</h2>
                <div class="atout"><i class="bi bi-person-gear"></i><div><h3>{{ __('Gérant') }}</h3><p class="text-muted mb-0">{{ __('Accès complet : produits, prix, caisse, équipe, fournisseurs et rapports.') }}</p></div></div>
                <div class="atout"><i class="bi bi-person-check"></i><div><h3>{{ __('Vendeur') }}</h3><p class="text-muted mb-0">{{ __('Enregistre les ventes et les paiements, consulte le stock et les clients.') }}</p></div></div>
            </div>
            <div class="col-lg-6 apparait">
                <h2 class="mb-4">{{ __('Bon à savoir') }}</h2>
                @foreach ([
                    'Tous les prix sont en FCFA.',
                    'Le stock ne peut jamais devenir négatif.',
                    'Un paiement ne peut pas dépasser la dette du client.',
                    "Une vente annulée reste visible, avec le motif et le nom.",
                    'Un produit déjà vendu est archivé, jamais effacé.',
                    'Chaque vente garde le prix du jour où elle a été faite.',
                ] as $point)
                    <div class="ligne-liste justify-content-start"><i class="bi bi-check-lg text-success"></i><span>{{ __($point) }}</span></div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Questions --}}
<section id="questions" class="partie">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4"><h2>{{ __('Questions fréquentes') }}</h2></div>
            <div class="col-lg-8">
                @foreach ([
                    ['Faut-il Internet pour vendre ?', "Non. Sur l'ordinateur de la boutique, tout marche sans Internet. Sur un téléphone, la vente est gardée puis envoyée au retour du réseau."],
                    ['Comment obtenir un compte ?', "C'est le gérant qui crée les comptes, dans la page « Équipe ». Il peut aussi donner un nouveau mot de passe."],
                    ['Le vendeur voit-il mon bénéfice ?', "Non. Le bénéfice, les prix d'achat, la caisse et les rapports sont réservés au gérant."],
                    ['Que faire en cas d\'erreur sur une vente ?', 'Le gérant annule la vente et écrit le motif. Les produits reviennent en stock et les chiffres se corrigent.'],
                    ['Quels paiements puis-je noter ?', "Espèces, MTN MoMo et Airtel Money. L'application note le paiement, elle ne prend pas l'argent sur le compte du client."],
                    ['Puis-je imprimer un ticket ?', "Oui, après chaque vente, sur une imprimante de caisse ou une imprimante normale. Sur le téléphone, le ticket se partage aussi par WhatsApp."],
                    ['Mes chiffres sont-ils protégés ?', 'Chaque personne a son mot de passe, enregistré sous une forme illisible. Un compte fermé perd l\'accès tout de suite.'],
                ] as [$question, $reponse])
                    <details class="question"><summary>{{ __($question) }}<i class="bi bi-plus-lg"></i></summary><p>{{ __($reponse) }}</p></details>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Contact : ce que le gérant a écrit dans « Ma boutique » --}}
@php($chiffresTel = preg_replace('/[^0-9+]/', '', (string) config('boutique.telephone')))
@if (config('boutique.adresse') || config('boutique.telephone') || config('boutique.horaires'))
<section id="contact" class="pb-5">
    <div class="container">
        <div class="contact apparait">
            <h2 class="h3 fw-bold mb-4">{{ __('Trouver la boutique') }}</h2>
            <div class="row g-4">
                @if (config('boutique.adresse')) <div class="col-md"><i class="bi bi-geo-alt"></i><div><small>{{ __('Adresse') }}</small>{{ config('boutique.adresse') }}</div></div> @endif
                @if (config('boutique.telephone')) <div class="col-md"><i class="bi bi-telephone"></i><div><small>{{ __('Téléphone') }}</small><a href="tel:{{ $chiffresTel }}">{{ config('boutique.telephone') }}</a></div></div> @endif
                @if (config('boutique.horaires')) <div class="col-md"><i class="bi bi-clock"></i><div><small>{{ __('Horaires') }}</small>{{ config('boutique.horaires') }}</div></div> @endif
            </div>
        </div>
    </div>
</section>
@endif

{{-- Appel final --}}
<section class="pb-5">
    <div class="container">
        <div class="bloc-cta d-flex flex-wrap justify-content-between align-items-center gap-4 apparait">
            <h2 class="mb-0 fw-bold">{{ __('Prêt à remplacer le cahier ?') }}</h2>
            <a class="btn btn-vendre btn-lg" href="{{ $entree }}">{{ $libelleEntree }}</a>
        </div>
    </div>
</section>
@endsection
