@php($couleurs = ['initial' => 'secondary', 'entree' => 'success', 'vente' => 'primary', 'annulation' => 'warning', 'perte' => 'danger', 'inventaire' => 'warning'])
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>{{ __('Date') }}</th>
                @if ($avecProduit) <th>{{ __('Produit') }}</th> @endif
                <th>{{ __('Mouvement') }}</th>
                <th class="text-end">{{ __('Quantité') }}</th>
                <th class="text-end">{{ __('Stock après') }}</th>
                <th>{{ __('Par') }}</th>
                <th>{{ __('Note') }}</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($mouvements as $m)
            <tr>
                <td class="text-nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                @if ($avecProduit) <td><a class="text-decoration-none" href="{{ route('stock.show', $m->produit_id) }}">{{ $m->produit->nom }}</a></td> @endif
                <td>
                    <span class="badge text-bg-{{ $couleurs[$m->type] ?? 'secondary' }}">{{ __($types[$m->type] ?? $m->type) }}</span>
                    @if ($m->vente_id) <a class="small ms-1" href="{{ route('ventes.show', $m->vente_id) }}">#{{ $m->vente_id }}</a> @endif
                </td>
                <td class="text-end fw-semibold {{ $m->quantite < 0 ? 'text-danger' : 'text-success' }}">{{ $m->quantite > 0 ? '+' : '' }}{{ $m->quantite }}</td>
                <td class="text-end">{{ $m->stock_apres }}</td>
                <td>{{ $m->user->name ?? '—' }}</td>
                <td class="small text-muted">
                    {{ collect([
                        $m->fournisseur?->nom,
                        $m->type === 'entree' && $m->prix_achat !== null ? __("Prix d'achat") . ' : ' . number_format($m->prix_achat, 0, ',', ' ') . ' FCFA' : null,
                        $m->note,
                    ])->filter()->implode(' · ') ?: '—' }}
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">{{ __('Aucun mouvement de stock.') }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="px-2 pt-3">{{ $mouvements->links() }}</div>
