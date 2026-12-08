<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Csv;
use Illuminate\Http\Request;

class FamilleController extends Controller
{
    public function index(Request $request)
    {
        $q = User::parents()->with(['enfants', 'plans.echeances'])->withCount('demandes')
            ->when($request->query('q'), function ($q, $t) {
                $t = '%'.$t.'%';
                $q->where(fn ($w) => $w->where('nom', 'like', $t)->orWhere('prenoms', 'like', $t)->orWhere('telephone', 'like', $t)
                    ->orWhere('email', 'like', $t)->orWhere('commune', 'like', $t)
                    ->orWhereHas('enfants', fn ($e) => $e->where('prenoms', 'like', $t)->orWhere('etablissement_nom', 'like', $t)));
            })
            ->orderBy('nom');

        $statut = $request->query('statut');
        // la situation (à jour / en retard) est calculée : on filtre après chargement
        $familles = $q->get()->map(function (User $u) {
            $u->situation_calc = $u->situation();

            return $u;
        })->when($statut, fn ($c) => $c->where('situation_calc', $statut));

        if ($request->query('export') === 'csv') {
            return Csv::telecharger('familles', ['Parent', 'Téléphone', 'E-mail', 'Commune', 'Enfants', 'Plans', 'Payé', 'Reste', 'Situation'],
                $familles->map(fn (User $u) => [$u->nom_complet, $u->telephone, $u->email, $u->commune, $u->enfants->pluck('prenoms')->join(', '),
                    $u->plans->count(), $u->plans->sum(fn ($p) => $p->montantPaye()), $u->plans->sum(fn ($p) => $p->resteAPayer()), $u->situation_calc]));
        }

        $page = max(1, (int) $request->query('page', 1));
        $paginees = new \Illuminate\Pagination\LengthAwarePaginator($familles->forPage($page, 20)->values(), $familles->count(), 20, $page, ['path' => $request->url(), 'query' => $request->query()]);

        return view('admin.familles.index', ['familles' => $paginees]);
    }

    public function show(User $user)
    {
        abort_unless($user->estParent(), 404);
        $user->load(['enfants', 'plans' => fn ($q) => $q->with('echeances', 'enfant')->latest(), 'demandes' => fn ($q) => $q->with('enfant')->latest(),
            'documents' => fn ($q) => $q->latest(), 'paiements' => fn ($q) => $q->with('plan.enfant', 'echeance')->latest()->limit(30)]);

        return view('admin.familles.show', ['f' => $user, 'moyens' => config('eduplan.moyens')]);
    }
}
