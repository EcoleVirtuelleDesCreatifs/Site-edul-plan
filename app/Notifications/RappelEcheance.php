<?php

namespace App\Notifications;

use App\Models\Echeance;

class RappelEcheance extends NotificationEduplan
{
    protected bool $avecSms = true;

    public function __construct(public Echeance $echeance) {}

    private function texte(object $n): string
    {
        $e = $this->echeance->loadMissing('plan.enfant');

        return strtr((string) parametre('modele_rappel'), [
            '{prenom}' => $n->prenom ?? '',
            '{montant}' => fcfa($e->montant),
            '{enfant}' => $e->plan->enfant->prenoms,
            '{date}' => date_fr($e->date_echeance),
            '{lien}' => route('espace.plans'),
        ]);
    }

    public function via(object $notifiable): array
    {
        $c = parent::via($notifiable);
        if (! parametre('canal_email', true)) {
            $c = array_values(array_diff($c, ['mail']));
        }
        if (! parametre('canal_sms', true)) {
            $c = array_values(array_diff($c, [\App\Channels\SmsChannel::class]));
        }

        return $c;
    }

    public function toMail(object $n)
    {
        $e = $this->echeance;

        return $this->courriel($n, 'Rappel : échéance du '.date_fr($e->date_echeance), [
            'intro' => [$this->texte($n)],
            'lignes' => [['Élève', $e->plan->enfant->nom_complet], ['Échéance', $e->numero.' sur '.$e->plan->nb_echeances], ['Montant', fcfa($e->montant)], ['Date', date_fr($e->date_echeance)]],
            'bouton' => ['Payer maintenant', route('espace.plans')],
            'fin' => ['Un imprévu ? Contactez-nous avant l’échéance : nous chercherons ensemble une solution.'],
        ]);
    }

    public function toSms(object $n): string
    {
        return $this->texte($n);
    }

    public function toArray(object $n): array
    {
        $e = $this->echeance;

        return ['titre' => 'Échéance dans '.max(0, $e->joursRestants()).' jours', 'texte' => $e->plan->enfant->prenoms.' · '.fcfa($e->montant).' le '.date_fr($e->date_echeance, 'jour'), 'icone' => 'bi-calendar-event', 'lien' => route('espace.plans')];
    }
}
