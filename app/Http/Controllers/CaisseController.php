<?php

namespace App\Http\Controllers;

use App\Models\Cloture;
use App\Models\Depense;
use App\Models\Paiement;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CaisseController extends Controller
{
    public function index(Request $request)
    {
        $jour = $request->query('jour');
        $jour = is_string($jour) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $jour) && strtotime($jour) ? $jour : today()->toDateString();
        $jour = min($jour, today()->toDateString());

        $modes   = Cloture::mouvements($jour);
        $cloture = Cloture::with('user')->whereDate('jour', $jour)->first();

        return view('caisse.index', [
            'jour'       => $jour,
            'modes'      => $modes,
            'libelles'   => Paiement::MODES,
            'cloture'    => $cloture,
            // Le fond de caisse est souvent le même : on propose celui de la dernière clôture
            'fond'       => $cloture->fond ?? Cloture::whereDate('jour', '<', $jour)->latest('jour')->value('fond') ?? 0,
            'vendeurs'   => $this->parVendeur($jour),
            'depenses'   => Depense::with('user')->whereDate('jour', $jour)->latest('id')->get(),
            'categories' => Depense::CATEGORIES,
            'clotures'   => Cloture::with('user')->latest('jour')->limit(10)->get(),
        ]);
    }

    public function cloturer(Request $request)
    {
        $donnees = $request->validate([
            'jour'   => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'fond'   => ['required', 'integer', 'min:0', 'max:1000000000'],
            'compte' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'note'   => ['nullable', 'string', 'max:255'],
        ]);

        $cloture = Cloture::whereDate('jour', $donnees['jour'])->first() ?? new Cloture();
        $cloture->fill($donnees + [
            'user_id' => auth()->id(),
            'attendu' => $donnees['fond'] + Cloture::mouvements($donnees['jour'])['especes']['solde'],
        ])->save();

        return redirect()->route('caisse.index', ['jour' => $donnees['jour']])->with('succes', __('Caisse clôturée.'));
    }

    public function depenser(Request $request)
    {
        $donnees = $request->validate([
            'jour'          => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'categorie'     => ['required', Rule::in(array_keys(Depense::CATEGORIES))],
            'libelle'       => ['required', 'string', 'max:100'],
            'montant'       => ['required', 'integer', 'min:1', 'max:1000000000'],
            'mode_paiement' => ['required', Rule::in(array_keys(Paiement::MODES))],
        ]);

        Depense::create($donnees + ['user_id' => auth()->id()]);

        return redirect()->route('caisse.index', ['jour' => $donnees['jour']])->with('succes', __('Dépense enregistrée.'));
    }

    public function supprimerDepense(Depense $depense)
    {
        $depense->delete();

        return redirect()->route('caisse.index', ['jour' => substr($depense->jour, 0, 10)])->with('succes', __('Dépense supprimée.'));
    }

    // Ce que chaque personne a encaissé en espèces dans la journée
    private function parVendeur(string $jour)
    {
        $ventes = Vente::valides()->where('type_paiement', 'comptant')->where('mode_paiement', 'especes')->whereDate('date_vente', $jour)
            ->selectRaw('user_id, SUM(total) as montant')->groupBy('user_id')->pluck('montant', 'user_id');
        $dettes = Paiement::where('mode_paiement', 'especes')->whereDate('date_paiement', $jour)
            ->selectRaw('user_id, SUM(montant) as montant')->groupBy('user_id')->pluck('montant', 'user_id');

        return User::whereIn('id', $ventes->keys()->merge($dettes->keys())->filter()->unique())->orderBy('name')->get()
            ->map(fn ($u) => ['nom' => $u->name, 'ventes' => (int) ($ventes[$u->id] ?? 0), 'dettes' => (int) ($dettes[$u->id] ?? 0)]);
    }
}
