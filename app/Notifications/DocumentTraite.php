<?php

namespace App\Notifications;

use App\Models\Document;

class DocumentTraite extends NotificationEduplan
{
    public function __construct(public Document $document) {}

    public function toMail(object $n)
    {
        $ok = $this->document->statut === 'valide';

        return $this->courriel($n, $ok ? 'Document validé' : 'Document à remplacer', [
            'intro' => [$ok ? 'Votre document « '.$this->document->libelle.' » a été vérifié et validé.' : 'Votre document « '.$this->document->libelle.' » ne peut pas être accepté en l’état.'],
            'alerte' => $ok ? null : ($this->document->commentaire ?: 'Merci d’envoyer une version lisible et en cours de validité.'),
            'bouton' => ['Mes documents', route('espace.documents')],
        ]);
    }

    public function toArray(object $n): array
    {
        return ['titre' => $this->document->statut === 'valide' ? 'Document validé' : 'Document à renouveler', 'texte' => $this->document->libelle, 'icone' => 'bi-folder2-open', 'lien' => route('espace.documents')];
    }
}
