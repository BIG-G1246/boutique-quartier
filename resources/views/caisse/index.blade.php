@extends('layouts.app')

@section('titre', __('Caisse du jour'))

@section('contenu')
@php
    $n = fn ($v) => number_format($v, 0, ',', ' ');
    $especes = $modes['especes'];
    $attendu = $fond + $especes['solde'];
    $date = \Carbon\Carbon::parse($jour);
    $aujourdhui = $date->isToday();
    $signe = fn ($v) => ($v > 0 ? '+' : '') . $n($v);
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">{{ $aujourdhui ? __('Caisse du jour') : __('Caisse du :date', ['date' => $date->format('d/m/Y')]) }}</h1>
        <div class="text-muted">{{ __("L'argent entré et sorti, puis le comptage du soir.") }}</div>
    </div>
    <form method="GET" action="{{ route('caisse.index') }}" class="d-flex gap-2">
        <input type="date" name="jour" value="{{ $jour }}" max="{{ today()->toDateString() }}" class="form-control" aria-label="{{ __('Jour') }}" required>
        <button class="btn btn-outline-primary">{{ __('Afficher') }}</button>
    </form>
</div>

@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $erreur) <li>{{ $erreur }}</li> @endforeach</ul></div>
@endif

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="caisse">
            <div>
                <div class="mb-2">{{ __('Espèces attendues dans la caisse') }}</div>
                <div class="montant"><span id="attendu">{{ $n($attendu) }}</span> <small>FCFA</small></div>
            </div>
            <div class="caisse-detail mt-4">
                <div><span>{{ __('Fond de caisse') }}</span><span id="detail-fond">{{ $n($fond) }}</span></div>
                <div><span>{{ __('Ventes en espèces') }}</span><span>{{ $signe($especes['ventes']) }}</span></div>
                <div><span>{{ __('Dettes payées en espèces') }}</span><span>{{ $signe($especes['dettes']) }}</span></div>
                @if ($especes['remboursements']) <div><span>{{ __('Ventes annulées, remboursées') }}</span><span>{{ $signe(-$especes['remboursements']) }}</span></div> @endif
                <div><span>{{ __('Dépenses en espèces') }}</span><span>{{ $signe(-$especes['depenses']) }}</span></div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <form method="POST" action="{{ route('caisse.cloturer') }}" class="carte p-4 h-100" id="cloture" data-solde="{{ $especes['solde'] }}">
            @csrf
            <input type="hidden" name="jour" value="{{ $jour }}">
            <h2 class="h6 mb-3">{{ __('Clôturer la caisse') }}</h2>
            @if ($cloture)
                <p class="mb-3">
                    @php($ecart = $cloture->ecart())
                    <span class="badge {{ $ecart === 0 ? 'text-bg-success' : ($ecart < 0 ? 'text-bg-danger' : 'text-bg-warning') }}">
                        {{ $ecart === 0 ? __('Caisse juste') : ($ecart < 0 ? __('Il manque :montant FCFA', ['montant' => $n(-$ecart)]) : __('Il y a :montant FCFA en trop', ['montant' => $n($ecart)])) }}
                    </span>
                    <span class="text-muted small ms-1">{{ __('Clôturée par :nom, le :date', ['nom' => $cloture->user->name, 'date' => $cloture->updated_at->format('d/m/Y H:i')]) }}</span>
                </p>
                @if ($cloture->attendu !== $cloture->fond + $especes['solde'])
                    <div class="alert alert-danger py-2">{{ __("L'argent de cette journée a changé depuis la clôture. Recomptez et clôturez de nouveau.") }}</div>
                @endif
            @endif
            <div class="row g-3">
                <div class="col-sm-6">
                    <label for="fond" class="form-label">{{ __('Fond de caisse du matin (FCFA)') }}</label>
                    <input type="number" id="fond" name="fond" min="0" step="1" inputmode="numeric" value="{{ old('fond', $fond) }}" class="form-control" required>
                </div>
                <div class="col-sm-6">
                    <label for="compte" class="form-label">{{ __('Argent compté ce soir (FCFA)') }}</label>
                    <input type="number" id="compte" name="compte" min="0" step="1" inputmode="numeric" value="{{ old('compte', $cloture?->compte) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label for="note" class="form-label">{{ __('Note') }} <span class="text-muted small">{{ __('(facultatif)') }}</span></label>
                    <input type="text" id="note" name="note" maxlength="255" value="{{ old('note', $cloture?->note) }}" class="form-control">
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
                <div>{{ __('Écart') }} : <strong id="ecart">—</strong></div>
                <button class="btn btn-primary">{{ $cloture ? __('Clôturer de nouveau') : __('Clôturer la caisse') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="carte p-4 h-100">
            <h2 class="h6 mb-3">{{ __('Mobile Money du jour') }}</h2>
            @foreach (['mtn_momo', 'airtel_money'] as $mode)
                <div class="ligne-liste"><span>{{ __($libelles[$mode]) }}</span><strong>{{ $n($modes[$mode]['solde']) }} FCFA</strong></div>
            @endforeach
            <p class="text-muted small mt-3 mb-0">{{ __('À comparer avec le solde du téléphone. Cet argent ne passe pas par la caisse.') }}</p>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="carte p-4 h-100">
            <h2 class="h6 mb-3">{{ __('Espèces reçues par personne') }}</h2>
            @forelse ($vendeurs as $v)
                <div class="ligne-liste">
                    <span>{{ $v['nom'] }}<br><small class="text-muted">{{ __('Ventes') }} : {{ $n($v['ventes']) }}, {{ __('dettes') }} : {{ $n($v['dettes']) }}</small></span>
                    <strong>{{ $n($v['ventes'] + $v['dettes']) }} FCFA</strong>
                </div>
            @empty
                <p class="text-muted mb-0">{{ __('Aucune espèce reçue ce jour-là.') }}</p>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <form method="POST" action="{{ route('depenses.store') }}" class="carte p-4 h-100">
            @csrf
            <input type="hidden" name="jour" value="{{ $jour }}">
            <h2 class="h6 mb-3">{{ __('Ajouter une dépense') }}</h2>
            <div class="row g-3">
                <div class="col-12">
                    <label for="categorie" class="form-label">{{ __('Catégorie') }}</label>
                    <select id="categorie" name="categorie" class="form-select" required>
                        <option value="">{{ __('— Choisir —') }}</option>
                        @foreach ($categories as $cle => $libelle) <option value="{{ $cle }}" @selected(old('categorie') === $cle)>{{ __($libelle) }}</option> @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label for="libelle" class="form-label">{{ __('Détail') }}</label>
                    <input type="text" id="libelle" name="libelle" maxlength="100" value="{{ old('libelle') }}" class="form-control" placeholder="{{ __('Exemple : transport des marchandises') }}" required>
                </div>
                <div class="col-6">
                    <label for="montant" class="form-label">{{ __('Montant (FCFA)') }}</label>
                    <input type="number" id="montant" name="montant" min="1" step="1" inputmode="numeric" value="{{ old('montant') }}" class="form-control" required>
                </div>
                <div class="col-6">
                    <label for="mode" class="form-label">{{ __('Payée avec') }}</label>
                    <select id="mode" name="mode_paiement" class="form-select">
                        @foreach ($libelles as $cle => $libelle) <option value="{{ $cle }}" @selected(old('mode_paiement') === $cle)>{{ __($libelle) }}</option> @endforeach
                    </select>
                </div>
            </div>
            <button class="btn btn-primary mt-4">{{ __('Enregistrer la dépense') }}</button>
        </form>
    </div>
    <div class="col-lg-7">
        <div class="carte p-4 h-100">
            <h2 class="h6 mb-3">{{ __('Dépenses de la journée') }}</h2>
            @forelse ($depenses as $d)
                <div class="ligne-liste">
                    <span>{{ $d->libelle }}<br><small class="text-muted">{{ __($categories[$d->categorie] ?? $d->categorie) }}, {{ __($libelles[$d->mode_paiement] ?? $d->mode_paiement) }}, {{ $d->user->name }}</small></span>
                    <span class="d-flex align-items-center gap-2"><strong class="text-nowrap">{{ $n($d->montant) }} FCFA</strong>
                        <form method="POST" action="{{ route('depenses.destroy', $d) }}" data-confirm="{{ __('Supprimer cette dépense ?') }}">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" aria-label="{{ __('Supprimer') }}"><i class="bi bi-trash"></i></button></form>
                    </span>
                </div>
            @empty
                <p class="text-muted mb-0">{{ __('Aucune dépense ce jour-là.') }}</p>
            @endforelse
        </div>
    </div>
</div>

<div class="carte p-3">
    <h2 class="h6 px-2 pt-2">{{ __('Dernières clôtures') }}</h2>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>{{ __('Jour') }}</th><th class="text-end">{{ __('Attendu') }}</th><th class="text-end">{{ __('Compté') }}</th><th class="text-end">{{ __('Écart') }}</th><th>{{ __('Par') }}</th><th>{{ __('Note') }}</th></tr></thead>
            <tbody>
            @forelse ($clotures as $c)
                <tr>
                    <td><a href="{{ route('caisse.index', ['jour' => substr($c->jour, 0, 10)]) }}">{{ \Carbon\Carbon::parse($c->jour)->format('d/m/Y') }}</a></td>
                    <td class="text-end">{{ $n($c->attendu) }} FCFA</td>
                    <td class="text-end">{{ $n($c->compte) }} FCFA</td>
                    <td class="text-end fw-semibold {{ $c->ecart() < 0 ? 'text-danger' : ($c->ecart() > 0 ? 'text-warning' : 'text-success') }}">{{ $signe($c->ecart()) }}</td>
                    <td>{{ $c->user->name }}</td>
                    <td class="small text-muted">{{ $c->note ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('Aucune clôture. Comptez la caisse ce soir pour commencer.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    // Le montant attendu et l'écart suivent ce qu'on écrit
    (() => {
        const f = document.getElementById('cloture'), $ = id => document.getElementById(id);
        const nombre = n => new Intl.NumberFormat('fr-FR').format(n);
        function calculer() {
            const fond = Number($('fond').value) || 0, attendu = fond + Number(f.dataset.solde);
            $('attendu').textContent = nombre(attendu);
            $('detail-fond').textContent = nombre(fond);
            const ecart = $('compte').value === '' ? null : Number($('compte').value) - attendu;
            $('ecart').textContent = ecart === null ? '—' : (ecart > 0 ? '+' : '') + nombre(ecart) + ' FCFA';
            $('ecart').className = ecart === null ? '' : ecart < 0 ? 'text-danger' : ecart > 0 ? 'text-warning' : 'text-success';
        }
        f.addEventListener('input', calculer);
        calculer();
    })();
</script>
@endsection
