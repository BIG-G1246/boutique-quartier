<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaiementController extends Controller
{
    public function store(Request $request, Client $client)
    {
        $donnees = $request->validate([
            'montant'       => ['required', 'integer', 'min:1'],
            'mode_paiement' => ['required', Rule::in(array_keys(Paiement::MODES))],
        ]);

        DB::transaction(function () use ($client, $donnees) {
            // Verrou : deux encaissements simultanés ne peuvent pas dépasser la dette
            $client = Client::whereKey($client->id)->lockForUpdate()->first();

            if ($donnees['montant'] > $client->dette()) {
                throw ValidationException::withMessages([
                    'montant' => __('Le montant dépasse la dette restante (:montant FCFA).', ['montant' => number_format($client->dette(), 0, ',', ' ')]),
                ]);
            }

            Paiement::create($donnees + [
                'client_id'     => $client->id,
                'user_id'       => auth()->id(),
                'date_paiement' => now(),
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json(['dette' => $client->dette()]);
        }

        return redirect()->route('clients.show', $client)->with('succes', __('Paiement enregistré.'));
    }
}