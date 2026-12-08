<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enfants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('etablissement_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nom');
            $table->string('prenoms');
            $table->date('date_naissance')->nullable();
            $table->string('sexe', 10)->nullable();
            $table->string('classe', 40)->nullable();
            $table->string('etablissement_nom')->nullable();
            $table->string('lien', 40)->nullable();
            $table->string('matricule', 40)->nullable();
            $table->string('couleur', 9)->default('#0B2E6B');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enfants');
    }
};
