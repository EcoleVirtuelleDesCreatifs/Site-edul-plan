<?php

namespace App\Services\Sms;

interface SmsSender
{
    /** Envoie un SMS ; renvoie true si la passerelle l'a accepté. */
    public function envoyer(string $telephone, string $message): bool;
}
