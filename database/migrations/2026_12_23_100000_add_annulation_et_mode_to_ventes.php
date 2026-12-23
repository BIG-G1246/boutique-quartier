<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->string('mode_paiement')->nullable()->after('type_paiement');   // vide pour une vente à crédit
            // Une vente annulée reste dans la base : on sait quand, par qui et pourquoi
            $table->dateTime('annulee_le')->nullable()->index();
            $table->foreignId('annulee_par')->nullable()->constrained('users')->nullOnDelete();
            $table->string('motif_annulation')->nullable();
        });

        DB::table('ventes')->where('type_paiement', 'comptant')->update(['mode_paiement' => 'especes']);
    }

    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('annulee_par');
            $table->dropIndex(['annulee_le']);
            $table->dropColumn(['mode_paiement', 'annulee_le', 'motif_annulation']);
        });
    }
};
