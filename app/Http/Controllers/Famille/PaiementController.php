<?php

namespace App\Http\Controllers\Famille;

use App\Http\Controllers\Controller;
use App\Models\Echeance;
use App\Models\Paiement;
use App\Services\Payment\PaymentGateway;
use App\Services\PaiementService;
use App\Services\RecuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

class PaiementController extends Controller
{
    public function index(Request $request)
    {
        $paiements = Paiement::with('plan.enfant', 'echeance')->where('user_id', $request->user()->id)
            ->when($request->query('statut'), fn ($q, $s) => $q->where('statut', $s))
            ->latest()->paginate(15)->withQueryString();

        return view('famille.paiements', ['paiements' => $paiements]);
    }

    /** Lance le paiement d'une échéance (appelé en AJAX depuis la fenêtre « Payer »). */
    public function store(Request $request, PaiementService $service, PaymentGateway $passerelle)
    {
        $user = $request->user();
        $moyens = array_keys(EspaceController::moyensActifs());
        $transfert = $passerelle->nom() === 'transfert';
        $d = $request->validate([
            'echeance_id' => ['required', 'integer'],
            'moyen' => ['required', Rule::in($moyens)],
            'telephone' => [Rule::requiredIf(fn () => config("eduplan.moyens.{$request->input('moyen')}.mobile")), 'nullable', 'string', 'max:20'],
            'reference_transaction' => [Rule::requiredIf($transfert), 'nullable', 'string', 'min:4', 'max:60',
                Rule::unique('paiements', 'operateur_reference')->where(fn ($q) => $q->where('statut', '!=', 'echoue'))],
            'pin' => ['required', 'digits:4'],
        ], ['reference_transaction.unique' => 'Cette référence de transaction a déjà été déclarée.'], ['pin' => 'code PIN', 'reference_transaction' => 'référence de transaction']);

        $echeance = Echeance::with('plan')->findOrFail($d['echeance_id']);
        abort_unless($echeance->plan->user_id === $user->id, 404);
        if ($echeance->estPayee()) {
            return response()->json(['message' => 'Cette échéance est déjà réglée.'], 422);
        }
        if ($transfert && $echeance->paiements()->where('statut', 'en_attente')->exists()) {
            return response()->json(['message' => 'Un paiement est déjà en cours de vérification pour cette échéance.'], 422);
        }
        if ($echeance->plan->statut !== 'actif') {
            return response()->json(['message' => 'Ce plan n’accepte pas de paiement pour le moment. Contactez EDUPLAN.'], 422);
        }

        // vérification du code PIN (5 essais par quart d'heure)
        $cle = 'pin:'.$user->id;
        if (RateLimiter::tooManyAttempts($cle, 5)) {
            return response()->json(['message' => 'Trop d’essais. Réessayez dans '.ceil(RateLimiter::availableIn($cle) / 60).' min.'], 429);
        }
        if (! $user->pin || ! Hash::check($d['pin'], $user->pin)) {
            RateLimiter::hit($cle, 900);

            return response()->json(['message' => 'Code PIN incorrect.', 'errors' => ['pin' => ['Code PIN incorrect.']]], 422);
        }
        RateLimiter::clear($cle);

        $tel = $d['telephone'] ?? null;
        if ($tel && ! telephone_valide($tel)) {
            return response()->json(['message' => 'Numéro mobile money invalide.', 'errors' => ['telephone' => ['Numéro burkinabè à 8 chiffres (ex. 70 12 34 56).']]], 422);
        }

        ['paiement' => $p, 'resultat' => $r] = $service->lancer($echeance, $user, $d['moyen'], $tel, $d['reference_transaction'] ?? null);

        return response()->json($this->etat($p) + ['redirection' => $r->urlRedirection, 'message' => $r->message]);
    }

    /** Suivi en direct d'une transaction (la page interroge toutes les 2 secondes). */
    public function statut(Request $request, Paiement $paiement, PaiementService $service)
    {
        abort_unless($paiement->user_id === $request->user()->id, 404);
        $paiement = $service->actualiser($paiement);

        return response()->json($this->etat($paiement));
    }

    private function etat(Paiement $p): array
    {
        $p->loadMissing('plan.echeances');

        return [
            'reference' => $p->reference,
            'statut' => $p->statut,
            'passerelle' => $p->passerelle,
            'message' => $p->message,
            'recu' => $p->recu_numero,
            'url_recu' => $p->recu_numero ? route('espace.recus.show', $p->recu_numero) : null,
            'payees' => $p->plan->echeances->where('statut', 'payee')->count(),
            'total' => $p->plan->echeances->count(),
            'url_statut' => route('espace.paiements.statut', $p->reference),
        ];
    }

    /** Reçu en HTML (fenêtre modale ou page imprimable). */
    public function recu(Request $request, Paiement $paiement)
    {
        abort_unless($paiement->user_id === $request->user()->id && $paiement->statut === 'reussi', 404);
        $paiement->load('user', 'plan.enfant.etablissement', 'plan.echeances', 'echeance');

        return $request->ajax()
            ? view('famille.partials.recu', ['p' => $paiement])
            : view('famille.recu', ['p' => $paiement]);
    }

    public function pdf(Request $request, Paiement $paiement, RecuService $recus)
    {
        abort_unless($paiement->user_id === $request->user()->id && $paiement->statut === 'reussi', 404);

        return $recus->pdf($paiement)->download($recus->nomFichier($paiement));
    }
}
