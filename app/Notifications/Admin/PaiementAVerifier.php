<?php

namespace App\Notifications\Admin;

use App\Models\Paiement;
use App\Notifications\NotificationEduplan;

class PaiementAVerifier extends NotificationEduplan
{
    public function __construct(public Paiement $paiement) {}

    public function toMail(object $n)
    {
        $p = $this->paiement->loadMissing('user', 'plan.enfant', 'echeance');

        return $this->courriel($n, 'Paiement à vérifier · '.$p->user->nom_complet, [
            'intro' => ['Une famille déclare avoir envoyé un paiement. Vérifiez la transaction sur le compte marchand puis confirmez-la ou rejetez-la.'],
            'lignes' => [
                ['Parent', $p->user->nom_complet.' · '.telephone_affiche($p->user->telephone)],
                ['Montant attendu', fcfa($p->montant)],
                ['Moyen', $p->moyen_libelle.' → '.config('eduplan.moyens.'.$p->moyen.'.numero', '—')],
                ['Numéro expéditeur', telephone_affiche($p->telephone)],
                ['Référence de transaction', $p->operateur_reference ?: '—'],
                ['Plan', $p->plan->reference.' · échéance '.$p->echeance->numero],
            ],
            'bouton' => ['Vérifier le paiement', route('admin.paiements.index', ['statut' => 'en_attente'])],
        ]);
    }

    public function toArray(object $n): array
    {
        return ['titre' => 'Paiement à vérifier', 'texte' => $this->paiement->user->nom_complet.' · '.fcfa($this->paiement->montant).' · réf. '.$this->paiement->operateur_reference, 'icone' => 'bi-hourglass-split', 'lien' => route('admin.paiements.index', ['statut' => 'en_attente'])];
    }
}
