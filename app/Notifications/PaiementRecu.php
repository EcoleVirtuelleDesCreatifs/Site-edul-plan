<?php

namespace App\Notifications;

use App\Models\Paiement;
use App\Services\RecuService;

class PaiementRecu extends NotificationEduplan
{
    protected bool $essentiel = true;
    protected bool $avecSms = true;

    public function __construct(public Paiement $paiement) {}

    public function toMail(object $n)
    {
        $p = $this->paiement->loadMissing('plan.enfant', 'plan.echeances', 'echeance');
        $plan = $p->plan;
        $prochaine = $plan->prochaineEcheance();
        $mail = $this->courriel($n, 'Paiement reçu · reçu '.$p->recu_numero, [
            'intro' => ['Merci ! Votre paiement a bien été reçu. Votre reçu est joint à cet e-mail au format PDF.'],
            'lignes' => [
                ['Reçu', $p->recu_numero],
                ['Montant', fcfa($p->montant)],
                ['Élève', $plan->enfant->nom_complet],
                ['Échéance', $p->echeance->numero.' sur '.$plan->nb_echeances],
                ['Moyen', $p->moyen_libelle],
                ['Date', date_fr($p->paye_le, 'heure')],
                ['Avancement', $plan->nbPayees().'/'.$plan->nb_echeances.' échéances réglées'],
            ],
            'fin' => [$prochaine ? 'Prochaine échéance : '.fcfa($prochaine->montant).' le '.date_fr($prochaine->date_echeance).'.' : 'Votre plan est entièrement réglé. Bravo !'],
            'bouton' => ['Voir mes paiements', route('espace.paiements')],
        ]);

        try {
            $recus = app(RecuService::class);
            $mail->attachData($recus->contenu($p), $recus->nomFichier($p), ['mime' => 'application/pdf']);
        } catch (\Throwable $e) {
            report($e);
        }

        return $mail;
    }

    public function toSms(object $n): string
    {
        return 'EDUPLAN : paiement de '.fcfa($this->paiement->montant).' recu. Recu '.$this->paiement->recu_numero.' disponible dans votre espace. Merci !';
    }

    public function toArray(object $n): array
    {
        return ['titre' => 'Reçu disponible', 'texte' => $this->paiement->recu_numero.' · '.fcfa($this->paiement->montant), 'icone' => 'bi-receipt', 'lien' => route('espace.paiements')];
    }
}
