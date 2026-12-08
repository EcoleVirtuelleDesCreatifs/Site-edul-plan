<?php

namespace App\Http\Controllers;

use App\Models\Etablissement;
use App\Services\DemandeService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DemandeController extends Controller
{
    public static function anneesScolaires(): array
    {
        $y = now()->month >= 6 ? now()->year : now()->year - 1;

        return [$y.'-'.($y + 1), ($y + 1).'-'.($y + 2)];
    }

    public function create(Request $request)
    {
        $user = $request->user();

        return view('public.demande', [
            'parent' => $user?->estParent() ? $user : null,
            'enfants' => $user?->estParent() ? $user->enfants()->orderBy('prenoms')->get() : collect(),
            'etablissements' => Etablissement::orderByRaw("statut = 'partenaire' desc")->orderBy('nom')->get(['nom', 'commune', 'statut']),
            'annees' => self::anneesScolaires(),
            'moyens' => collect(config('eduplan.moyens'))->only(parametre('moyens_actifs', []))->except('virement'),
        ]);
    }

    public function store(Request $request, DemandeService $service)
    {
        $min = (int) parametre('versements_min', 2);
        $max = (int) parametre('versements_max', 10);
        $montantMin = (int) parametre('montant_min', 50000);
        $ko = (int) config('eduplan.upload_max_ko');
        $fichier = ['file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:'.$ko];

        $request->merge(['frais_scolarite_n' => montant_saisi($request->input('frais_scolarite'))]);
        $d = $request->validate([
            'enfant_id' => ['nullable', Rule::exists('enfants', 'id')->where('user_id', $request->user()->id)],
            'enfant_nom' => ['required', 'string', 'max:80'],
            'enfant_prenoms' => ['required', 'string', 'max:120'],
            'enfant_naissance' => ['required', 'date', 'before:today'],
            'enfant_sexe' => ['required', 'in:Fille,Garçon'],
            'classe' => ['required', 'string', 'max:40'],
            'lien' => ['nullable', 'string', 'max:40'],
            'etablissement' => ['required', 'string', 'max:150'],
            'etablissement_commune' => ['required', 'string', 'max:60'],
            'annee_scolaire' => ['required', Rule::in(self::anneesScolaires())],
            'frais_scolarite' => ['required', 'string'],
            'frais_scolarite_n' => ['integer', 'min:'.$montantMin, 'max:50000000'],
            'frais_annexes' => ['nullable', 'string'],
            'matricule' => ['nullable', 'string', 'max:40'],
            'nb_versements' => ['required', 'integer', 'between:'.$min.','.$max],
            'frequence' => ['required', 'in:1,2,3'],
            'date_premier_versement' => ['required', 'date', 'after_or_equal:today', 'before:'.now()->addYear()->toDateString()],
            'moyen_prefere' => ['nullable', Rule::in(array_keys(config('eduplan.moyens')))],
            'documents.identite' => array_merge(['required'], $fichier),
            'documents.inscription' => array_merge(['required'], $fichier),
            'documents.revenus' => array_merge(['required'], $fichier),
            'documents.domicile' => array_merge(['nullable'], $fichier),
            'certification' => ['accepted'],
            'cgu' => ['accepted'],
        ], [
            'frais_scolarite_n.min' => 'Le montant minimum d’un plan est de '.fcfa($montantMin).'.',
            'documents.*.max' => 'Fichier trop lourd : 5 Mo maximum.',
            'documents.*.mimes' => 'Format accepté : photo (JPG, PNG, WEBP) ou PDF.',
        ], [
            'documents.identite' => 'pièce d’identité', 'documents.inscription' => 'certificat d’inscription', 'documents.revenus' => 'justificatif de revenus',
            'frais_scolarite_n' => 'frais de scolarité',
        ]);

        $demande = $service->creer($request->user(), $d, $request->file('documents', []));

        $reponse = ['ok' => true, 'reference' => $demande->reference, 'redirection' => route('espace.demandes.show', $demande)];

        return $request->expectsJson() ? response()->json($reponse)
            : redirect()->route('espace.demandes.show', $demande)->with('succes', 'Demande '.$demande->reference.' envoyée.');
    }
}
