<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Passerelle HTTP générique (à adapter au fournisseur retenu : Orange SMS API, Infobip, Twilio, LeTexto…).
 * Envoie un POST JSON {to, from, message} avec un jeton Bearer.
 */
class HttpSmsSender implements SmsSender
{
    public function envoyer(string $telephone, string $message): bool
    {
        $url = config('services.sms.http.url');
        if (! $url) {
            Log::warning('[SMS] SMS_HTTP_URL non configurée, message non envoyé.');

            return false;
        }
        try {
            $r = Http::withToken((string) config('services.sms.http.token'))->timeout(15)->acceptJson()->post($url, [
                'to' => '+226'.telephone_local($telephone),
                'from' => config('services.sms.sender'),
                'message' => $message,
            ]);

            if (! $r->successful()) {
                Log::error('[SMS] Échec passerelle', ['statut' => $r->status(), 'corps' => $r->body()]);
            }

            return $r->successful();
        } catch (\Throwable $e) {
            Log::error('[SMS] '.$e->getMessage());

            return false;
        }
    }
}
