@extends('layouts.app')
@section('title', 'Demande '.$d->reference)
@section('content')
@php
  $etapes = ['Envoyée' => true, 'En étude' => true, 'Décision' => in_array($d->statut, ['validee', 'refusee'], true), 'Plan actif' => $d->statut === 'validee'];
@endphp
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2"><div><a class="small fw-bold" href="{{ route('espace.demandes') }}"><i class="bi bi-arrow-left me-1"></i>Mes demandes</a><h1 class="h3 mb-1 mt-2">Demande {{ $d->reference }}</h1><div class="text-gris fw-bold small">Envoyée le {{ date_fr($d->created_at) }} · {{ $d->enfant->nom_complet }}</div></div>{{ badge($d->statut_libelle) }}</div>

<div class="row g-4">
  <div class="col-lg-7">
    @if ($d->statut === 'incomplete')
      <div class="panneau mb-4" style="border-color:#F0D9A8;background:#FFF9EC"><h5 class="mb-2"><i class="bi bi-folder2-open text-warning me-2"></i>Un document est demandé</h5>
        @if ($d->message_famille)<p class="mb-3">« {{ $d->message_famille }} »</p>@endif
        <form method="POST" action="{{ route('espace.demandes.completer', $d) }}" enctype="multipart/form-data" class="row g-2 align-items-end needs-validation" novalidate>@csrf
          <div class="col-md-5"><label class="form-label small">Type</label><select name="type" class="form-select">@foreach (config('eduplan.documents_types') as $k => $l)<option value="{{ $k }}" @selected($k === 'revenus')>{{ $l }}</option>@endforeach</select></div>
          <div class="col-md-7"><label class="form-label small">Fichier (photo ou PDF, 5 Mo max.)</label><input type="file" name="fichier" class="form-control @error('fichier') is-invalid @enderror" required accept="image/jpeg,image/png,image/webp,application/pdf"><div class="invalid-feedback">{{ $errors->first('fichier') ?: 'Choisissez un fichier.' }}</div></div>
          <div class="col-12"><button class="btn btn-success mt-2" type="submit"><i class="bi bi-cloud-arrow-up me-1"></i>Envoyer le document</button></div>
        </form></div>
    @elseif ($d->statut === 'refusee')
      <div class="panneau mb-4" style="border-color:#F2C4C4;background:#FFF5F5"><h5 class="mb-2"><i class="bi bi-x-circle text-danger me-2"></i>Demande non retenue</h5><p class="mb-2">{{ $d->message_famille ?: 'Votre demande n’a pas pu être acceptée.' }}</p><a href="{{ route('home') }}#contact" class="fw-bold">Parler à un conseiller</a></div>
    @elseif ($d->statut === 'validee' && $d->plan)
      <div class="panneau mb-4" style="border-color:#B9DCAB;background:var(--ep-vert-10)"><h5 class="mb-2"><i class="bi bi-check-circle text-vert me-2"></i>Demande validée</h5>
        @if ($d->message_famille)<p class="mb-2">« {{ $d->message_famille }} »</p>@endif
        <p class="mb-3">Votre plan <strong>{{ $d->plan->reference }}</strong> est actif : {{ $d->plan->nb_echeances }} versements, {{ fcfa($d->plan->montant_total) }} au total.</p><a class="btn btn-success btn-sm" href="{{ route('espace.plans') }}">Voir le plan et payer</a></div>
    @endif

    <div class="panneau mb-4"><h5 class="mb-3">Suivi</h5>
      <ol class="etapes">@php $vu = false; @endphp
        @foreach ($etapes as $lib => $ok)
          @php $etat = $ok ? 'ok' : (! $vu ? 'cours' : 'avenir'); if (! $ok) { $vu = true; } @endphp
          <li class="{{ $d->statut === 'refusee' && $lib === 'Plan actif' ? 'avenir' : $etat }}"><span class="pt"></span><span>{{ $lib === 'Décision' && $d->statut === 'refusee' ? 'Décision : non retenue' : $lib }}</span><small>{{ $lib === 'Envoyée' ? date_fr($d->created_at, 'court') : ($lib === 'Décision' && $d->traite_le ? date_fr($d->traite_le, 'court') : '') }}</small></li>
        @endforeach
      </ol></div>

    <div class="panneau"><h5 class="mb-3">Justificatifs</h5>
      <ul class="list-group list-group-flush">
        @forelse ($d->documents as $doc)
          <li class="list-group-item d-flex align-items-center gap-3 py-3 px-0"><i class="bi bi-file-earmark-text fs-4 text-bleu"></i><div class="flex-grow-1"><div class="fw-bold text-bleu">{{ $doc->libelle }}</div><div class="small text-gris">{{ $doc->nom_original }} · {{ $doc->taille_lisible }}</div></div>{{ badge($doc->statut_libelle) }}<a class="btn btn-sm btn-ghost" href="{{ route('espace.documents.show', $doc) }}" target="_blank" data-sans-transition><i class="bi bi-eye"></i></a></li>
        @empty
          <li class="list-group-item px-0 text-gris">Aucun document.</li>
        @endforelse
      </ul></div>
  </div>
  <div class="col-lg-5"><div class="panneau">
    <h5 class="mb-3">Récapitulatif</h5>
    @foreach ([['Élève', $d->enfant->nom_complet], ['Classe', $d->classe], ['Établissement', $d->etablissement_nom], ['Commune', $d->etablissement_commune], ['Année scolaire', $d->annee_scolaire], ['Frais de scolarité', fcfa($d->frais_scolarite)], ['Frais annexes', fcfa($d->frais_annexes)], ['Total', fcfa($d->montant_total)], ['Versements', $d->nb_versements.' · '.config('eduplan.frequences.'.$d->frequence)], ['Premier versement', date_fr($d->date_premier_versement)], ['Moyen préféré', config('eduplan.moyens.'.$d->moyen_prefere.'.libelle', '—')]] as [$k, $v])
      <div class="d-flex justify-content-between small py-2 border-bottom gap-3"><span class="text-gris">{{ $k }}</span><span class="fw-bold text-bleu text-end">{{ $v }}</span></div>
    @endforeach
  </div></div>
</div>
@endsection
