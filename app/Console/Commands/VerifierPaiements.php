<?php

namespace App\Console\Commands;

use App\Models\Paiement;
use App\Services\PaiementService;
use Illuminate\Console\Command;

/** Réinterroge l'opérateur pour les transactions restées « en attente » (webhook perdu, parent qui a fermé la page…). */
class VerifierPaiements extends Command
{
    protected $signature = 'eduplan:paiements';
    protected $description = 'Vérifie les paiements en attente auprès de la passerelle';

    public function handle(PaiementService $service): int
    {
        $n = 0;
        Paiement::where('statut', 'en_attente')->whereNotIn('passerelle', ['manuel', 'transfert'])->where('created_at', '<', now()->subMinutes(2))
            ->each(function (Paiement $p) use ($service, &$n) {
                $p = $service->actualiser($p);
                // au-delà de 2 heures sans réponse, la transaction est abandonnée
                if ($p->statut === 'en_attente' && $p->created_at->lt(now()->subHours(2))) {
                    $service->echouer($p, 'Transaction expirée sans validation.');
                }
                $n++;
            });
        $this->info("$n transaction(s) vérifiée(s).");

        return self::SUCCESS;
    }
}
