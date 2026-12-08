<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('demande_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('enfant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 30)->default('autre');
            $table->string('libelle');
            $table->string('chemin');
            $table->string('nom_original');
            $table->string('mime', 100)->nullable();
            $table->unsignedInteger('taille')->default(0);
            // en_attente | valide | refuse | a_renouveler
            $table->string('statut', 20)->default('en_attente');
            $table->string('commentaire')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
