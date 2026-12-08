<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('enfant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('etablissement_id')->nullable()->constrained()->nullOnDelete();
            $table->string('etablissement_nom');
            $table->string('etablissement_commune', 60)->nullable();
            $table->string('annee_scolaire', 9);
            $table->string('classe', 40)->nullable();
            $table->string('lien', 40)->nullable();
            $table->unsignedBigInteger('frais_scolarite');
            $table->unsignedBigInteger('frais_annexes')->default(0);
            $table->unsignedBigInteger('montant_total');
            $table->unsignedTinyInteger('nb_versements');
            $table->unsignedTinyInteger('frequence')->default(1); // en mois
            $table->date('date_premier_versement');
            $table->string('moyen_prefere', 30)->nullable();
            // en_etude | incomplete | validee | refusee | annulee
            $table->string('statut', 20)->default('en_etude')->index();
            $table->text('message_famille')->nullable();
            $table->text('note_interne')->nullable();
            $table->foreignId('traite_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('traite_le')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
