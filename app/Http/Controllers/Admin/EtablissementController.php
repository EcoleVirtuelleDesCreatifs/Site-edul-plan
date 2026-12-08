<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etablissement;
use App\Models\Journal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EtablissementController extends Controller
{
    public function index(Request $request)
    {
        $etabs = Etablissement::withCount('demandes')
            ->addSelect(['nb_familles' => \App\Models\Enfant::selectRaw('count(distinct user_id)')->whereColumn('etablissement_id', 'etablissements.id')])
            ->when($request->query('statut'), fn ($q, $s) => $q->where('statut', $s))
            ->orderByRaw("statut = 'partenaire' desc")->orderBy('nom')->get();

        return view('admin.etablissements.index', ['etablissements' => $etabs]);
    }

    private function regles(?Etablissement $e = null): array
    {
        return [
            'nom' => ['required', 'string', 'max:150', Rule::unique('etablissements', 'nom')->ignore($e?->id)],
            'commune' => ['required', 'string', 'max:60'],
            'niveau' => ['required', Rule::in(config('eduplan.niveaux'))],
            'statut' => ['required', 'in:partenaire,en_discussion,prospect'],
            'contact_nom' => ['nullable', 'string', 'max:120'],
            'contact_telephone' => ['nullable', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function store(Request $request)
    {
        $e = Etablissement::create($request->validateWithBag('etab', $this->regles()));
        Journal::noter('etablissement.ajout', $request->user()->nom_complet.' a ajouté « '.$e->nom.' »', 'bi-building text-bleu', $e);

        return back()->with('succes', 'Établissement ajouté.');
    }

    public function update(Request $request, Etablissement $etablissement)
    {
        $etablissement->update($request->validateWithBag('etab'.$etablissement->id, $this->regles($etablissement)));
        Journal::noter('etablissement.modif', $request->user()->nom_complet.' a modifié « '.$etablissement->nom.' »', 'bi-building text-bleu', $etablissement);

        return back()->with('succes', 'Établissement mis à jour.');
    }

    public function destroy(Request $request, Etablissement $etablissement)
    {
        if ($etablissement->demandes()->exists()) {
            return back()->with('erreur', 'Impossible : des demandes sont rattachées à cet établissement.');
        }
        Journal::noter('etablissement.suppr', $request->user()->nom_complet.' a supprimé « '.$etablissement->nom.' »', 'bi-trash text-danger');
        $etablissement->delete();

        return back()->with('succes', 'Établissement supprimé.');
    }
}
