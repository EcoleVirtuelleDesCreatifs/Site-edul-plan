<?php

namespace App\Services\Payment;

use App\Models\Paiement;

interface PaymentGateway
{
    public function nom(): string;

    /** Lance la transaction auprès de l'opérateur (push USSD ou page de paiement). */
    public function initier(Paiement $paiement): ResultatPaiement;

    /** Interroge l'opérateur sur l'état de la transaction. */
    public function verifier(Paiement $paiement): ResultatPaiement;
}
