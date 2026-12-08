@extends('layouts.app')
@section('title', 'Demande '.$d->reference)
@section('content')
@php $u = $d->user; $peut = auth()->user()->peut('demandes.decider') && $d->estTraitable(); @endphp
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
  <div><a class="small fw-bold" href="{{ route('admin.demandes.index') }}"><i class="bi bi-arrow-left me-1"></i>Demandes</a>
    <h1 class="h3 mb-1 mt-2">{{ $d->reference }} {{ badge($d->statut_libelle) }}</h1>
    <div class="small text-gris fw-bold">Reçue le {{ date_fr($d->created_at, 'heure') }}@if ($d->traite_le) · traitée le {{ date_fr($d->traite_le, 'heure') }}{{ $d->traitePar ? ' par '.$d->traitePar->nom_complet : '' }}@endif</div></div>
  @if ($peut)
    <div class="d-flex gap-2 flex-wrap">
      <button class="btn btn-ghost" data-bs-toggle="modal" data-bs-target="#m-piece"><i class="bi bi-chat-left-text me-1"></i>Demander une pièce</button>
      <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#m-refus">Refuser</button>
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#m-valider"><i class="bi bi-check-lg me-1"></i>Valider le plan</button>
    </div>
  @endif
</div>

@if ($d->message_famille)<div class="alert bg-bleu-10 border-0 small"><strong class="text-bleu">Message envoyé à la famille :</strong> {{ $d->message_famille }}</div>@endif

