<?php

namespace App\Http\Controllers\Famille;

use App\Http\Controllers\Controller;
use App\Models\Enfant;
use App\Models\Etablissement;
use Illuminate\Http\Request;

class EnfantController extends Controller
{
    public function index(Request $request)
    {
        return view('famille.enfants', [
            'enfants' => $request->user()->enfants()->with(['plans' => fn ($q) => $q->with('echeances')->latest()])->orderBy('prenoms')->get(),
            'etablissements' => Etablissement::orderBy('nom')->pluck('nom'),
        ]);
    }

    private function regles(): array
    {
        return [
            'prenoms' => ['required', 'string', 'max:120'],
            'nom' => ['required', 'string', 'max:80'],
            'date_naissance' => ['required', 'date', 'before:today'],
            'sexe' => ['required', 'in:Fille,Garçon'],
            'classe' => ['required', 'string', 'max:40'],
            'etablissement' => ['required', 'string', 'max:150'],
            'matricule' => ['nullable', 'string', 'max:40'],
        ];
    }

    private function donnees(array $d): array
    {
        $etab = Etablissement::trouver($d['etablissement']);

        return [
            'prenoms' => $d['prenoms'], 'nom' => mb_strtoupper($d['nom']), 'date_naissance' => $d['date_naissance'], 'sexe' => $d['sexe'],
            'classe' => $d['classe'], 'matricule' => $d['matricule'] ?? null,
            'etablissement_id' => $etab?->id, 'etablissement_nom' => $etab?->nom ?? $d['etablissement'],
        ];
    }

    public function store(Request $request)
    {
        $d = $request->validateWithBag('enfant', $this->regles());
        $u = $request->user();
        $u->enfants()->create($this->donnees($d) + ['couleur' => Enfant::couleurPour($u->enfants()->count())]);

        return back()->with('succes', 'Enfant ajouté.');
    }

    public function update(Request $request, Enfant $enfant)
    {
        abort_unless($enfant->user_id === $request->user()->id, 404);
        $d = $request->validateWithBag('enfant'.$enfant->id, $this->regles());
        $enfant->update($this->donnees($d));

        return back()->with('succes', 'Informations de '.$enfant->prenoms.' mises à jour.');
    }
}
