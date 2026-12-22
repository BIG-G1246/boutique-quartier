<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Numéro unique créé par l'appareil du vendeur : une vente envoyée deux fois
        // (double clic, retour du réseau) n'est enregistrée qu'une seule fois
        Schema::table('ventes', function (Blueprint $table) {
            $table->uuid('reference')->nullable()->unique()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropUnique(['reference']);
            $table->dropColumn('reference');
        });
    }
};
