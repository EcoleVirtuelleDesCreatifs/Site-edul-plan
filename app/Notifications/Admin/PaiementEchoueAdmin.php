<?php

namespace App\Notifications\Admin;

use App\Models\Paiement;
use App\Notifications\NotificationEduplan;

class PaiementEchoueAdmin extends NotificationEduplan
{
    public function __construct(public Paiement $paiement) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $n): array
    {
        return ['titre' => 'Paiement échoué', 'texte' => $this->paiement->user->nom_complet.' · '.$this->paiement->moyen_libelle.' · '.fcfa($this->paiement->montant), 'icone' => 'bi-exclamation-triangle', 'lien' => route('admin.paiements.index', ['statut' => 'echoue'])];
    }
}
