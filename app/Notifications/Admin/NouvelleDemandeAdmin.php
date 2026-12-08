<?php

namespace App\Notifications\Admin;

use App\Models\Demande;
use App\Notifications\NotificationEduplan;

class NouvelleDemandeAdmin extends NotificationEduplan
{
    public function __construct(public Demande $demande, public bool $completee = false) {}

    public function toMail(object $n)
    {
        $d = $this->demande->loadMissing('user', 'enfant');

        return $this->courriel($n, ($this->completee ? 'Dossier complété ' : 'Nouvelle demande ').$d->reference, [
            'intro' => [$this->completee ? 'La famille a complété son dossier, il est de nouveau à étudier.' : 'Une nouvelle demande de plan de paiement attend son étude.'],
            'lignes' => [['Parent', $d->user->nom_complet], ['Élève', $d->enfant->nom_complet.' · '.$d->classe], ['Établissement', $d->etablissement_nom], ['Montant', fcfa($d->montant_total)], ['Versements', $d->nb_versements]],
            'bouton' => ['Étudier la demande', route('admin.demandes.show', $d)],
        ]);
    }

    public function toArray(object $n): array
    {
        return ['titre' => $this->completee ? 'Dossier complété' : 'Nouvelle demande', 'texte' => $this->demande->reference.' · '.$this->demande->user->nom_complet, 'icone' => 'bi-inboxes', 'lien' => route('admin.demandes.show', $this->demande)];
    }
}
