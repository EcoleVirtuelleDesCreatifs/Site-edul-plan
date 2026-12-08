<?php

namespace App\Http\Controllers\Famille;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\DemandeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();

        return view('famille.documents', [
            'documents' => $u->documents()->with('demande')->latest()->get(),
            'enfants' => $u->enfants()->orderBy('prenoms')->get(),
        ]);
    }

    public function store(Request $request, DemandeService $service)
    {
        $u = $request->user();
        $d = $request->validate([
            'type' => ['required', Rule::in(array_keys(config('eduplan.documents_types')))],
            'enfant_id' => ['nullable', Rule::exists('enfants', 'id')->where('user_id', $u->id)],
            'remplace' => ['nullable', Rule::exists('documents', 'id')->where('user_id', $u->id)],
            'fichier' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:'.config('eduplan.upload_max_ko')],
        ], ['fichier.max' => 'Fichier trop lourd : 5 Mo maximum.', 'fichier.mimes' => 'Format accepté : photo ou PDF.']);

        $enfant = $d['enfant_id'] ? $u->enfants()->find($d['enfant_id']) : null;
        $ancien = $d['remplace'] ? Document::find($d['remplace']) : null;
        $service->stockerDocument($u, $request->file('fichier'), $d['type'], $ancien?->demande, $enfant ?? $ancien?->enfant, $ancien?->libelle);
        if ($ancien) {
            $ancien->update(['statut' => 'refuse', 'commentaire' => 'Remplacé par un nouveau document.']);
        }

        return back()->with('succes', 'Document envoyé pour vérification.');
    }

    public function show(Request $request, Document $document)
    {
        abort_unless($document->user_id === $request->user()->id, 404);
        abort_unless(Storage::disk('local')->exists($document->chemin), 404);

        return Storage::disk('local')->response($document->chemin, $document->nom_original);
    }
}
