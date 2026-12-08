<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Services\PaiementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaiementWebhookController extends Controller
{
    /**
     * Notification serveur à serveur de l'agrégateur.
     * Par sécurité, on ne croit pas le contenu reçu : on réinterroge l'API avec l'identifiant de transaction.
     */
    public function notification(Request $request, string $passerelle, PaiementService $service)
    {
        $reference = $request->input('cpm_trans_id') ?? $request->input('transaction_id');
        Log::info("[Paiement] notification $passerelle", ['reference' => $reference]);

        $paiement = $reference ? Paiement::where('reference', $reference)->first() : null;
        if ($paiement) {
            $service->actualiser($paiement);
        }

        return response()->json(['ok' => true]);
    }

    /** Retour du parent après la page de paiement de l'agrégateur. */
    public function retour(Request $request, string $reference, PaiementService $service)
    {
        $paiement = Paiement::where('reference', $reference)->where('user_id', $request->user()->id)->firstOrFail();
        $paiement = $service->actualiser($paiement);

        return match ($paiement->statut) {
            'reussi' => redirect()->route('espace.paiements')->with('succes', 'Paiement reçu. Reçu '.$paiement->recu_numero.' disponible.')->with('ouvrir_recu', $paiement->recu_numero),
            'echoue' => redirect()->route('espace.plans')->with('erreur', 'Le paiement n’a pas abouti. Vous pouvez réessayer.'),
            default => redirect()->route('espace.plans')->with('info', 'Paiement en cours de confirmation par l’opérateur. Vous serez notifié.'),
        };
    }
}
