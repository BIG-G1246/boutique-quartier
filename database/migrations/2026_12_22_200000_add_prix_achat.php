<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // NULL = prix d'achat inconnu : le bénéfice n'est alors pas calculé (il ne vaut pas 0)
        Schema::table('produits', function (Blueprint $table) {
            $table->unsignedInteger('prix_achat')->nullable()->after('categorie');
        });

        // Copie figée au moment de la vente, comme prix_unitaire
        Schema::table('ligne_ventes', function (Blueprint $table) {
            $table->unsignedInteger('prix_achat')->nullable()->after('prix_unitaire');
        });
    }

    public function down(): void
    {
        Schema::table('ligne_ventes', fn (Blueprint $table) => $table->dropColumn('prix_achat'));
        Schema::table('produits', fn (Blueprint $table) => $table->dropColumn('prix_achat'));
    }
};
