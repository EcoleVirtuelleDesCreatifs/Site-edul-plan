<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // parent | admin | analyste | conseiller | recouvrement | lecture
            $table->string('role', 20)->default('parent')->index();
            $table->string('civilite', 5)->nullable();
            $table->string('nom');
            $table->string('prenoms');
            $table->string('email')->unique();
            $table->string('telephone', 20)->nullable()->unique();
            $table->string('whatsapp', 20)->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('nationalite', 40)->nullable();
            $table->string('type_piece', 60)->nullable();
            $table->string('numero_piece', 40)->nullable();
            $table->date('expiration_piece')->nullable();
            $table->string('profession')->nullable();
            $table->string('commune', 60)->nullable();
            $table->string('adresse')->nullable();
            $table->string('employeur')->nullable();
            $table->string('revenus', 60)->nullable();
            $table->boolean('notif_sms')->default(true);
            $table->boolean('notif_whatsapp')->default(true);
            $table->boolean('notif_email')->default(true);
            $table->boolean('notif_rappel')->default(true);
            $table->boolean('newsletter')->default(false);
            $table->string('pin')->nullable();
            $table->string('code_parrain', 20)->nullable();
            $table->string('statut', 20)->default('actif'); // actif | invite | suspendu
            $table->timestamp('telephone_verified_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
