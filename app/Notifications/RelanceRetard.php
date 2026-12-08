<?php

namespace App\Notifications;

use App\Models\Echeance;

class RelanceRetard extends NotificationEduplan
{
    protected bool $essentiel = true;
    protected bool $avecSms = true;

    public function __construct(public Echeance $echeance) {}

    public function toMail(object $n)
    {
        $e = $this->echeance->loadMissing('plan.enfant');

        return $this->courriel($n, 'Échéance en retard · '.$e->plan->enfant->prenoms, [
            'intro' => ['Sauf erreur de notre part, l’échéance du '.date_fr($e->date_echeance).' n’a pas encore été réglée.'],
            'lignes' => [['Élève', $e->plan->enfant->nom_complet], ['Plan', $e->plan->reference], ['Montant dû', fcfa($e->montant)], ['Retard', $e->joursRetard().' jour(s)']],
            'bouton' => ['Régler maintenant', route('espace.plans')],
            'fin' => ['Si vous rencontrez une difficulté, appelez-nous au '.config('eduplan.contact.telephone').' : nous trouverons une solution ensemble (report, nouveau calendrier).'],
        ]);
    }

    public function toSms(object $n): string
    {
        $e = $this->echeance;

        return 'EDUPLAN : votre echeance de '.fcfa($e->montant).' du '.date_fr($e->date_echeance, 'court').' est en retard. Reglez-la depuis votre espace ou appelez le '.config('eduplan.contact.telephone').'.';
    }

    public function toArray(object $n): array
    {
        $e = $this->echeance;

        return ['titre' => 'Échéance en retard', 'texte' => $e->plan->enfant->prenoms.' · '.fcfa($e->montant).' depuis le '.date_fr($e->date_echeance, 'jour'), 'icone' => 'bi-exclamation-triangle', 'lien' => route('espace.plans')];
    }
}
