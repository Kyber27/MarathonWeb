<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('suivis', function (Blueprint $table) {
            $table->unsignedBigInteger('suiveur_id');
            $table->unsignedBigInteger('suivi_id');
            $table->timestamps();  // Ajout des timestamps

            // Clés étrangères
            $table->foreign('suiveur_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('suivi_id')->references('id')->on('users')->onDelete('cascade');

            // Contrainte d'unicité pour éviter les doublons
           // $table->unique(['suivi_id', 'suiveur_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suivis', function (Blueprint $table) {
            // Supprimer les clés étrangères avant de supprimer la table
            $table->dropForeign(['suiveur_id']);
            $table->dropForeign(['suivi_id']);
        });

        Schema::dropIfExists('suivis');
    }
};

