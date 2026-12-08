<?php

namespace App\Services\Payment;

use App\Models\Paiement;

/**
 * Paiement par transfert mobile money vers les numéros marchands EDUPLAN (Orange Money, Moov Money).
 * Le parent déclare la référence de la transaction ; l'équipe la vérifie dans le back-office
 * puis confirme (reçu émis) ou rejette le paiement.
 */
class TransfertGateway implements PaymentGateway
{
    public function nom(): string
    {
        return 'transfert';
    }

    public function initier(Paiement $paiement): ResultatPaiement
    {
        return new ResultatPaiement(ResultatPaiement::ATTENTE, message: 'Paiement déclaré. Notre équipe vérifie la transaction : vous recevrez votre reçu par e-mail et SMS dès la confirmation.');
    }

    public function verifier(Paiement $paiement): ResultatPaiement
    {
        // la confirmation se fait manuellement dans le back-office
        return new ResultatPaiement(ResultatPaiement::ATTENTE);
    }
}
