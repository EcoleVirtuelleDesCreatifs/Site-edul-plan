<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages_contact', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('telephone', 30);
            $table->string('email')->nullable();
            $table->string('profil', 40)->nullable();
            $table->text('message')->nullable();
            $table->string('statut', 20)->default('nouveau'); // nouveau | traite
            $table->foreignId('traite_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('parametres', function (Blueprint $table) {
            $table->string('cle')->primary();
            $table->text('valeur')->nullable();
            $table->timestamps();
        });

        Schema::create('journal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 50)->index();
            $table->string('description');
            $table->string('icone', 60)->default('bi-dot text-bleu');
            $table->nullableMorphs('sujet');
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('codes_otp', function (Blueprint $table) {
            $table->id();
            $table->string('identifiant')->index(); // téléphone ou e-mail
            $table->string('usage', 30);           // telephone | admin_2fa
            $table->string('code');                // haché
            $table->unsignedTinyInteger('tentatives')->default(0);
            $table->timestamp('expire_le');
            $table->timestamp('utilise_le')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('codes_otp');
        Schema::dropIfExists('journal');
        Schema::dropIfExists('parametres');
        Schema::dropIfExists('messages_contact');
    }
};
