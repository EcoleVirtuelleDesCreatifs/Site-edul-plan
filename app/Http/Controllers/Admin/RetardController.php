<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Echeance;
use App\Models\Journal;
use App\Notifications\RelanceRetard;
use Illuminate\Http\Request;

class RetardController extends Controller
{
    private function retards()
    {
        return Echeance::with('plan.user', 'plan.enfant')->where('statut', '!=', 'payee')->whereDate('date_echeance', '<', today())
            ->whereHas('plan', fn ($q) => $q->where('statut', 'actif'))->orderBy('date_echeance');
    }

    public function index()
    {
        return view('admin.retards.index', ['retards' => $this->retards()->get(), 'moyens' => config('eduplan.moyens')]);
    }

    private function envoyer(Echeance $e): void
    {
        $e->plan->user->notify(new RelanceRetard($e));
        $e->update(['relance_envoyee_at' => now(), 'nb_relances' => $e->nb_relances + 1]);
    }

    public function relancer(Request $request, Echeance $echeance)
    {
        $echeance->load('plan.user', 'plan.enfant');
        $this->envoyer($echeance);
        Journal::noter('relance.manuelle', $request->user()->nom_complet.' a relancé '.$echeance->plan->user->nom_complet, 'bi-send text-bleu', $echeance);

        return back()->with('succes', 'Relance envoyée à '.$echeance->plan->user->nom_complet.'.');
    }

    public function relancerTous(Request $request)
    {
        // pas plus d'une relance manuelle par jour et par échéance
        $liste = $this->retards()->get()->filter(fn ($e) => ! $e->relance_envoyee_at || $e->relance_envoyee_at->lt(today()));
        $liste->each(fn ($e) => $this->envoyer($e));
        Journal::noter('relance.groupee', $request->user()->nom_complet.' a relancé '.$liste->count().' famille(s)', 'bi-send text-bleu');

        return back()->with('succes', $liste->count().' relance(s) envoyée(s).');
    }

    public function appel(Request $request, Echeance $echeance)
    {
        $echeance->load('plan.user');
        $echeance->update(['appel_planifie_at' => now()]);
        Journal::noter('relance.appel', $request->user()->nom_complet.' a planifié un appel · '.$echeance->plan->user->nom_complet, 'bi-telephone text-bleu', $echeance);

        return back()->with('succes', 'Appel planifié avec '.$echeance->plan->user->nom_complet.' ('.telephone_affiche($echeance->plan->user->telephone).').');
    }
}
