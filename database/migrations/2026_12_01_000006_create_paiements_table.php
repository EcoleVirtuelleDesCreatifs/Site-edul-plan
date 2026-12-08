<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique(); // identifiant de transaction
            $table->string('recu_numero', 20)->nullable()->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('echeance_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('montant');
            $table->string('moyen', 30);
            $table->string('telephone', 20)->nullable();
            $table->string('statut', 20)->default('en_attente'); // en_attente | reussi | echoue
            $table->string('operateur_reference')->nullable();
            $table->string('passerelle', 20)->default('simulation');
            $table->text('message')->nullable();
            $table->json('donnees')->nullable();
            $table->foreignId('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('paye_le')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
