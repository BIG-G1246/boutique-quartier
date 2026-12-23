<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Fournisseur;
use App\Models\MouvementStock;
use App\Models\Paiement;
use App\Models\Produit;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $users   = User::all();
        $clients = Client::all();

        if ($users->isEmpty() || $clients->count() < 2 || Produit::where('actif', true)->count() < 5) {
            $this->command->warn("Il faut d'abord des utilisateurs, des clients et des produits.");
            return;
        }
        if (Vente::count() >= 20) {
            $this->command->warn("La base contient déjà des ventes : jeu d'essai non ajouté.");
            return;
        }

        DB::transaction(function () use ($users, $clients) {
            $this->fournisseurs();
            $this->ventes($users, $clients);
            $this->paiements($clients, $users);
        });

        $this->command->info("Jeu d'essai de démonstration ajouté.");
    }

    private function fournisseurs(): void
    {
        if (Fournisseur::count() > 0) {
            return;
        }
        $semaine = ['lun', 'mar', 'mer', 'jeu', 'ven'];

        $groupes = [
            ['Grossiste Les Palmiers',   'Mr Brice',   '060100001', 'Marché Total, Brazzaville', '07:30', '17:30', [...$semaine, 'sam'], ['boissons']],
            ['Alimentation du Centre',   'Mme Joëlle', '060100002', 'Poto-Poto, Brazzaville',    '08:00', '18:00', $semaine,            ['alimentaire']],
            ['Dépôt Bacongo',            'Mr Fabrice', '060100003', 'Bacongo, Brazzaville',      '08:00', '16:00', [...$semaine, 'sam'], ['hygiene', 'petits_articles', 'autres']],
        ];

        foreach ($groupes as [$nom, $contact, $tel, $adresse, $ouverture, $fermeture, $jours, $categories]) {
            $fournisseur = Fournisseur::create([
                'nom' => $nom, 'contact' => $contact, 'telephone' => $tel, 'adresse' => $adresse,
                'heure_ouverture' => $ouverture, 'heure_fermeture' => $fermeture, 'jours' => $jours,
                'notes' => 'Livraison sous 48 h. Paiement à la livraison.',
            ]);
            Produit::whereIn('categorie', $categories)->whereNull('fournisseur_id')
                ->update(['fournisseur_id' => $fournisseur->id]);
        }
    }

    private function ventes($users, $clients): void
    {
        // Dates dans l'ordre : l'historique du stock se lit alors comme dans la vraie vie
        $dates = collect(range(1, 45))
            ->map(fn () => now()->subDays(mt_rand(0, 29))->setTime(mt_rand(8, 19), mt_rand(0, 59)))
            ->map(fn ($date) => $date->gt(now()) ? now() : $date)
            ->sort();
        MouvementStock::where('type', 'initial')->update(['created_at' => now()->subDays(30), 'updated_at' => now()->subDays(30)]);

        foreach ($dates as $date) {
            $credit = mt_rand(1, 100) <= 35;
            $client = ($credit || mt_rand(1, 100) <= 30) ? $clients->random() : null;

            // On ne vend pas les produits déjà en alerte : les alertes restent visibles
            $choisis = Produit::where('actif', true)->whereColumn('stock', '>', 'seuil_alerte')
                ->inRandomOrder()->limit(mt_rand(1, 4))->get();

            $lignes = [];
            $total  = 0;
            foreach ($choisis as $produit) {
                $quantite = min(mt_rand(1, 4), $produit->stock);
                $lignes[] = [$produit, $quantite];
                $total   += $produit->prix_vente * $quantite;
            }
            if (! $lignes) {
                continue;
            }

            $vente = new Vente([
                'user_id'       => $users->random()->id,
                'client_id'     => $client?->id,
                'date_vente'    => $date,
                'total'         => $total,
                'type_paiement' => $credit ? 'credit' : 'comptant',
                'mode_paiement' => $credit ? null : 'especes',
            ]);
            $vente->created_at = $date;
            $vente->updated_at = $date;
            $vente->save();

            foreach ($lignes as [$produit, $quantite]) {
                $vente->lignes()->create([
                    'produit_id'    => $produit->id,
                    'quantite'      => $quantite,
                    'prix_unitaire' => $produit->prix_vente,
                    'prix_achat'    => $produit->prix_achat,
                ]);
                $mouvement = $produit->mouvementer('vente', -$quantite, ['vente_id' => $vente->id, 'user_id' => $vente->user_id]);
                $mouvement->created_at = $date;
                $mouvement->save();
            }
        }
    }

    private function paiements($clients, $users): void
    {
        foreach ($clients as $client) {
            $dette = $client->dette();
            if ($dette < 1000 || mt_rand(1, 100) > 70) {
                continue;
            }
            $montant = (int) (floor($dette * mt_rand(30, 70) / 100 / 500) * 500);
            $montant = min(max($montant, 500), $dette);

            Paiement::create([
                'client_id'     => $client->id,
                'user_id'       => $users->random()->id,
                'montant'       => $montant,
                'mode_paiement' => array_rand(Paiement::MODES),
                'date_paiement' => now()->subDays(mt_rand(0, 5)),
            ]);
        }
    }
}