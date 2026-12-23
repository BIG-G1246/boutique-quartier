<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('depenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->date('jour')->index();
            $table->string('categorie');
            $table->string('libelle');
            $table->unsignedInteger('montant');
            $table->string('mode_paiement');
            $table->timestamps();
        });

        Schema::create('clotures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->date('jour')->unique();             // une seule clôture par jour
            $table->unsignedInteger('fond');            // argent déjà dans la caisse le matin
            $table->integer('attendu');                 // calculé par l'application
            $table->unsignedInteger('compte');          // compté à la main
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clotures');
        Schema::dropIfExists('depenses');
    }
};
