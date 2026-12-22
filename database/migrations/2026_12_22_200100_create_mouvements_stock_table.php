<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('fournisseur_id')->nullable()->constrained('fournisseurs')->nullOnDelete();
            $table->foreignId('vente_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type');                          // initial, entree, vente, perte, inventaire
            $table->integer('quantite');                     // positive = entrée, négative = sortie
            $table->unsignedInteger('stock_apres');
            $table->unsignedInteger('prix_achat')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
        });

        // Les produits déjà enregistrés démarrent leur historique avec leur stock actuel
        $maintenant = now();
        DB::table('produits')->where('stock', '>', 0)->orderBy('id')->each(function ($produit) use ($maintenant) {
            DB::table('mouvements_stock')->insert([
                'produit_id'  => $produit->id,
                'type'        => 'initial',
                'quantite'    => $produit->stock,
                'stock_apres' => $produit->stock,
                'created_at'  => $maintenant,
                'updated_at'  => $maintenant,
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouvements_stock');
    }
};
