<?php

namespace App\Notifications;

use App\Models\Paiement;

class PaiementEchoue extends NotificationEduplan
{
    public function __construct(public Paiement $paiement) {}

    public function toMail(object $n)
    {
        return $this->courriel($n, 'Votre paiement n’a pas abouti', [
            'intro' => ['Le paiement de '.fcfa($this->paiement->montant).' via '.$this->paiement->moyen_libelle.' n’a pas pu être finalisé. Aucun montant n’a été prélevé par EDUPLAN.'],
            'alerte' => $this->paiement->message,
            'bouton' => ['Réessayer le paiement', route('espace.plans')],
        ]);
    }

    public function toArray(object $n): array
    {
        return ['titre' => 'Paiement non abouti', 'texte' => fcfa($this->paiement->montant).' · '.$this->paiement->moyen_libelle, 'icone' => 'bi-exclamation-triangle', 'lien' => route('espace.plans')];
    }
}
