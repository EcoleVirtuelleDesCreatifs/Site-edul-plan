<?php

namespace App\Http\Controllers\Famille;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use Illuminate\Http\Request;

class EspaceController extends Controller
{
    public function dashboard(Request $request)
    {
        $u = $request->user();
        $plans = $u->plans()->with('echeances', 'enfant')->where('statut', '!=', 'suspendu')->get();

        $total = (int) $plans->sum('montant_total');
        $paye = (int) $plans->sum(fn ($p) => $p->montantPaye());
        $prochaine = $plans->where('statut', 'actif')->map->prochaineEcheance()->filter()->sortBy('date_echeance')->first();

        return view('famille.dashboard', [
            'plans' => $plans,
            'total' => $total,
            'paye' => $paye,
            'prochaine' => $prochaine,
            'nbEnfants' => $u->enfants()->count(),
            'derniers' => Paiement::with('plan.enfant', 'echeance')->where('user_id', $u->id)->where('statut', 'reussi')->latest('paye_le')->limit(4)->get(),
            'demandesEnCours' => $u->demandes()->aTraiter()->with('enfant')->latest()->get(),
            'annee' => $plans->first()?->annee_scolaire,
        ]);
    }

    public function plans(Request $request)
    {
        $plans = $request->user()->plans()->with('echeances.paiements', 'enfant.etablissement')->orderByRaw("statut = 'actif' desc")->latest()->get();

        return view('famille.plans', ['plans' => $plans, 'moyens' => $this->moyens()]);
    }

    public static function moyensActifs(): array
    {
        return collect(config('eduplan.moyens'))->only(parametre('moyens_actifs', []))->reject(fn ($m) => $m['guichet'] ?? false)->all();
    }

    private function moyens(): array
    {
        return self::moyensActifs();
    }
}
