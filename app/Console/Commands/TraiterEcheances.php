<?php

namespace App\Console\Commands;

use App\Models\Echeance;
use App\Models\Journal;
use App\Models\User;
use App\Notifications\Admin\AppelsAPlanifier;
use App\Notifications\RappelEcheance;
use App\Notifications\RelanceRetard;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

/**
 * Tâche quotidienne : rappels avant échéance (J-3), relances après retard (J+1), appels conseiller (J+5).
 * Les délais se règlent dans Back-office › Paramètres.
 */
class TraiterEcheances extends Command
{
    protected $signature = 'eduplan:echeances';
    protected $description = 'Envoie les rappels, relances et alertes d’appel des échéances EDUPLAN';

    public function handle(): int
    {
        $jRappel = (int) parametre('rappel_jours_avant', 3);
        $jRelance = (int) parametre('relance_jours_apres', 1);
        $jAppel = (int) parametre('appel_jours_apres', 5);
        $actifs = fn ($q) => $q->where('statut', 'actif');

        // 1. Statut « en retard »
        $retards = Echeance::where('statut', 'a_venir')->whereDate('date_echeance', '<', today())->update(['statut' => 'en_retard']);

        // 2. Rappels avant échéance
        $rappels = Echeance::with('plan.user', 'plan.enfant')->whereHas('plan', $actifs)->impayees()
            ->whereNull('rappel_envoye_at')->whereDate('date_echeance', '>=', today())
            ->whereDate('date_echeance', '<=', today()->addDays($jRappel))->get();
        foreach ($rappels as $e) {
            if ($e->plan->user->notif_rappel) {
                $e->plan->user->notify(new RappelEcheance($e));
            }
            $e->update(['rappel_envoye_at' => now()]);
        }

        // 3. Relances après retard
        $relances = Echeance::with('plan.user', 'plan.enfant')->whereHas('plan', $actifs)->impayees()
            ->whereNull('relance_envoyee_at')->whereDate('date_echeance', '<=', today()->subDays($jRelance))->get();
        foreach ($relances as $e) {
            $e->plan->user->notify(new RelanceRetard($e));
            $e->update(['relance_envoyee_at' => now(), 'nb_relances' => $e->nb_relances + 1]);
        }

        // 4. Appels à planifier pour l'équipe de recouvrement
        $appels = Echeance::with('plan.user')->whereHas('plan', $actifs)->impayees()
            ->whereNull('appel_planifie_at')->whereDate('date_echeance', '<=', today()->subDays($jAppel))->get();
        if ($appels->isNotEmpty()) {
            $equipe = User::equipe()->where('statut', 'actif')->get()->filter->peut('relances.envoyer');
            Notification::send($equipe, new AppelsAPlanifier($appels));
            Echeance::whereIn('id', $appels->pluck('id'))->update(['appel_planifie_at' => now()]);
        }

        if ($rappels->count() + $relances->count() + $appels->count() > 0) {
            Journal::noter('relances.auto', sprintf('Tâche automatique : %d rappel(s), %d relance(s), %d appel(s) à passer', $rappels->count(), $relances->count(), $appels->count()), 'bi-send text-bleu');
        }

        $this->info("Retards marqués : $retards · rappels : {$rappels->count()} · relances : {$relances->count()} · appels : {$appels->count()}");

        return self::SUCCESS;
    }
}
