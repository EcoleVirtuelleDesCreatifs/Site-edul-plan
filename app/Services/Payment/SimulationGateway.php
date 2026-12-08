<?php

namespace App\Services\Payment;

use App\Models\Paiement;

/**
 * Passerelle de démonstration : la transaction est confirmée environ 3 secondes après son lancement,
 * comme si le parent validait la demande sur son téléphone.
 * Astuce de test : un numéro se terminant par « 99 » simule un paiement refusé par l'opérateur.
 */
class SimulationGateway implements PaymentGateway
{
    public function nom(): string
    {
        return 'simulation';
    }

    public function initier(Paiement $paiement): ResultatPaiement
    {
        return new ResultatPaiement(ResultatPaiement::ATTENTE, message: 'Validez le paiement sur votre téléphone…');
    }

    public function verifier(Paiement $paiement): ResultatPaiement
    {
        if ($paiement->created_at->gt(now()->subSeconds(3))) {
            return new ResultatPaiement(ResultatPaiement::ATTENTE);
        }
        if (str_ends_with(telephone_local($paiement->telephone), '99')) {
            return new ResultatPaiement(ResultatPaiement::ECHOUE, message: 'Solde insuffisant ou transaction refusée par l’opérateur (simulation).');
        }

        return new ResultatPaiement(ResultatPaiement::REUSSI, operateurReference: 'SIM'.strtoupper(substr(md5($paiement->reference), 0, 10)));
    }
}
