@php($n = fn ($v) => number_format($v, 0, ',', ' '))
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Ticket') }} {{ $vente->id }}</title>
    <link rel="stylesheet" href="{{ asset('css/ticket.css') }}">
</head>
<body>
<div class="ticket">
    <header>
        <h1>{{ config('app.name') }}</h1>
        @if (config('boutique.adresse')) <p>{{ config('boutique.adresse') }}</p> @endif
        @if (config('boutique.telephone')) <p>{{ __('Tél.') }} {{ config('boutique.telephone') }}</p> @endif
    </header>
    <div class="infos">
        <div class="rang"><span>{{ __('Ticket') }} n° {{ $vente->id }}</span><span>{{ $vente->date_vente->format('d/m/Y H:i') }}</span></div>
        <div class="rang"><span>{{ __('Vendeur') }}</span><span>{{ $vente->user->name }}</span></div>
        @if ($vente->client) <div class="rang"><span>{{ __('Client') }}</span><span>{{ $vente->client->nom }}</span></div> @endif
    </div>
    <table>
        @foreach ($vente->lignes as $ligne)
            <tr>
                <td>{{ $ligne->produit->nom }}<small>{{ $ligne->quantite }} × {{ $n($ligne->prix_unitaire) }}</small></td>
                <td>{{ $n($ligne->quantite * $ligne->prix_unitaire) }}</td>
            </tr>
        @endforeach
    </table>
    @if ($vente->annulee_le) <p class="credit">{{ __('Vente annulée') }}</p> @endif
    <div class="total"><span>{{ __('Total') }}</span><span>{{ $n($vente->total) }} FCFA</span></div>
    @if ($vente->type_paiement === 'credit')
        <p class="credit">{{ __('Vendu à crédit : reste à payer') }}</p>
    @else
        <p style="margin-top: 3mm">{{ __('Payé comptant') }} ({{ __($modes[$vente->mode_paiement] ?? 'Espèces') }})</p>
    @endif
    <footer>{{ config('boutique.message') ?: __('Merci et à bientôt !') }}</footer>
</div>
</body>
</html>
