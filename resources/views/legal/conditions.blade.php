@extends('layouts.public')

@php($contact = config('boutique.telephone') ? 'au ' . config('boutique.telephone') : 'au comptoir de la boutique')

@section('titre', __('Conditions générales'))
@section('description', "Les règles pour utiliser l'application de la boutique : comptes, ventes à crédit, responsabilités et droit applicable.")

@section('contenu')
<div class="container py-5">
<article class="legal" lang="fr">
    <h1 class="mb-2">Conditions générales d'utilisation</h1>
    <p class="text-muted">Dernière mise à jour : 26 décembre 2026.</p>
    @if (app()->getLocale() === 'ln') <p lang="ln">Mokanda oyo ezali kaka na lifalanse.</p> @endif

    <p>Ces conditions fixent les règles d'utilisation de l'application de gestion de {{ config('app.name') }}. L'utiliser, c'est les accepter.</p>

    <h2>1. Le service</h2>
    <p>L'application sert à gérer le stock, les ventes, les tickets, la caisse, les clients, les dettes et les fournisseurs. Elle ne vend rien en ligne et n'encaisse aucun paiement par Internet.</p>

    <h2>2. L'accès</h2>
    <p>La page d'accueil et les pages légales sont ouvertes à tous. Le reste est réservé aux personnes qui ont un compte créé par le gérant. Le service peut être interrompu pour une mise à jour ou à cause d'une panne de réseau ou d'hébergeur.</p>

    <h2>3. Les comptes</h2>
    <ul>
        <li>Un compte est personnel. Le mot de passe ne se partage pas.</li>
        <li>Chaque vente, paiement ou mouvement de stock garde le nom de la personne qui l'a fait.</li>
        <li>Un compte perdu ou utilisé par quelqu'un d'autre se signale tout de suite au gérant, qui peut le fermer.</li>
    </ul>

    <h2>4. Ventes, tickets et crédits</h2>
    <ul>
        <li>Les prix sont en FCFA. Une vente garde le prix du jour où elle a été faite.</li>
        <li>Un ticket « provisoire », fait sans réseau, devient définitif quand la vente est enregistrée par le serveur.</li>
        <li>Seul le gérant peut annuler une vente, avec un motif. Elle reste visible.</li>
        <li>Un client peut demander à voir ses achats à crédit et ses paiements.</li>
    </ul>

    <h2>5. Ce qui est interdit</h2>
    <ul>
        <li>Entrer dans un compte ou des données sans autorisation.</li>
        <li>Saisir de fausses ventes, de faux paiements ou les données d'une personne sans raison.</li>
        <li>Perturber le fonctionnement du site.</li>
    </ul>

    <h2>6. Responsabilité</h2>
    <p>Le gérant vérifie les prix, les stocks et les montants enregistrés, et garde des sauvegardes. L'application aide à gérer la boutique, mais ne remplace pas les obligations comptables et fiscales.</p>

    <h2>7. Propriété</h2>
    <p>L'application, ses textes et son logo appartiennent à leur auteur. Les données enregistrées appartiennent à la boutique.</p>

    <h2>8. Données personnelles</h2>
    <p>Elles sont décrites dans la <a href="{{ route('confidentialite') }}">politique de confidentialité</a>.</p>

    <h2>9. Droit applicable</h2>
    <p>Ces conditions suivent le droit de la République du Congo. En cas de désaccord, une solution à l'amiable est cherchée d'abord. Sinon, les tribunaux compétents de la République du Congo sont saisis.</p>
    <p>Ces conditions peuvent changer : la date en haut de la page fait foi. Contact : {{ $contact }}.</p>
</article>
</div>
@endsection
