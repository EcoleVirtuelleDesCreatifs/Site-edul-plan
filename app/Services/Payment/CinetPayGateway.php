<?php

namespace App\Services\Payment;

use App\Models\Paiement;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Agrégateur CinetPay (option de paiement automatique, disponible au Burkina Faso) : Orange Money, Moov Money, carte bancaire.
 * Documentation : https://docs.cinetpay.com
 */
class CinetPayGateway implements PaymentGateway
{
    public function nom(): string
    {
        return 'cinetpay';
    }

    private function canal(string $moyen): string
    {
        return match ($moyen) {
            'carte' => 'CREDIT_CARD',
            'wave' => 'WALLET',
            default => 'MOBILE_MONEY',
        };
    }

    public function initier(Paiement $paiement): ResultatPaiement
    {
        $user = $paiement->user;
        $corps = [
            'apikey' => config('services.cinetpay.api_key'),
            'site_id' => config('services.cinetpay.site_id'),
            'transaction_id' => $paiement->reference,
            'amount' => (int) $paiement->montant,
            'currency' => 'XOF',
            'description' => 'EDUPLAN '.$paiement->plan->reference.' echeance '.$paiement->echeance->numero,
            'notify_url' => route('paiement.notification', ['passerelle' => 'cinetpay']),
            'return_url' => route('paiement.retour', $paiement->reference),
            'channels' => $this->canal($paiement->moyen),
            'lang' => 'fr',
            'customer_name' => $user->prenoms,
            'customer_surname' => $user->nom,
            'customer_email' => $user->email,
            'customer_phone_number' => '+226'.telephone_local($paiement->telephone ?: $user->telephone),
            'customer_address' => $user->adresse ?: 'Ouagadougou',
            'customer_city' => $user->commune ?: 'Ouagadougou',
            'customer_country' => 'BF',
            'customer_state' => 'BF',
            'customer_zip_code' => '00226',
            'metadata' => $paiement->reference,
        ];

        try {
            $r = Http::timeout(30)->acceptJson()->post(config('services.cinetpay.base_url').'/payment', $corps);
            $json = $r->json() ?? [];
            if (($json['code'] ?? null) === '201' && ! empty($json['data']['payment_url'])) {
                return new ResultatPaiement(ResultatPaiement::ATTENTE, urlRedirection: $json['data']['payment_url'], donnees: $json['data']);
            }
            Log::error('[CinetPay] initialisation refusée', $json);

            return new ResultatPaiement(ResultatPaiement::ECHOUE, message: $json['description'] ?? $json['message'] ?? 'Initialisation du paiement impossible.');
        } catch (\Throwable $e) {
            Log::error('[CinetPay] '.$e->getMessage());

            return new ResultatPaiement(ResultatPaiement::ECHOUE, message: 'Service de paiement momentanément indisponible.');
        }
    }

    public function verifier(Paiement $paiement): ResultatPaiement
    {
        try {
            $r = Http::timeout(30)->acceptJson()->post(config('services.cinetpay.base_url').'/payment/check', [
                'apikey' => config('services.cinetpay.api_key'),
                'site_id' => config('services.cinetpay.site_id'),
                'transaction_id' => $paiement->reference,
            ]);
            $data = $r->json('data') ?? [];
            $statut = strtoupper((string) ($data['status'] ?? ''));

            return match ($statut) {
                'ACCEPTED' => new ResultatPaiement(ResultatPaiement::REUSSI, operateurReference: $data['operator_id'] ?? null, donnees: $data),
                'REFUSED', 'CANCELED', 'CANCELLED' => new ResultatPaiement(ResultatPaiement::ECHOUE, message: $r->json('message') ?? 'Paiement refusé.', donnees: $data),
                default => new ResultatPaiement(ResultatPaiement::ATTENTE, donnees: $data),
            };
        } catch (\Throwable $e) {
            Log::error('[CinetPay] vérification : '.$e->getMessage());

            return new ResultatPaiement(ResultatPaiement::ATTENTE);
        }
    }
}
