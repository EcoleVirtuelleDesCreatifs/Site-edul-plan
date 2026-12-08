<?php

namespace App\Notifications;

use App\Models\Demande;
use App\Models\Plan;

class DemandeValidee extends NotificationEduplan
{
    protected bool $essentiel = true;
    protected bool $avecSms = true;

    public function __construct(public Demande $demande, public Plan $plan) {}

    public function toMail(object $n)
    {
        $p = $this->plan->loadMissing('echeances', 'enfant');
        $intro = ['Bonne nouvelle : votre demande '.$this->demande->reference.' est validée. Voici votre plan de paiement.'];
        if ($this->demande->message_famille) {
            $intro[] = 'Message de l’équipe : « '.$this->demande->message_famille.' »';
        }

        return $this->courriel($n, 'Votre plan de paiement est validé', [
            'intro' => $intro,
            'lignes' => [
                ['Plan', $p->reference],
                ['Élève', $p->enfant->nom_complet],
                ['Total', fcfa($p->montant_total).($p->frais_service ? ' (dont '.fcfa($p->frais_service).' de frais)' : '')],
                ['Versements', $p->nb_echeances],
            ],
            'echeancier' => $p->echeances->map(fn ($e) => [date_fr($e->date_echeance), fcfa($e->montant), 'Échéance '.$e->numero])->all(),
            'bouton' => ['Voir mon plan et payer', route('espace.plans')],
            'fin' => ['Vous recevrez un rappel '.parametre('rappel_jours_avant', 3).' jours avant chaque échéance.'],
        ]);
    }

    public function toSms(object $n): string
    {
        $e = $this->plan->echeances->first();

        return 'EDUPLAN : demande '.$this->demande->reference.' validee ! 1re echeance : '.fcfa($e->montant).' le '.date_fr($e->date_echeance, 'court').'. Payez depuis votre espace.';
    }

    public function toArray(object $n): array
    {
        return ['titre' => 'Demande validée 🎉', 'texte' => 'Plan '.$this->plan->reference.' · '.$this->plan->nb_echeances.' versements', 'icone' => 'bi-check-circle', 'lien' => route('espace.plans')];
    }
}
