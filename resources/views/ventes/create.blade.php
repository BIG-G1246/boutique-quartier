@extends('layouts.app')

@section('titre', __('Nouvelle vente'))

@section('contenu')
<h1 class="h3 mb-3">{{ __('Nouvelle vente') }}</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $erreur) <li>{{ $erreur }}</li> @endforeach</ul>
    </div>
@endif

<form method="POST" action="{{ route('ventes.store') }}" class="row g-3">
    @csrf

    <div class="col-lg-8">
        <div class="carte p-4">
            <h2 class="h6 text-uppercase text-muted mb-3">{{ __('Produits') }}</h2>
            <div id="lignes"></div>
            <button type="button" id="ajouter" class="btn btn-outline-primary btn-sm mt-2"><i class="bi bi-plus-lg me-1"></i>{{ __('Ajouter un produit') }}</button>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="carte p-4">
            <h2 class="h6 text-uppercase text-muted mb-3">{{ __('Type de vente') }}</h2>
            <div class="btn-group w-100 mb-3" role="group">
                <input type="radio" class="btn-check" name="type_paiement" id="comptant" value="comptant" @checked(old('type_paiement', 'comptant') === 'comptant')>
                <label class="btn btn-outline-success" for="comptant">{{ __('Comptant') }}</label>
                <input type="radio" class="btn-check" name="type_paiement" id="credit" value="credit" @checked(old('type_paiement') === 'credit')>
                <label class="btn btn-outline-warning" for="credit">{{ __('À crédit') }}</label>
            </div>

            <label for="client_id" class="form-label">{{ __('Client') }} <span id="aide-client" class="text-danger d-none">{{ __('(obligatoire à crédit)') }}</span></label>
            <select id="client_id" name="client_id" class="form-select mb-1">
                <option value="">{{ __('— Aucun —') }}</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" @selected((int) old('client_id', $clientChoisi) === $client->id)>{{ $client->nom }}</option>
                @endforeach
            </select>
            <a class="small" id="nouveau-client" href="{{ route('clients.create', ['retour' => 'vente']) }}">{{ __('+ Nouveau client') }}</a>

            <hr>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted">{{ __('Total') }}</span>
                <span id="total" class="fs-4 fw-bold">0 FCFA</span>
            </div>
            <button class="btn btn-primary w-100 py-2"><i class="bi bi-check-lg me-1"></i>{{ __('Enregistrer la vente') }}</button>
        </div>
    </div>
</form>

<template id="modele-ligne">
    <div class="row g-2 align-items-center ligne mb-2">
        <div class="col-md-6">
            <select name="lignes[__I__][produit_id]" class="form-select produit" required>
                <option value="">{{ __('— Produit —') }}</option>
                @foreach ($produits as $p)
                    <option value="{{ $p->id }}" data-prix="{{ $p->prix_vente }}" @disabled($p->stock <= 0)>
                        {{ $p->nom }} — {{ number_format($p->prix_vente, 0, ',', ' ') }} FCFA ({{ $p->stock }} {{ __('en stock') }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-5 col-md-2">
            <input type="number" name="lignes[__I__][quantite]" class="form-control quantite" min="1" step="1" value="1" required>
        </div>
        <div class="col-5 col-md-3 text-end fw-semibold sous-total">0 FCFA</div>
        <div class="col-2 col-md-1 text-end">
            <button type="button" class="btn btn-sm btn-outline-danger supprimer" title="{{ __('Retirer') }}"><i class="bi bi-x-lg"></i></button>
        </div>
    </div>
</template>

<script>
    const conteneur = document.getElementById('lignes');
    const modele = document.getElementById('modele-ligne').innerHTML;
    const format = n => new Intl.NumberFormat('fr-FR').format(n) + ' FCFA';
    let compteur = 0;

    function recalculer() {
        let total = 0;
        conteneur.querySelectorAll('.ligne').forEach(ligne => {
            const option = ligne.querySelector('.produit').selectedOptions[0];
            const prix = option ? Number(option.dataset.prix || 0) : 0;
            const sousTotal = prix * Number(ligne.querySelector('.quantite').value || 0);
            ligne.querySelector('.sous-total').textContent = format(sousTotal);
            total += sousTotal;
        });
        document.getElementById('total').textContent = format(total);
    }

    function ajouterLigne(valeurs = {}) {
        conteneur.insertAdjacentHTML('beforeend', modele.replaceAll('__I__', compteur++));
        const ligne = conteneur.lastElementChild;
        if (valeurs.produit_id) ligne.querySelector('.produit').value = valeurs.produit_id;
        if (valeurs.quantite) ligne.querySelector('.quantite').value = valeurs.quantite;
        recalculer();
    }

    function majType() {
        const credit = document.querySelector('input[name=type_paiement]:checked').value === 'credit';
        document.getElementById('client_id').required = credit;
        document.getElementById('aide-client').classList.toggle('d-none', !credit);
    }

    document.getElementById('ajouter').addEventListener('click', () => ajouterLigne());
    conteneur.addEventListener('input', recalculer);
    conteneur.addEventListener('change', recalculer);
    conteneur.addEventListener('click', e => {
        const bouton = e.target.closest('.supprimer');
        if (bouton && conteneur.querySelectorAll('.ligne').length > 1) {
            bouton.closest('.ligne').remove();
            recalculer();
        }
    });
    document.querySelectorAll('input[name=type_paiement]').forEach(r => r.addEventListener('change', majType));

    // Avant d'aller créer un client : on garde la vente en cours
    document.getElementById('nouveau-client').addEventListener('click', () => {
        const lignes = [...conteneur.querySelectorAll('.ligne')].map(l => ({
            produit_id: l.querySelector('.produit').value,
            quantite: l.querySelector('.quantite').value,
        }));
        const type = document.querySelector('input[name=type_paiement]:checked').value;
        try { sessionStorage.setItem('vente_en_cours', JSON.stringify({ lignes, type, t: Date.now() })); } catch (e) {}
    });

    // Reprise : soit après une erreur de validation, soit au retour de « Nouveau client »
    const anciennes = @json(old('lignes', []));
    let sauvegarde = null;
    try {
        sauvegarde = JSON.parse(sessionStorage.getItem('vente_en_cours'));
        sessionStorage.removeItem('vente_en_cours');
    } catch (e) {}
    const valide = sauvegarde && Array.isArray(sauvegarde.lignes) && (Date.now() - sauvegarde.t) < 600000;

    if (anciennes.length) {
        anciennes.forEach(l => ajouterLigne(l));
    } else if (valide && sauvegarde.lignes.length) {
        sauvegarde.lignes.forEach(l => ajouterLigne(l));
        const radio = document.getElementById(sauvegarde.type);
        if (radio) radio.checked = true;
    } else {
        ajouterLigne();
    }
    majType();
</script>
@endsection