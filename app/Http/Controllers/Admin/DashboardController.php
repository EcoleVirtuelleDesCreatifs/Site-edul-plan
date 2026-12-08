<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Demande;
use App\Models\Echeance;
use App\Models\Paiement;
use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $jours = in_array((int) $request->query('periode'), [7, 30, 365], true) ? (int) $request->query('periode') : 30;
        $debut = today()->subDays($jours - 1);

        $encaisse = (int) Paiement::where('statut', 'reussi')->where('paye_le', '>=', $debut)->sum('montant');
        $prevu = (int) Echeance::whereBetween('date_echeance', [$debut, today()])->sum('montant');
        $echues = Echeance::whereDate('date_echeance', '<', today())->count();
        $enRetard = Echeance::where('statut', '!=', 'payee')->whereDate('date_echeance', '<', today())->count();

        // retard du mois précédent, pour la tendance
        $finPrec = today()->subDays(30);
        $echuesPrec = Echeance::whereDate('date_echeance', '<', $finPrec)->count();
        $retardPrec = Echeance::whereDate('date_echeance', '<', $finPrec)->where(fn ($q) => $q->where('statut', '!=', 'payee')->orWhere('payee_le', '>', $finPrec))->count();
        $taux = $echues ? round($enRetard / $echues * 100, 1) : 0;
        $tauxPrec = $echuesPrec ? round($retardPrec / $echuesPrec * 100, 1) : 0;

        // encaissements des 6 derniers mois (millions F CFA)
        $mois = collect(range(5, 0))->map(fn ($i) => today()->startOfMonth()->subMonths($i));
        $graph = [
            'mois' => $mois->map(fn (Carbon $m) => ucfirst($m->locale('fr')->translatedFormat('M')))->values(),
            'encaisse' => $mois->map(fn (Carbon $m) => round(Paiement::where('statut', 'reussi')->whereBetween('paye_le', [$m, $m->copy()->endOfMonth()])->sum('montant') / 1e6, 2))->values(),
            'prevu' => $mois->map(fn (Carbon $m) => round(Echeance::whereBetween('date_echeance', [$m, $m->copy()->endOfMonth()])->sum('montant') / 1e6, 2))->values(),
        ];
        $statuts = ['validee' => 'Validée', 'en_etude' => 'En étude', 'incomplete' => 'Incomplète', 'refusee' => 'Refusée'];
        $donut = collect($statuts)->map(fn ($l, $s) => ['libelle' => $l, 'n' => Demande::where('statut', $s)->count()])->values();

        return view('admin.dashboard', [
            'jours' => $jours,
            'kpi' => [
                'a_traiter' => Demande::aTraiter()->count(),
                'en_etude' => Demande::where('statut', 'en_etude')->count(),
                'plans_actifs' => Plan::where('statut', 'actif')->count(),
                'plans_mois' => Plan::where('created_at', '>=', today()->startOfMonth())->count(),
                'encaisse' => $encaisse,
                'pct_prevu' => $prevu ? (int) round($encaisse / $prevu * 100) : null,
                'taux_retard' => $taux,
                'delta_retard' => round($taux - $tauxPrec, 1),
            ],
            'graph' => $graph,
            'donut' => $donut,
            'aTraiter' => Demande::aTraiter()->with('user', 'enfant')->oldest()->limit(6)->get(),
            'retards' => Echeance::with('plan.user', 'plan.enfant')->where('statut', '!=', 'payee')->whereDate('date_echeance', '<', today())
                ->whereHas('plan', fn ($q) => $q->where('statut', 'actif'))->orderBy('date_echeance')->limit(5)->get(),
        ]);
    }
}
