@extends('layouts.public')

@php($contact = config('boutique.telephone') ? 'au ' . config('boutique.telephone') : 'au comptoir de la boutique')

@section('titre', __('Politique de confidentialité'))
@section('description', "Les données que la boutique enregistre sur ses clients et son équipe, pourquoi, combien de temps, et comment exercer vos droits.")

@section('contenu')
<div class="container py-5">
<article class="legal" lang="fr">
    <h1 class="mb-2">Politique de confidentialité</h1>
    <p class="text-muted">Dernière mise à jour : 30 décembre 2026.</p>
    @if (app()->getLocale() === 'ln') <p lang="ln">Mokanda oyo ezali kaka na lifalanse.</p> @endif

    <p>Cette page explique quelles données {{ config('app.name') }} enregistre et comment elles sont protégées. Elle suit la loi n° 29-2019 du 10 octobre 2019 portant protection des données à caractère personnel, en République du Congo.</p>

    <h2>1. Qui est responsable ?</h2>
    <p>Le gérant de {{ config('app.name') }}@if (config('boutique.adresse')), {{ config('boutique.adresse') }}@endif. Pour toute question, adressez-vous {{ $contact }}.</p>

    <h2>2. Les données enregistrées</h2>
    <ul>
        <li><strong>Clients :</strong> nom, téléphone et photo (facultatifs), achats à crédit, dettes et paiements.</li>
        <li><strong>Équipe :</strong> nom, adresse e-mail, rôle, mot de passe sous une forme illisible, et les ventes, paiements ou mouvements de stock faits par chacun.</li>
        <li><strong>Fournisseurs :</strong> nom, contact, téléphone, adresse et horaires.</li>
        <li><strong>Sécurité :</strong> adresse IP lors des connexions, pour bloquer les essais répétés.</li>
    </ul>
    <p>Les paiements Mobile Money se font en dehors du site : seul le mode de paiement est noté, jamais un code secret.</p>

    <h2>3. À quoi elles servent</h2>
    <ul>
        <li>Enregistrer les ventes, donner un ticket et suivre le stock.</li>
        <li>Suivre les dettes et les paiements, et envoyer un rappel par WhatsApp quand le gérant le décide.</li>
        <li>Tenir la caisse et protéger les comptes.</li>
    </ul>
    <p>Aucune donnée n'est vendue ni utilisée pour de la publicité.</p>

    <h2>4. Qui peut les voir</h2>
    <ul>
        <li>Le gérant voit toutes les données de la boutique.</li>
        <li>Le vendeur voit les produits, les ventes et les clients, mais pas les bénéfices ni la caisse.</li>
        <li>L'hébergeur du site garde les données pour la boutique, sans avoir le droit de les utiliser.</li>
        <li>Si un rappel est envoyé par WhatsApp, le numéro et le message passent par ce service.</li>
        <li>Pour savoir si une nouvelle version existe, le programme du PC et l'application du téléphone interrogent GitHub, qui reçoit alors leur adresse IP. Aucune donnée de la boutique n'est envoyée.</li>
    </ul>

    <h2>5. Combien de temps</h2>
    <p>Les ventes et les paiements sont gardés le temps demandé par la comptabilité. La fiche d'un client sans vente ni paiement peut être supprimée à sa demande. Le compte d'une personne qui quitte l'équipe est fermé.</p>

    <h2>6. La protection</h2>
    <p>En ligne, le site utilise toujours une connexion chiffrée (https). Les mots de passe sont enregistrés sous une forme illisible, les essais de connexion sont limités, et chaque compte voit seulement ce que son rôle permet.</p>

    <h2 id="cookies">7. Cookies et mémoire du navigateur</h2>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Nom</th><th>Rôle</th><th>Durée</th></tr></thead>
            <tbody>
                <tr><td>{{ config('session.cookie') }}</td><td>Nécessaire : garder la connexion ouverte</td><td>{{ intdiv(config('session.lifetime'), 60) }} heures sans activité</td></tr>
                <tr><td>XSRF-TOKEN</td><td>Nécessaire : protéger les formulaires</td><td>{{ intdiv(config('session.lifetime'), 60) }} heures sans activité</td></tr>
                <tr><td>ventes_attente et copies des pages</td><td>Nécessaire : vendre quand le réseau est coupé</td><td>Ventes : jusqu'à leur envoi. Pages : jusqu'à ce que vous effaciez les données du navigateur</td></tr>
                <tr><td>alertes_vues</td><td>Nécessaire : ne pas répéter une notification de stock déjà montrée</td><td>Jusqu'à ce que vous l'effaciez</td></tr>
                <tr><td>cookies</td><td>Nécessaire : retenir votre choix</td><td>Jusqu'à ce que vous l'effaciez</td></tr>
                <tr><td>menu</td><td>Préférence : garder le menu replié ou déroulé. Pas enregistré si vous refusez</td><td>Jusqu'à ce que vous l'effaciez</td></tr>
            </tbody>
        </table>
    </div>
    <p>Aucun cookie de publicité, de réseau social ou de mesure d'audience n'est utilisé.</p>
    @unless (config('boutique.pc')) <button type="button" class="btn btn-outline-primary" data-cookies-gerer>Changer mon choix</button> @endunless

    <h2>8. Vos droits</h2>
    <p>Vous pouvez demander à voir vos données, à les corriger, à les effacer quand la loi le permet, ou vous opposer à leur utilisation. Adressez-vous {{ $contact }}, en donnant votre nom. Si la réponse ne vous convient pas, vous pouvez saisir l'autorité congolaise chargée de la protection des données.</p>

    <p class="mt-5">Voir aussi les <a href="{{ route('conditions') }}">conditions générales</a>.</p>
</article>
</div>
@endsection
