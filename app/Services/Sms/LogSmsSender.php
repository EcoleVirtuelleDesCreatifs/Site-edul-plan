<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Log;

/** Pilote de développement : les SMS sont écrits dans storage/logs/laravel.log */
class LogSmsSender implements SmsSender
{
    public function envoyer(string $telephone, string $message): bool
    {
        Log::info('[SMS] → '.telephone_affiche($telephone).' : '.$message);

        return true;
    }
}
