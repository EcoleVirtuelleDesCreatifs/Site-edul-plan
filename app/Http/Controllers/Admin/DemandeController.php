<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Demande;
use App\Services\DemandeService;
use App\Services\Echeancier;
use App\Support\Csv;
use App\Support\Statut;
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    private function requete(Request $request)
    {
        return Demande::with('user', 'enfant')
            ->when($request->query('statut'), fn ($q, $s) => $q->where('statut', $s))
            ->when($request->query('q'), function ($q, $t) {
                $t = '%'.$t.'%';
                $q->where(fn ($w) => $w->where('reference', 'like', $t)->orWhere('etablissement_nom', 'like', $t)
                    ->orWhereHas('user', fn ($u) => $u->where('nom', 'like', $t)->orWhere('prenoms', 'like', $t)->orWhere('telephone', 'like', $t))
                    ->orWhereHas('enfant', fn ($e) => $e->where('nom', 'like', $t)->orWhere('prenoms', 'like', $t)));
            });
    }

    public function index(Request $request)
    {
        if ($request->query('export') === 'csv') {
            $lignes = $this->requete($request)->latest()->cursor()->map(fn (Demande $d) => [
                $d->reference, $d->user->nom_complet, $d->user->telephone, $d->enfant->nom_complet, $d->classe, $d->etablissement_nom,
                $d->montant_total, $d->nb_versements, $d->created_at->format('d/m/Y'), $d->statut_libelle,
            ]);

            return Csv::telecharger('demandes', ['Référence', 'Parent', 'Téléphone', 'Élève', 'Classe', 'Établissement', 'Montant', 'Versements', 'Reçue le', 'Statut'], $lignes);
        }

        return view('admin.demandes.index', [
            'demandes' => $this->requete($request)->latest()->paginate(20)->withQueryString(),
            'statuts' => Statut::DEMANDE,
        ]);
    }

    public function show(Demande $demande)
    {
        $demande->load('user.plans.echeances', 'user.demandes', 'enfant', 'etablissement', 'documents', 'plan.echeances', 'traitePar');
        $frais = Echeancier::fraisService($demande->montant_total);
        $debut = $demande->date_premier_versement->lt(today()) ? today()->addDays(7) : $demande->date_premier_versement;
        $propose = Echeancier::calculer($demande->montant_total, $demande->nb_versements, $debut, $demande->frequence, $frais);

        return view('admin.demandes.show', [
            'd' => $demande,
            'propose' => $propose,
            'frais' => $frais,
            'debut' => $debut,
            'analyse' => $this->analyse($demande),
            'requis' => config('eduplan.documents_demande'),
        ]);
    }

    /** Score indicatif d'aide à la décision (n'engage pas la décision de l'analyste). */
    private function analyse(Demande $d): array
    {
        $score = 50;
        $points = [];
        if ($d->etablissement?->estPartenaire()) { $score += 15; $points[] = ['Établissement partenaire', '+15']; }
        $revenus = ['Moins de 150 000 F CFA' => 120000, '150 000 – 300 000 F CFA' => 225000, '300 000 – 600 000 F CFA' => 450000, 'Plus de 600 000 F CFA' => 700000];
        $mensuel = $d->montant_total / max(1, $d->nb_versements * $d->frequence);
        if (isset($revenus[$d->user->revenus])) {
            $effort = $mensuel / $revenus[$d->user->revenus];
            $delta = $effort < .15 ? 20 : ($effort < .3 ? 5 : -15);
            $score += $delta;
            $points[] = ['Effort mensuel ≈ '.round($effort * 100).' % des revenus déclarés', ($delta > 0 ? '+' : '').$delta];
        }
        $echues = $d->user->plans->flatMap->echeances->filter(fn ($e) => $e->date_echeance->lt(today()));
        if ($echues->isNotEmpty()) {
            $aLHeure = $echues->filter(fn ($e) => $e->payee_le && $e->payee_le->lte($e->date_echeance->copy()->endOfDay()))->count() / $echues->count();
            $delta = (int) round(($aLHeure - .5) * 40);
            $score += $delta;
            $points[] = ['Historique : '.round($aLHeure * 100).' % des échéances payées à temps', ($delta >= 0 ? '+' : '').$delta];
        } else {
            $points[] = ['Nouveau client', '0'];
        }
        $manquants = collect(config('eduplan.documents_demande'))->filter(fn ($c) => $c['requis'])->keys()->diff($d->documents->where('statut', '!=', 'refuse')->pluck('type'));
        if ($manquants->isNotEmpty()) { $score -= 10; $points[] = ['Pièce(s) obligatoire(s) manquante(s)', '-10']; }

        $score = max(0, min(100, $score));

        return ['score' => $score, 'niveau' => $score >= 70 ? 'Faible' : ($score >= 45 ? 'Modéré' : 'Élevé'), 'points' => $points, 'mensuel' => $mensuel];
    }

    public function valider(Request $request, Demande $demande, DemandeService $service)
    {
        abort_unless($demande->estTraitable(), 422, 'Cette demande a déjà été traitée.');
        $d = $request->validate([
            'nb_versements' => ['required', 'integer', 'between:'.parametre('versements_min', 2).','.parametre('versements_max', 10)],
            'frequence' => ['required', 'in:1,2,3'],
            'date_premier_versement' => ['required', 'date', 'after_or_equal:today'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);
        $plan = $service->valider($demande, $request->user(), $d, $d['message'] ?? null);

        return redirect()->route('admin.demandes.show', $demande)->with('succes', 'Plan '.$plan->reference.' validé. La famille est notifiée.');
    }

    public function refuser(Request $request, Demande $demande, DemandeService $service)
    {
        abort_unless($demande->estTraitable(), 422, 'Cette demande a déjà été traitée.');
        $d = $request->validate(['motif' => ['required', 'string', 'max:500']]);
        $service->refuser($demande, $request->user(), $d['motif']);

        return redirect()->route('admin.demandes.show', $demande)->with('succes', 'Demande refusée. La famille est informée.');
    }

    public function piece(Request $request, Demande $demande, DemandeService $service)
    {
        abort_unless($demande->estTraitable(), 422, 'Cette demande a déjà été traitée.');
        $d = $request->validate(['message' => ['required', 'string', 'max:500']]);
        $service->demanderPiece($demande, $request->user(), $d['message']);

        return redirect()->route('admin.demandes.show', $demande)->with('succes', 'Pièce demandée à la famille.');
    }

    public function note(Request $request, Demande $demande)
    {
        $d = $request->validate(['note_interne' => ['nullable', 'string', 'max:2000']]);
        $demande->update($d);

        return back()->with('succes', 'Note interne enregistrée.');
    }
}
