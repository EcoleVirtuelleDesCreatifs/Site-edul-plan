<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Echeance;
use App\Models\Journal;
use App\Models\Paiement;
use App\Services\PaiementService;
use App\Services\RecuService;
use App\Support\Csv;
use App\Support\Statut;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaiementController extends Controller
{
    private function requete(Request $request)
    {
        return Paiement::with('user', 'plan.enfant', 'echeance')
            ->when($request->query('statut'), fn ($q, $s) => $q->where('statut', $s))
            ->when($request->query('moyen'), fn ($q, $m) => $q->where('moyen', $m))
            ->when($request->query('du'), fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->query('au'), fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->when($request->query('q'), function ($q, $t) {
                $t = '%'.$t.'%';
                $q->where(fn ($w) => $w->where('recu_numero', 'like', $t)->orWhere('reference', 'like', $t)->orWhere('telephone', 'like', $t)
                    ->orWhereHas('user', fn ($u) => $u->where('nom', 'like', $t)->orWhere('prenoms', 'like', $t))
                    ->orWhereHas('plan', fn ($p) => $p->where('reference', 'like', $t)));
            });
    }

    public function index(Request $request)
    {
        if ($request->query('export') === 'csv') {
            return Csv::telecharger('paiements', ['Reçu', 'Transaction', 'Parent', 'Plan', 'Échéance', 'Montant', 'Moyen', 'Téléphone', 'Date', 'Statut'],
                $this->requete($request)->latest()->cursor()->map(fn (Paiement $p) => [$p->recu_numero, $p->reference, $p->user->nom_complet, $p->plan->reference,
                    $p->echeance->numero, $p->montant, $p->moyen_libelle, $p->telephone, $p->created_at->format('d/m/Y H:i'), $p->statut_libelle]));
        }

        return view('admin.paiements.index', [
            'paiements' => $this->requete($request)->latest()->paginate(25)->withQueryString(),
            'kpi' => [
                'aujourdhui' => (int) Paiement::where('statut', 'reussi')->whereDate('paye_le', today())->sum('montant'),
                'reussis' => Paiement::where('statut', 'reussi')->whereDate('created_at', '>=', today()->subDays(29))->count(),
                'total' => Paiement::whereDate('created_at', '>=', today()->subDays(29))->count(),
                'a_verifier' => Paiement::whereIn('statut', ['en_attente', 'echoue'])->whereDate('created_at', '>=', today()->subDays(6))->count(),
            ],
            'statuts' => Statut::PAIEMENT,
            'moyens' => config('eduplan.moyens'),
        ]);
    }

    public function verifier(Paiement $paiement, PaiementService $service)
    {
        $p = $service->actualiser($paiement);

        return back()->with($p->statut === 'reussi' ? 'succes' : 'info', 'Statut opérateur : '.$p->statut_libelle.'.');
    }

    public function recu(Paiement $paiement, RecuService $recus)
    {
        abort_unless($paiement->statut === 'reussi', 404);

        return $recus->pdf($paiement)->stream($recus->nomFichier($paiement));
    }

    /** Enregistrement d'un paiement reçu hors ligne (virement, espèces). */
    public function manuel(Request $request, Echeance $echeance, PaiementService $service)
    {
        abort_if($echeance->estPayee(), 422, 'Échéance déjà réglée.');
        $d = $request->validate([
            'moyen' => ['required', Rule::in(array_keys(config('eduplan.moyens')))],
            'reference_externe' => ['nullable', 'string', 'max:100'],
        ]);
        $p = $service->enregistrerManuel($echeance, $request->user(), $d['moyen'], $d['reference_externe'] ?? null);
        Journal::noter('paiement.manuel', $request->user()->nom_complet.' a enregistré un paiement · '.$p->recu_numero, 'bi-cash text-vert', $p);

        return back()->with('succes', 'Paiement enregistré · reçu '.$p->recu_numero.' envoyé à la famille.');
    }
}
