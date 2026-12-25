<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Models\LigneVente;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProduitController extends Controller
{
    public function index(Request $request)
    {
        $recherche = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $categorie = $request->query('categorie');
        $categorie = is_string($categorie) && isset(Produit::CATEGORIES[$categorie]) ? $categorie : null;

        $produits = Produit::where('actif', true)
            ->when($recherche !== '', fn ($q) => $q->where('nom', 'like', "%{$recherche}%"))
            ->when($categorie, fn ($q) => $q->where('categorie', $categorie))
            ->orderBy('nom')
            ->get();

        return view('produits.index', [
            'produits'   => $produits,
            'recherche'  => $recherche,
            'categorie'  => $categorie,
            'categories' => Produit::CATEGORIES,
            'nbAlertes'  => $produits->filter->stockBas()->count(),
            'nbArchives' => Produit::where('actif', false)->count(),
            'comptes' => Produit::where('actif', true)->selectRaw('categorie, COUNT(*) as nb')->groupBy('categorie')->pluck('nb', 'categorie'),
        ]);
    }

    public function create()
    {
        return view('produits.formulaire', [
            'produit'    => new Produit(['stock' => 0, 'seuil_alerte' => 5]),
            'categories' => Produit::CATEGORIES,
            'fournisseurs' => Fournisseur::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate($this->regles());
        $donnees['photo'] = $this->enregistrerPhoto($request);
        $donnees['actif'] = true;

        Produit::create($donnees);

        return redirect()->route('produits.index')->with('succes', __('Produit ajouté.'));
    }

    public function edit(Produit $produit)
    {
        return view('produits.formulaire', [
            'produit'    => $produit,
            'categories' => Produit::CATEGORIES,
            'fournisseurs' => Fournisseur::orderBy('nom')->get(),
            'ventesSansCout' => $produit->lignes()->whereNull('prix_achat')->count(),
        ]);
    }

    public function update(Request $request, Produit $produit)
    {
        // Le stock ne se modifie pas ici : il passe par la page « Stock », qui garde l'historique
        $donnees = $request->validate(Arr::except($this->regles(), 'stock'));

        $nouvelle = $this->enregistrerPhoto($request);
        if ($nouvelle) {
            $this->supprimerPhoto($produit->photo);
            $donnees['photo'] = $nouvelle;
        } else {
            unset($donnees['photo']);   // on garde l'ancienne photo
        }

        $produit->update($donnees);

        // Ventes faites avant que le prix d'achat soit connu : on complète si le gérant le demande
        if ($request->boolean('completer_ventes') && $produit->prix_achat !== null) {
            LigneVente::where('produit_id', $produit->id)->whereNull('prix_achat')
                ->update(['prix_achat' => $produit->prix_achat]);
        }

        return redirect()->route('produits.index')->with('succes', __('Produit modifié.'));
    }

    // On n'efface jamais un produit : il peut apparaître dans d'anciennes ventes
    public function archiver(Produit $produit)
    {
        $produit->update(['actif' => false]);

        return redirect()->route('produits.index')
            ->with('succes', __('Produit archivé. Vous le retrouverez dans les archives.'));
    }

    public function archives()
    {
        return view('produits.archives', [
            'produits'   => Produit::where('actif', false)->orderBy('nom')->get(),
            'categories' => Produit::CATEGORIES,
        ]);
    }

    public function restaurer(Produit $produit)
    {
        $produit->update(['actif' => true]);

        return redirect()->route('produits.index')->with('succes', __('Produit restauré.'));
    }

    private function regles(): array
    {
        return [
            'nom'          => ['required', 'string', 'max:100'],
            'categorie'    => ['required', Rule::in(array_keys(Produit::CATEGORIES))],
            'prix_achat'   => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'prix_vente'   => ['required', 'integer', 'min:0', 'max:100000000'],
            'stock'        => ['required', 'integer', 'min:0', 'max:1000000'],
            'seuil_alerte' => ['required', 'integer', 'min:0', 'max:1000000'],
            'photo'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'fournisseur_id' => ['nullable', 'exists:fournisseurs,id'],
        ];
    }

    private function enregistrerPhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }
        $fichier = $request->file('photo');
        // extension() se base sur le vrai contenu du fichier, pas sur son nom
        $nom = Str::random(16) . '.' . $fichier->extension();
        $fichier->move(config('boutique.photos') . '/produits', $nom);

        return $nom;
    }

    private function supprimerPhoto(?string $nom): void
    {
        if ($nom) {
            File::delete(config('boutique.photos') . '/produits/' . basename($nom));
        }
    }
}