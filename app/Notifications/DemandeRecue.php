<?php

namespace App\Notifications;

use App\Models\Demande;

class DemandeRecue extends NotificationEduplan
{
    protected bool $essentiel = true;
    protected bool $avecSms = true;

    public function __construct(public Demande $demande) {}

    public function toMail(object $n)
    {
        $d = $this->demande->loadMissing('enfant');

        return $this->courriel($n, 'Demande '.$d->reference.' bien reçue', [
            'intro' => ['Nous avons bien reçu votre demande de plan de paiement. Notre équipe l’étudie et revient vers vous rapidement (délai indicatif : quelques jours ouvrés).'],
            'lignes' => [
                ['Référence', $d->reference],
                ['Élève', $d->enfant->nom_complet.' · '.$d->classe],
                ['Établissement', $d->etablissement_nom],
                ['Montant', fcfa($d->montant_total)],
                ['Plan souhaité', $d->nb_versements.' versements · '.config('eduplan.frequences.'.$d->frequence)],
            ],
            'bouton' => ['Suivre ma demande', route('espace.demandes.show', $d)],
        ]);
    }

    public function toSms(object $n): string
    {
        return 'EDUPLAN : demande '.$this->demande->reference.' recue. Nous l etudions et vous repondons rapidement.';
    }

    public function toArray(object $n): array
    {
        return ['titre' => 'Demande envoyée', 'texte' => $this->demande->reference.' · en cours d’étude', 'icone' => 'bi-file-earmark-text', 'lien' => route('espace.demandes.show', $this->demande)];
    }
}
