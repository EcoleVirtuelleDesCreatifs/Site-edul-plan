<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Journal;
use App\Notifications\DocumentTraite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function show(Document $document)
    {
        abort_unless(Storage::disk('local')->exists($document->chemin), 404, 'Fichier introuvable.');

        return Storage::disk('local')->response($document->chemin, $document->nom_original);
    }

    public function statut(Request $request, Document $document)
    {
        $d = $request->validate(['statut' => ['required', 'in:valide,refuse,a_renouveler'], 'commentaire' => ['nullable', 'string', 'max:250']]);
        $document->update($d);
        Journal::noter('document.'.$d['statut'], $request->user()->nom_complet.' a mis à jour « '.$document->libelle.' » ('.$document->statut_libelle.')', 'bi-folder-check text-bleu', $document);
        $document->user->notify(new DocumentTraite($document));

        return back()->with('succes', 'Document : '.$document->statut_libelle.'.');
    }
}