<div class="row g-4">
  <div class="col-lg-6"><div class="panneau h-100"><div class="panneau-titre"><h5>Famille</h5><a class="small fw-bold" href="{{ route('admin.familles.show', $u) }}">Fiche famille</a></div>
    @foreach ([['Parent', $u->civilite.' '.$u->nom_complet], ['Téléphone', telephone_affiche($u->telephone)], ['E-mail', $u->email], ['Commune', $u->commune.' · '.$u->adresse], ['Profession', $u->profession.($u->employeur ? ' · '.$u->employeur : '')], ['Revenus déclarés', $u->revenus ?: '—'], ['Pièce', $u->type_piece.' · '.$u->numero_piece.' (exp. '.date_fr($u->expiration_piece, 'court').')'], ['Élève', $d->enfant->nom_complet.' · '.$d->classe.' · '.$d->lien], ['Né(e) le', date_fr($d->enfant->date_naissance, 'court')], ['Établissement', $d->etablissement_nom.' · '.$d->etablissement_commune], ['Année scolaire', $d->annee_scolaire]] as [$k, $v])
      <div class="d-flex justify-content-between small py-1 border-bottom gap-3"><span class="text-gris">{{ $k }}</span><span class="fw-bold text-bleu text-end">{{ $v }}</span></div>
    @endforeach
  </div></div>
  <div class="col-lg-6"><div class="panneau h-100"><div class="panneau-titre"><h5>Analyse</h5><span class="small text-gris fw-bold">Indicative</span></div>
    @php $sc = $analyse['score']; $coul = $sc >= 70 ? '#4A9E2F' : ($sc >= 45 ? '#E39B26' : '#D93B3B'); @endphp
    <div class="d-flex justify-content-between align-items-end mb-1"><span class="fw-bold text-bleu">Risque {{ mb_strtolower($analyse['niveau']) }}</span><span class="fw-black fs-4" style="color:{{ $coul }}">{{ $sc }}/100</span></div>
    <div class="score mb-3"><span style="width:{{ $sc }}%;background:{{ $coul }}"></span></div>
    @foreach ($analyse['points'] as [$lib, $pts])<div class="d-flex justify-content-between small py-1 border-bottom gap-3"><span class="text-gris">{{ $lib }}</span><span class="fw-bold {{ str_starts_with($pts, '-') ? 'text-danger' : 'text-vert' }}">{{ $pts }}</span></div>@endforeach
    <div class="d-flex justify-content-between small py-1 border-bottom"><span class="text-gris">Établissement</span><span class="fw-bold text-bleu">{{ $d->etablissement ? $d->etablissement->statut_libelle : 'Non référencé' }}</span></div>
    <div class="d-flex justify-content-between small py-1"><span class="text-gris">Effort mensuel estimé</span><span class="fw-bold text-bleu">{{ fcfa($analyse['mensuel']) }}</span></div>
    @if ($u->demandes->count() > 1)<div class="small text-gris mt-2"><i class="bi bi-clock-history me-1"></i>{{ $u->demandes->count() - 1 }} autre(s) demande(s) de cette famille.</div>@endif
  </div></div>

  <div class="col-lg-6"><div class="panneau h-100"><h5 class="mb-3">Pièces justificatives</h5>
    <ul class="list-unstyled mb-0">
      @foreach ($requis as $type => $r)
        @if (! $d->documents->where('type', $type)->count())
          <li class="d-flex justify-content-between align-items-center py-2 border-bottom small"><span><i class="bi bi-file-earmark-x {{ $r['requis'] ? 'text-danger' : 'text-gris' }} me-2"></i>{{ $r['libelle'] }}</span>{!! $r['requis'] ? badge('Incomplète') : '<span class="small text-gris">Facultatif</span>' !!}</li>
        @endif
      @endforeach
      @foreach ($d->documents as $doc)
        <li class="py-2 border-bottom small"><div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
          <span><i class="bi bi-file-earmark-check {{ $doc->statut === 'refuse' ? 'text-danger' : 'text-vert' }} me-2"></i>{{ $doc->libelle }} <span class="text-gris">· {{ $doc->taille_lisible }}</span></span>
          <span class="d-flex gap-1 align-items-center">{{ badge($doc->statut_libelle) }}<a href="{{ route('admin.documents.show', $doc) }}" target="_blank" class="btn btn-sm btn-ghost" data-sans-transition>Voir</a>
            @can('demandes.decider')
              <div class="dropdown"><button class="btn btn-sm btn-ghost" data-bs-toggle="dropdown" aria-label="Statut"><i class="bi bi-three-dots"></i></button><div class="dropdown-menu dropdown-menu-end p-2" style="min-width:260px">
                <form method="POST" action="{{ route('admin.documents.statut', $doc) }}">@csrf @method('PUT')
                  <select name="statut" class="form-select form-select-sm mb-2">@foreach (['valide' => 'Validé', 'a_renouveler' => 'À renouveler', 'refuse' => 'Refusé'] as $k => $l)<option value="{{ $k }}" @selected($doc->statut === $k)>{{ $l }}</option>@endforeach</select>
                  <input name="commentaire" class="form-control form-control-sm mb-2" placeholder="Commentaire pour la famille" value="{{ $doc->commentaire }}" maxlength="250">
                  <button class="btn btn-sm btn-success w-100">Enregistrer</button></form></div></div>
            @endcan
          </span></div></li>
      @endforeach
    </ul></div></div>

  <div class="col-lg-6"><div class="panneau h-100">
    @if ($d->plan)
      @php $nx = $d->plan->prochaineEcheance(); @endphp
      <div class="panneau-titre"><h5>Plan {{ $d->plan->reference }}</h5><span class="pill">{{ $d->plan->nbPayees() }}/{{ $d->plan->nb_echeances }} réglées</span></div>
      <ol class="etapes">@foreach ($d->plan->echeances as $x)<li class="{{ $x->etat($nx) }}"><span class="pt"></span><span>{{ date_fr($x->date_echeance, 'court') }}</span><small>{{ fcfa($x->montant) }}</small></li>@endforeach</ol>
    @else
      <strong class="text-bleu d-block mb-2">Échéancier proposé · {{ fcfa($d->montant_total + $frais) }}</strong>
      <div class="small text-gris mb-2">{{ $d->nb_versements }} versements · {{ config('eduplan.frequences.'.$d->frequence) }}{{ $frais ? ' · dont '.fcfa($frais).' de frais' : '' }}</div>
      <ol class="etapes">@foreach (array_slice($propose, 0, 6) as $i => $x)<li class="{{ $i ? 'avenir' : 'cours' }}"><span class="pt"></span><span>{{ date_fr($x['date'], 'court') }}</span><small>{{ fcfa($x['montant']) }}</small></li>@endforeach</ol>
      @if (count($propose) > 6)<div class="small text-gris fw-bold">+ {{ count($propose) - 6 }} autres échéances</div>@endif
    @endif
  </div></div>

  <div class="col-12"><form class="panneau" method="POST" action="{{ route('admin.demandes.note', $d) }}">@csrf @method('PUT')
    <label class="form-label" for="md-note">Note interne <span class="text-gris fw-semibold">(visible uniquement par l’équipe)</span></label>
    <textarea class="form-control mb-2" id="md-note" name="note_interne" rows="2" maxlength="2000">{{ $d->note_interne }}</textarea>
    <button class="btn btn-sm btn-ghost" type="submit">Enregistrer la note</button></form></div>
