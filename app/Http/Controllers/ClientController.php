<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $recherche = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $clients = Client::query()
            ->withSum(['ventes as credits' => fn ($q) => $q->where('type_paiement', 'credit')], 'total')
            ->withSum('paiements as payes', 'montant')
            ->withCount(['ventes', 'paiements'])
            ->when($recherche !== '', fn ($q) => $q->where('nom', 'like', "%{$recherche}%"))
            ->orderBy('nom')
            ->get();

        return view('clients.index', [
            'clients'     => $clients,
            'recherche'   => $recherche,
            'totalDettes' => $clients->sum(fn ($c) => $c->dette()),
        ]);
    }

    public function create()
    {
        return view('clients.formulaire', ['client' => new Client()]);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate($this->regles());
        $donnees['photo'] = $this->enregistrerPhoto($request);

        $client = Client::create($donnees);

        if ($request->expectsJson()) {
            return response()->json(['id' => $client->id, 'nom' => $client->nom, 'telephone' => $client->telephone, 'dette' => 0], 201);
        }

        // Venu du formulaire de vente : on y retourne avec le client choisi
        if ($request->input('retour') === 'vente') {
            return redirect()->route('ventes.create', ['client' => $client->id])
                ->with('succes', __('Client ajouté. Vous pouvez continuer la vente.'));
        }

        return redirect()->route('clients.show', $client)->with('succes', __('Client ajouté.'));
    }

    public function show(Client $client)
    {
        $debutMois  = now()->startOfMonth();
        $achatsMois = $client->ventes()->where('date_vente', '>=', $debutMois)->latest('date_vente')->get();

        return view('clients.show', [
            'client'     => $client,
            'dette'      => $client->dette(),
            'achatsMois' => $achatsMois,
            'totalMois'  => $achatsMois->sum('total'),
            'ventes'     => $client->ventes()->latest('date_vente')->get(),
            'paiements'  => $client->paiements()->latest('date_paiement')->get(),
            'modes'      => Paiement::MODES,
        ]);
    }

    public function edit(Client $client)
    {
        return view('clients.formulaire', ['client' => $client]);
    }

    public function update(Request $request, Client $client)
    {
        $donnees = $request->validate($this->regles());

        $nouvelle = $this->enregistrerPhoto($request);
        if ($nouvelle) {
            $this->supprimerPhoto($client->photo);
            $donnees['photo'] = $nouvelle;
        } else {
            unset($donnees['photo']);   // on garde l'ancienne photo
        }

        $client->update($donnees);

        return redirect()->route('clients.show', $client)->with('succes', __('Client modifié.'));
    }

    public function destroy(Client $client)
    {
        // Un client avec un historique ne se supprime pas : on garderait des dettes sans propriétaire
        if ($client->ventes()->exists() || $client->paiements()->exists()) {
            return back()->with('erreur', __('Ce client a un historique de ventes ou de paiements : il ne peut pas être supprimé.'));
        }

        $this->supprimerPhoto($client->photo);
        $client->delete();

        return redirect()->route('clients.index')->with('succes', __('Client supprimé.'));
    }

    private function regles(): array
    {
        return [
            'nom'       => ['required', 'string', 'max:100'],
            'telephone' => ['nullable', 'regex:/^[0-9+ ]{6,20}$/'],
            'photo'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function enregistrerPhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }
        $fichier = $request->file('photo');
        $nom = Str::random(16) . '.' . $fichier->extension();   // extension déduite du vrai contenu
        $fichier->move(public_path('photos/clients'), $nom);

        return $nom;
    }

    private function supprimerPhoto(?string $nom): void
    {
        if ($nom) {
            File::delete(public_path('photos/clients/' . basename($nom)));
        }
    }
}