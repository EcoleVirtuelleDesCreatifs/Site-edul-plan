<?php

namespace App\Notifications;

use App\Models\Paiement;

class PaiementDeclare extends NotificationEduplan
{
    protected bool $essentiel = true;

    public function __construct(public Paiement $paiement) {}

    public function toMail(object $n)
    {
        $p = $this->paiement->loadMissing('plan.enfant', 'echeance');

        return $this->courriel($n, 'Paiement déclaré, en cours de vérification', [
            'intro' => ['Nous avons bien reçu la déclaration de votre paiement. Notre équipe vérifie la transaction auprès de l’opérateur, généralement sous 24 h ouvrées.'],
            'lignes' => [
                ['Élève', $p->plan->enfant->nom_complet],
                ['Échéance', $p->echeance->numero.' sur '.$p->plan->nb_echeances],
                ['Montant', fcfa($p->montant)],
                ['Moyen', $p->moyen_libelle],
                ['Référence de transaction', $p->operateur_reference ?: '—'],
            ],
            'fin' => ['Dès la confirmation, votre reçu vous sera envoyé par e-mail et restera disponible dans votre espace.'],
            'bouton' => ['Suivre mes paiements', route('espace.paiements')],
        ]);
    }

    public function toArray(object $n): array
    {
        return ['titre' => 'Paiement en vérification', 'texte' => fcfa($this->paiement->montant).' · réf. '.$this->paiement->operateur_reference, 'icone' => 'bi-hourglass-split', 'lien' => route('espace.paiements')];
    }
}
