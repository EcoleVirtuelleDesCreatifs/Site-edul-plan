<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->foreignId('demande_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('enfant_id')->constrained()->cascadeOnDelete();
            $table->string('annee_scolaire', 9);
            $table->unsignedBigInteger('montant_scolarite');
            $table->unsignedBigInteger('frais_service')->default(0);
            $table->unsignedBigInteger('montant_total');
            $table->unsignedTinyInteger('nb_echeances');
            $table->string('statut', 20)->default('actif'); // actif | solde | suspendu
            $table->timestamps();
        });

        Schema::create('echeances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('numero');
            $table->date('date_echeance')->index();
            $table->unsignedBigInteger('montant');
            $table->string('statut', 20)->default('a_venir'); // a_venir | payee | en_retard
            $table->timestamp('payee_le')->nullable();
            $table->timestamp('rappel_envoye_at')->nullable();
            $table->timestamp('relance_envoyee_at')->nullable();
            $table->unsignedTinyInteger('nb_relances')->default(0);
            $table->timestamp('appel_planifie_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('echeances');
        Schema::dropIfExists('plans');
    }
};
