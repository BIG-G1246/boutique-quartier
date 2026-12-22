@extends('layouts.app')

@section('titre', __("Ventes en attente d'envoi"))

@section('contenu')
<h1 class="h3 mb-2">{{ __("Ventes en attente d'envoi") }}</h1>
<p class="text-muted mb-4">{{ __("Ces ventes ont été faites sans connexion. Elles sont gardées sur cet appareil et partent toutes seules dès que le réseau revient.") }}</p>

<div class="carte p-4" id="liste-attente"></div>

<template id="modele-attente">
    <div class="ligne-liste flex-wrap">
        <div>
            <strong class="total"></strong> <span class="badge text-bg-warning type"></span>
            <div class="text-muted small detail"></div>
            <div class="text-danger small erreur"></div>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary ticket"><i class="bi bi-printer me-1"></i>{{ __('Ticket') }}</button>
            <button type="button" class="btn btn-sm btn-outline-danger retirer">{{ __('Supprimer') }}</button>
        </div>
    </div>
</template>
<p class="text-muted mb-0 d-none" id="rien">{{ __('Aucune vente en attente. Tout est enregistré.') }}</p>
<button type="button" class="btn btn-primary mt-4" id="envoyer"><i class="bi bi-arrow-repeat me-2"></i>{{ __('Envoyer maintenant') }}</button>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const liste = document.getElementById('liste-attente');
        function afficher() {
            const ventes = Attente.lire();
            liste.replaceChildren();
            document.getElementById('envoyer').classList.toggle('d-none', !ventes.length);
            if (!ventes.length) { const r = document.getElementById('rien'); const c = r.cloneNode(true); c.classList.remove('d-none'); c.id = ''; liste.append(c); }
            ventes.forEach(v => {
                const e = document.getElementById('modele-attente').content.cloneNode(true);
                e.querySelector('.total').textContent = fcfa(v.total);
                e.querySelector('.type').textContent = v.type_paiement === 'credit' ? BOUTIQUE.textes.credit : '';
                e.querySelector('.detail').textContent = new Date(v.faite_le).toLocaleString('fr-FR') + (v.client ? ', ' + v.client : '') + ' : ' + v.lignes.map(l => l.quantite + ' × ' + l.nom).join(', ');
                e.querySelector('.erreur').textContent = v.erreur || '';
                e.querySelector('.ticket').onclick = () => imprimerProvisoire(v);
                e.querySelector('.retirer').onclick = () => { if (confirm(@json(__("Supprimer cette vente ? Elle ne sera jamais enregistrée.")))) { Attente.retirer(v.reference); } };
                liste.append(e);
            });
        }
        document.getElementById('envoyer').onclick = () => Attente.envoyer();
        document.addEventListener('attente', afficher);
        afficher();
    });
</script>
@endsection
