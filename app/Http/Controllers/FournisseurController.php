<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FournisseurController extends Controller
{
    public function index()
    {
        $fournisseurs = Fournisseur::query()
            ->withCount([
                'produits as produits_count'     => fn ($q) => $q->where('actif', true),
                'produits as a_reapprovisionner' => fn ($q) => $q->where('actif', true)->whereColumn('stock', '<=', 'seuil_alerte'),
            ])
            ->orderBy('nom')
            ->get();

        return view('fournisseurs.index', compact('fournisseurs'));
    }

    public function create()
    {
        return view('fournisseurs.formulaire', ['fournisseur' => new Fournisseur()]);
    }

    public function store(Request $request)
    {
        $fournisseur = Fournisseur::create($this->donnees($request));

        return redirect()->route('fournisseurs.show', $fournisseur)->with('succes', __('Fournisseur ajouté.'));
    }

    public function show(Fournisseur $fournisseur)
    {
        $produits = $fournisseur->produits()->where('actif', true)->orderBy('nom')->get();

        return view('fournisseurs.show', [
            'fournisseur' => $fournisseur,
            'produits'    => $produits,
            'aCommander'  => $produits->filter->stockBas(),
            'jours'       => Fournisseur::JOURS,
        ]);
    }

    public function edit(Fournisseur $fournisseur)
    {
        return view('fournisseurs.formulaire', ['fournisseur' => $fournisseur]);
    }

    public function update(Request $request, Fournisseur $fournisseur)
    {
        $fournisseur->update($this->donnees($request));

        return redirect()->route('fournisseurs.show', $fournisseur)->with('succes', __('Fournisseur modifié.'));
    }

    public function destroy(Fournisseur $fournisseur)
    {
        // Les produits restent dans la liste, simplement sans fournisseur (nullOnDelete)
        $fournisseur->delete();

        return redirect()->route('fournisseurs.index')->with('succes', __('Fournisseur supprimé.'));
    }

    private function donnees(Request $request): array
    {
        $donnees = $request->validate([
            'nom'             => ['required', 'string', 'max:100'],
            'contact'         => ['nullable', 'string', 'max:100'],
            'telephone'       => ['required', 'regex:/^[0-9+ ]{6,20}$/'],
            'adresse'         => ['nullable', 'string', 'max:255'],
            'heure_ouverture' => ['nullable', 'date_format:H:i', 'required_with:heure_fermeture'],
            'heure_fermeture' => ['nullable', 'date_format:H:i', 'required_with:heure_ouverture', 'after:heure_ouverture'],
            'jours'           => ['nullable', 'array'],
            'jours.*'         => [Rule::in(array_keys(Fournisseur::JOURS))],
            'notes'           => ['nullable', 'string', 'max:1000'],
        ]);
        $donnees['jours'] = array_values($donnees['jours'] ?? []);

        return $donnees;
    }
}