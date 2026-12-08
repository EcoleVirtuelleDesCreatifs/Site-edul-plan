@extends('layouts.app')
@section('title', 'Mon espace')
@section('content')
@php $u = auth()->user(); @endphp
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><h1 class="h3 mb-1">Bonjour <span class="text-vert">{{ $u->prenom }}</span> 👋</h1><p class="mb-0 text-gris fw-bold">Voici où en sont les plans de paiement de vos enfants.</p></div><a class="btn btn-success" href="{{ route('demande.create') }}"><i class="bi bi-plus-lg me-1"></i>Nouvelle demande</a></div>

@foreach ($demandesEnCours as $d)
  <div class="alert {{ $d->statut === 'incomplete' ? 'bg-warning-subtle' : 'bg-bleu-10' }} border-0 d-flex flex-wrap gap-3 align-items-center">
    <i class="bi {{ $d->statut === 'incomplete' ? 'bi-folder2-open text-warning' : 'bi-hourglass-split text-bleu' }} fs-4"></i>
    <div class="flex-grow-1"><strong class="text-bleu">Demande {{ $d->reference }} · {{ $d->enfant->prenoms }}</strong> — {{ $d->statut === 'incomplete' ? 'un document est demandé pour poursuivre l’étude.' : 'en cours d’étude par notre équipe.' }}</div>
    <a class="btn btn-sm {{ $d->statut === 'incomplete' ? 'btn-success' : 'btn-ghost' }}" href="{{ route('espace.demandes.show', $d) }}">{{ $d->statut === 'incomplete' ? 'Compléter' : 'Voir' }}</a>
  </div>
@endforeach

<div class="row g-3 mb-4">
  @php
    $kpis = [
      ['bi-calendar-event', '', 'Prochaine échéance', $prochaine ? fcfa($prochaine->montant) : '—', $prochaine ? 'le '.date_fr($prochaine->date_echeance) : 'Tout est réglé'],
      ['bi-check2-circle', 'vert', 'Déjà payé', fcfa($paye), ($total ? round($paye / $total * 100) : 0).' % du total'],
      ['bi-hourglass-split', 'orange', 'Reste à payer', fcfa($total - $paye), $annee ? 'sur l’année '.$annee : 'aucun plan en cours'],
      ['bi-people', '', 'Enfants suivis', $nbEnfants, $plans->where('statut', 'actif')->count().' plan(s) actif(s)'],
    ];
  @endphp
  @foreach ($kpis as [$ico, $cl, $lib, $val, $sous])
    <div class="col-sm-6 col-xl-3"><div class="kpi d-flex gap-3 align-items-center"><div class="ico {{ $cl }}"><i class="bi {{ $ico }}"></i></div><div><div class="lib">{{ $lib }}</div><div class="val">{{ $val }}</div><div class="small text-gris fw-bold">{{ $sous }}</div></div></div></div>
  @endforeach
</div>

<div class="row g-4">
  <div class="col-xl-5"><div class="panneau h-100">
    @if ($prochaine)
      @php $pl = $prochaine->plan; $e = $pl->enfant; $j = $prochaine->joursRestants(); @endphp
      <div class="panneau-titre"><h5>Prochaine échéance</h5>
        @if ($j < 0)<span class="pill rouge">En retard de {{ -$j }} j</span>@elseif ($j <= 7)<span class="pill orange">Dans {{ $j }} jour{{ $j > 1 ? 's' : '' }}</span>@else<span class="pill bleu">Dans {{ $j }} jours</span>@endif</div>
      <div class="d-flex align-items-center gap-3 mb-3"><span class="avatar" style="background:{{ $e->couleur }}">{{ $e->initiales }}</span><div><div class="fw-black text-bleu">{{ $e->nom_complet }}</div><div class="small text-gris fw-bold">{{ $e->classe }} · {{ $e->ecole }}</div></div></div>
      <div class="montant-box mb-3"><span>Échéance {{ $prochaine->numero }}/{{ $pl->nb_echeances }} · {{ date_fr($prochaine->date_echeance) }}</span><strong>{{ fcfa($prochaine->montant) }}</strong></div>
      @if ($pv = $prochaine->paiementEnVerification())
        <div class="alert bg-bleu-10 border-0 mb-0 small"><i class="bi bi-hourglass-split me-1 text-bleu"></i><strong class="text-bleu">Paiement déclaré le {{ date_fr($pv->created_at, 'court') }}</strong> ({{ $pv->moyen_libelle }}, réf. {{ $pv->operateur_reference }}) : vérification en cours. Votre reçu arrivera par e-mail.</div>
      @else
        @include('famille.partials.btn-payer', ['e' => $prochaine, 'plan' => $pl, 'classe' => 'btn-success w-100 btn-lg', 'texte' => '<i class="bi bi-phone me-2"></i>Payer maintenant'])
      @endif
    @elseif ($plans->isEmpty())
      <div class="panneau-titre"><h5>Bienvenue sur EDUPLAN</h5></div>
      <p>Vous n’avez pas encore de plan de paiement. Faites votre première demande : la réponse arrive en quelques jours.</p>
      <a class="btn btn-success w-100" href="{{ route('demande.create') }}">Faire une demande</a>
    @else
      <h5>Toutes les échéances sont réglées 🎉</h5><p class="mb-0">Bravo ! Vos reçus restent disponibles dans « Paiements & reçus ».</p>
    @endif
  </div></div>
  <div class="col-xl-7"><div class="panneau h-100"><div class="panneau-titre"><h5>Plans en cours</h5><a href="{{ route('espace.plans') }}" class="small fw-bold">Tout voir</a></div>
    @forelse ($plans as $p)
      @php $n = $p->nbPayees(); @endphp
      <div class="d-flex flex-wrap align-items-center gap-3 py-3 border-bottom"><span class="avatar sm" style="background:{{ $p->enfant->couleur }}">{{ $p->enfant->initiales }}</span>
        <div style="min-width:160px"><div class="fw-black text-bleu">{{ $p->enfant->prenoms }} · {{ $p->enfant->classe }}</div><div class="small text-gris fw-bold">{{ $n }}/{{ $p->nb_echeances }} réglées · {{ fcfa($p->montant_total) }}</div></div>
        <div class="flex-grow-1" style="min-width:180px">@include('partials.etapes-h', ['n' => $p->nb_echeances, 'payees' => $n])</div></div>
    @empty
      @include('partials.vide', ['icone' => 'bi-calendar2-check', 'texte' => 'Aucun plan pour le moment.'])
    @endforelse
  </div></div>
  <div class="col-12"><div class="panneau"><div class="panneau-titre"><h5>Derniers paiements</h5><a href="{{ route('espace.paiements') }}" class="small fw-bold">Historique</a></div>
    @include('famille.partials.table-paiements', ['liste' => $derniers])
  </div></div>
</div>
@endsection
@section('modals')@include('famille.partials.modal-paiement')@endsection
@push('scripts')<script src="{{ asset('assets/js/paiement.js') }}?v={{ filemtime(public_path('assets/js/paiement.js')) }}" defer></script>@endpush
