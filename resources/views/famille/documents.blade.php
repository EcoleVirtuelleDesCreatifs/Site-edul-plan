@extends('layouts.app')
@section('title', 'Mes documents')
@section('content')
<h1 class="h3 mb-4">Documents</h1>
<div class="row g-4">
  <div class="col-lg-8"><div class="panneau"><ul class="list-group list-group-flush">
    @forelse ($documents as $d)
      <li class="list-group-item d-flex flex-wrap align-items-center gap-3 py-3"><i class="bi bi-file-earmark-text fs-4 text-bleu"></i>
        <div class="flex-grow-1"><div class="fw-bold text-bleu">{{ $d->libelle }}</div><div class="small text-gris">Envoyé le {{ date_fr($d->created_at, 'court') }}{{ $d->demande ? ' · '.$d->demande->reference : '' }}{{ $d->commentaire ? ' · '.$d->commentaire : '' }}</div></div>
        {{ badge($d->statut_libelle) }}
        <a class="btn btn-sm btn-ghost" href="{{ route('espace.documents.show', $d) }}" target="_blank" data-sans-transition aria-label="Voir"><i class="bi bi-eye"></i></a>
        @if (in_array($d->statut, ['a_renouveler', 'refuse'], true) && $d->commentaire !== 'Remplacé par un nouveau document.')
          <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal-doc" data-remplace="{{ $d->id }}" data-type="{{ $d->type }}">Remplacer</button>
        @endif
      </li>
    @empty
      <li class="list-group-item">@include('partials.vide', ['icone' => 'bi-folder2-open', 'texte' => 'Aucun document pour le moment.'])</li>
    @endforelse
  </ul></div></div>
  <div class="col-lg-4"><button type="button" class="zone-depot d-block w-100 h-100 border-2" data-bs-toggle="modal" data-bs-target="#modal-doc"><i class="bi bi-cloud-arrow-up fs-1 text-bleu d-block mb-2"></i><span class="fw-black text-bleu d-block">Ajouter un document</span><span class="small text-gris">Photo ou PDF, 5 Mo max.</span></button></div>
</div>
@endsection
@section('modals')
<div class="modal fade" id="modal-doc" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:22px">
  <form class="modal-body p-4 needs-validation" method="POST" action="{{ route('espace.documents.store') }}" enctype="multipart/form-data" novalidate>@csrf
    <input type="hidden" name="remplace" id="doc-remplace">
    <h2 class="h4 mb-3">Envoyer un document</h2>
    <div class="mb-3"><label class="form-label">Type de document</label><select class="form-select" name="type" id="doc-type">@foreach (config('eduplan.documents_types') as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
    <div class="mb-3"><label class="form-label">Enfant concerné <span class="text-gris fw-semibold">(si applicable)</span></label><select class="form-select" name="enfant_id"><option value="">—</option>@foreach ($enfants as $e)<option value="{{ $e->id }}">{{ $e->prenoms }}</option>@endforeach</select></div>
    <div class="mb-3"><label class="form-label">Fichier</label><input type="file" name="fichier" class="form-control @error('fichier') is-invalid @enderror" required accept="image/jpeg,image/png,image/webp,application/pdf"><div class="invalid-feedback">{{ $errors->first('fichier') ?: 'Choisissez un fichier (5 Mo max.).' }}</div></div>
    <div class="d-flex justify-content-end gap-2 mt-4"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Annuler</button><button class="btn btn-success" type="submit">Envoyer</button></div>
  </form></div></div></div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('modal-doc').addEventListener('show.bs.modal', (e) => {
    const b = e.relatedTarget; document.getElementById('doc-remplace').value = b?.dataset.remplace || '';
    if (b?.dataset.type) document.getElementById('doc-type').value = b.dataset.type;
  });
  @if ($errors->any()) bootstrap.Modal.getOrCreateInstance('#modal-doc').show(); @endif
});
</script>
@endpush
