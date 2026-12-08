<?php

namespace App\Notifications;

use App\Models\Demande;

class PieceManquante extends NotificationEduplan
{
    protected bool $essentiel = true;
    protected bool $avecSms = true;

    public function __construct(public Demande $demande) {}

    public function toMail(object $n)
    {
        return $this->courriel($n, 'Un document manque à votre dossier', [
            'intro' => ['Pour poursuivre l’étude de votre demande '.$this->demande->reference.', nous avons besoin d’un complément.'],
            'alerte' => $this->demande->message_famille,
            'bouton' => ['Compléter mon dossier', route('espace.demandes.show', $this->demande)],
            'fin' => ['Dès réception, votre dossier repasse en étude.'],
        ]);
    }

    public function toSms(object $n): string
    {
        return 'EDUPLAN : un document manque a votre demande '.$this->demande->reference.'. Completez votre dossier depuis votre espace.';
    }

    public function toArray(object $n): array
    {
        return ['titre' => 'Pièce manquante', 'texte' => $this->demande->reference.' · dossier à compléter', 'icone' => 'bi-folder2-open', 'lien' => route('espace.demandes.show', $this->demande)];
    }
}