</div>
@endsection

@section('modals')
@if ($peut)
<div class="modal fade" id="m-valider" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:22px">
  <form class="modal-body p-4" method="POST" action="{{ route('admin.demandes.valider', $d) }}">@csrf
    <h2 class="h4 mb-1">Valider le plan</h2><p class="text-gris small mb-3">Vous pouvez ajuster le plan avant de le confirmer. La famille sera notifiée par e-mail et SMS.</p>
    <div class="row g-3">
      <div class="col-6"><label class="form-label">Versements</label><input type="number" class="form-control" name="nb_versements" value="{{ $d->nb_versements }}" min="{{ parametre('versements_min', 2) }}" max="{{ parametre('versements_max', 10) }}" required></div>
      <div class="col-6"><label class="form-label">Fréquence</label><select class="form-select" name="frequence">@foreach (config('eduplan.frequences') as $k => $l)<option value="{{ $k }}" @selected($d->frequence === $k)>{{ $l }}</option>@endforeach</select></div>
      <div class="col-12"><label class="form-label">Premier versement</label><input type="date" class="form-control" name="date_premier_versement" value="{{ $debut->format('Y-m-d') }}" min="{{ today()->toDateString() }}" required></div>
      <div class="col-12"><label class="form-label">Message à la famille <span class="text-gris fw-semibold">(facultatif)</span></label><textarea class="form-control" name="message" rows="2" maxlength="500"></textarea></div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-4"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Annuler</button><button class="btn btn-success" type="submit"><i class="bi bi-check-lg me-1"></i>Valider et créer le plan</button></div>
  </form></div></div></div>
<div class="modal fade" id="m-refus" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:22px">
  <form class="modal-body p-4" method="POST" action="{{ route('admin.demandes.refuser', $d) }}" data-confirmer="La famille sera informée du refus. Confirmer ?" data-bouton="Refuser" data-danger>@csrf
    <h2 class="h4 mb-3">Refuser la demande</h2>
    <label class="form-label">Motif communiqué à la famille</label><textarea class="form-control" name="motif" rows="3" required maxlength="500" placeholder="Expliquez simplement la raison et, si possible, la marche à suivre."></textarea>
    <div class="d-flex justify-content-end gap-2 mt-4"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Annuler</button><button class="btn btn-danger" type="submit">Refuser</button></div>
  </form></div></div></div>
<div class="modal fade" id="m-piece" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:22px">
  <form class="modal-body p-4" method="POST" action="{{ route('admin.demandes.piece', $d) }}">@csrf
    <h2 class="h4 mb-3">Demander une pièce</h2>
    <label class="form-label">Message à la famille</label><textarea class="form-control" name="message" rows="3" required maxlength="500">Merci d’ajouter </textarea>
    <div class="d-flex justify-content-end gap-2 mt-4"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Annuler</button><button class="btn btn-success" type="submit">Envoyer la demande</button></div>
  </form></div></div></div>
@endif
@endsection
