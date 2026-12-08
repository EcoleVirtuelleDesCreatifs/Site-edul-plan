<?php

namespace App\Notifications\Admin;

use App\Notifications\NotificationEduplan;
use Illuminate\Support\Collection;

class AppelsAPlanifier extends NotificationEduplan
{
    /** @param Collection<int, \App\Models\Echeance> $echeances */
    public function __construct(public Collection $echeances) {}

    public function toMail(object $n)
    {
        return $this->courriel($n, $this->echeances->count().' famille(s) à appeler aujourd’hui', [
            'intro' => ['Ces échéances ont dépassé le délai de relance : un appel du conseiller est prévu.'],
            'lignes' => $this->echeances->map(fn ($e) => [$e->plan->user->nom_complet.' · '.telephone_affiche($e->plan->user->telephone), fcfa($e->montant).' · '.$e->joursRetard().' j'])->all(),
            'bouton' => ['Ouvrir les retards', route('admin.retards.index')],
        ]);
    }

    public function toArray(object $n): array
    {
        return ['titre' => $this->echeances->count().' appel(s) à passer', 'texte' => 'Retards au-delà de J+'.parametre('appel_jours_apres', 5), 'icone' => 'bi-telephone', 'lien' => route('admin.retards.index')];
    }
}
