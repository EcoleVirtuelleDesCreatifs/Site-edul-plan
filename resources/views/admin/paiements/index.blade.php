@extends('layouts.app')
@section('title', 'Paiements')
@section('content')
<div class="panneau-titre mb-4"><h1 class="h3 mb-0">Paiements</h1>
  <form class="d-flex gap-2 flex-wrap filtres" method="GET">
    <input class="form-control form-control-sm" style="width:200px" name="q" value="{{ request('q') }}" placeholder="Reçu, parent, plan…" aria-label="Rechercher">
    <select class="form-select form-select-sm" style="width:150px" name="statut" data-auto-submit><option value="">Tous les statuts</option>@foreach ($statuts as $k => $l)<option value="{{ $k }}" @selected(request('statut') === $k)>{{ $l }}</option>@endforeach</select>
    <select class="form-select form-select-sm" style="width:160px" name="moyen" data-auto-submit><option value="">Tous les moyens</option>@foreach ($moyens as $k => $m)<option value="{{ $k }}" @selected(request('moyen') === $k)>{{ $m['libelle'] }}</option>@endforeach</select>
    <input type="date" class="form-control form-control-sm" style="width:150px" name="du" value="{{ request('du') }}" aria-label="Du"><input type="date" class="form-control form-control-sm" style="width:150px" name="au" value="{{ request('au') }}" aria-label="Au">
    <button class="btn btn-sm btn-primary" type="submit"><i class="bi bi-search"></i></button>
    @if (request()->hasAny(['q', 'statut', 'moyen', 'du', 'au']))<a class="btn btn-sm btn-ghost" href="{{ url()->current() }}">Effacer</a>@endif
    <a class="btn btn-sm btn-ghost" href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" data-sans-transition><i class="bi bi-download me-1"></i>Exporter</a>
  </form></div>
<div class="row g-3 mb-4">
  <div class="col-sm-4"><div class="kpi"><div class="lib">Encaissé aujourd’hui</div><div class="val">{{ fcfa($kpi['aujourdhui']) }}</div></div></div>
  <div class="col-sm-4"><div class="kpi"><div class="lib">Transactions réussies (30 j)</div><div class="val">{{ $kpi['reussis'] }} / {{ $kpi['total'] }}</div></div></div>
  <div class="col-sm-4"><div class="kpi"><div class="lib">À vérifier (7 j)</div><div class="val {{ $kpi['a_verifier'] ? 'text-danger' : '' }}">{{ $kpi['a_verifier'] }}</div></div></div>
</div>
<div class="panneau">
  @if ($paiements->isEmpty())
    @include('partials.vide', ['icone' => 'bi-cash-coin', 'texte' => 'Aucun paiement.'])
  @else
  <div class="table-responsive"><table class="table table-ep table-hover mb-0">
    <thead><tr><th>Reçu</th><th>Parent</th><th>Plan</th><th class="text-end">Montant</th><th>Moyen</th><th>Date</th><th>Statut</th><th></th></tr></thead><tbody>
    @foreach ($paiements as $p)
      <tr><td class="fw-bold text-bleu">{{ $p->recu_numero ?? '—' }}<div class="small text-gris fw-normal">{{ $p->reference }}</div></td><td><a href="{{ route('admin.familles.show', $p->user) }}">{{ $p->user->nom_complet }}</a></td><td class="small">{{ $p->plan->reference }} · éch. {{ $p->echeance->numero }}</td>
        <td class="text-end fw-black">{{ fcfa($p->montant) }}</td><td>{{ $p->moyen_libelle }}@if($p->passerelle === 'manuel')<div class="small text-gris">saisi par {{ $p->enregistrePar?->prenom }}</div>@endif</td><td class="small">{{ date_fr($p->paye_le ?? $p->created_at, 'heure') }}</td>
        <td>{{ badge($p->statut_libelle) }}@if($p->message)<div class="small text-gris" style="max-width:180px">{{ $p->message }}</div>@endif</td>
        <td class="text-end text-nowrap">
          @if ($p->statut === 'reussi')<a class="btn btn-sm btn-ghost" href="{{ route('admin.paiements.recu', $p) }}" target="_blank" data-sans-transition title="Reçu PDF"><i class="bi bi-file-earmark-pdf"></i></a>
          @elseif ($p->statut === 'en_attente')<form method="POST" action="{{ route('admin.paiements.verifier', $p) }}" class="d-inline">@csrf<button class="btn btn-sm btn-ghost">Vérifier</button></form>@endif
        </td></tr>
    @endforeach
    </tbody></table></div>
  <div class="mt-3">{{ $paiements->links() }}</div>
  @endif
</div>
@endsection
