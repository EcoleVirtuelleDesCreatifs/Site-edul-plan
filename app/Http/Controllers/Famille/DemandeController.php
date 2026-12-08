<?php

namespace App\Http\Controllers\Famille;

use App\Http\Controllers\Controller;
use App\Models\Demande;
use App\Services\DemandeService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DemandeController extends Controller
{
    public function index(Request $request)
    {
        return view('famille.demandes', ['demandes' => $request->user()->demandes()->with('enfant', 'plan')->latest()->get()]);
    }

    public function show(Request $request, Demande $demande)
    {
        abort_unless($demande->user_id === $request->user()->id, 404);
        $demande->load('enfant', 'documents', 'plan.echeances');

        return view('famille.demande', ['d' => $demande]);
    }

    /** Ajout de pièces sur un dossier incomplet. */
    public function completer(Request $request, Demande $demande, DemandeService $service)
    {
        abort_unless($demande->user_id === $request->user()->id, 404);
        abort_unless($demande->estTraitable(), 403);
        $request->validate([
            'type' => ['required', Rule::in(array_keys(config('eduplan.documents_types')))],
            'fichier' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:'.config('eduplan.upload_max_ko')],
        ], ['fichier.max' => 'Fichier trop lourd : 5 Mo maximum.']);

        $service->stockerDocument($request->user(), $request->file('fichier'), $request->input('type'), $demande, $demande->enfant);
        $service->completer($demande);

        return back()->with('succes', 'Document ajouté. Votre dossier repasse en étude.');
    }
}
