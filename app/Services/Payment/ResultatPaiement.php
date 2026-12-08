<?php

namespace App\Services\Payment;

/** Résultat renvoyé par une passerelle de paiement. */
class ResultatPaiement
{
    public const ATTENTE = 'en_attente';
    public const REUSSI = 'reussi';
    public const ECHOUE = 'echoue';

    public function __construct(
        public string $statut,
        public ?string $urlRedirection = null,
        public ?string $message = null,
        public ?string $operateurReference = null,
        public array $donnees = [],
    ) {}
}
