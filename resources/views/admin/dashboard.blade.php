@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><h1 class="h3 mb-1">Tableau de bord</h1><p class="mb-0 text-gris fw-bold">Activité du {{ date_fr(now()) }}</p></div>
  <div class="btn-group" role="group" aria-label="Période">@foreach ([7 => '7 j', 30 => '30 j', 365 => 'Année'] as $v => $l)<a class="btn btn-sm {{ $jours === $v ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('admin.dashboard', ['periode' => $v]) }}">{{ $l }}</a>@endforeach</div></div>
@php $aVerifier = \App\Models\Paiement::where('statut', 'en_attente')->where('passerelle', 'transfert')->count(); @endphp
@if ($aVerifier)
  <div class="alert bg-bleu-10 border-0 d-flex flex-wrap gap-3 align-items-center"><i class="bi bi-hourglass-split fs-4 text-bleu"></i><div class="flex-grow-1"><strong class="text-bleu">{{ $aVerifier }} paiement(s) Orange Money / Moov Money à vérifier.</strong> Contrôlez les transactions sur les comptes marchands puis confirmez-les pour émettre les reçus.</div><a class="btn btn-sm btn-primary" href="{{ route('admin.paiements.index', ['statut' => 'en_attente']) }}">Vérifier</a></div>
@endif
<div class="row g-3 mb-4">
  @php
    $d = $kpi['delta_retard'];
    $cartes = [
      ['bi-inboxes', 'orange', 'Demandes à traiter', $kpi['a_traiter'], $kpi['en_etude'].' en étude', 'text-gris', route('admin.demandes.index', ['statut' => 'en_etude'])],
      ['bi-calendar2-check', 'vert', 'Plans actifs', $kpi['plans_actifs'], '▲ +'.$kpi['plans_mois'].' ce mois', 'text-vert', null],
      ['bi-cash-stack', '', 'Encaissé ('.($jours === 365 ? '1 an' : $jours.' j').')', fcfa($kpi['encaisse']), $kpi['pct_prevu'] !== null ? $kpi['pct_prevu'].' % du prévu' : 'aucune échéance prévue', 'text-gris', route('admin.paiements.index')],
      ['bi-exclamation-triangle', 'rouge', 'Taux de retard', number_format($kpi['taux_retard'], 1, ',', ' ').' %', ($d <= 0 ? '▼ ' : '▲ ').number_format(abs($d), 1, ',', ' ').' pt vs mois dernier', $d <= 0 ? 'text-vert' : 'text-danger', route('admin.retards.index')],
    ];
  @endphp
  @foreach ($cartes as [$ico, $cl, $lib, $val, $sous, $clSous, $url])
    <div class="col-sm-6 col-xl-3"><div class="kpi position-relative"><div class="d-flex justify-content-between mb-2"><div class="lib">{{ $lib }}</div><div class="ico {{ $cl }}"><i class="bi {{ $ico }}"></i></div></div><div class="val">{{ $val }}</div><div class="small fw-bold {{ $clSous }}">{{ $sous }}</div>@if($url)<a href="{{ $url }}" class="stretched-link" aria-label="{{ $lib }}"></a>@endif</div></div>
  @endforeach
</div>
<div class="row g-4 mb-4">
  <div class="col-xl-8"><div class="panneau h-100"><div class="panneau-titre"><h5>Encaissements (millions F CFA)</h5><span class="small text-gris fw-bold">Réalisé vs prévu · 6 mois</span></div><div style="height:300px"><canvas id="a-chart" aria-label="Graphique des encaissements" role="img"></canvas></div></div></div>
  <div class="col-xl-4"><div class="panneau h-100"><div class="panneau-titre"><h5>Statut des demandes</h5></div><div style="height:220px"><canvas id="a-donut" aria-label="Répartition des demandes" role="img"></canvas></div>
    <div class="mt-3">@foreach ($donut as $i => $s)<div class="d-flex justify-content-between small py-1"><span><span class="d-inline-block rounded-circle me-2" style="width:10px;height:10px;background:{{ ['#4A9E2F', '#0B2E6B', '#E39B26', '#D93B3B'][$i] }}"></span>{{ $s['libelle'] }}</span><strong class="text-bleu">{{ $s['n'] }}</strong></div>@endforeach</div></div></div>
</div>
<div class="row g-4">
  <div class="col-xl-8"><div class="panneau"><div class="panneau-titre"><h5>Demandes à traiter</h5><a class="small fw-bold" href="{{ route('admin.demandes.index') }}">Toutes les demandes</a></div>@include('admin.partials.table-demandes', ['liste' => $aTraiter])</div></div>
  <div class="col-xl-4"><div class="panneau"><div class="panneau-titre"><h5>Retards de paiement</h5><a class="small fw-bold" href="{{ route('admin.retards.index') }}">Relances</a></div>
    @forelse ($retards as $r)
      <div class="d-flex justify-content-between align-items-center py-2 border-bottom"><div><a class="fw-bold text-bleu" href="{{ route('admin.familles.show', $r->plan->user) }}">{{ $r->plan->user->nom_complet }}</a><div class="small text-gris">{{ fcfa($r->montant) }} · échéance {{ date_fr($r->date_echeance, 'court') }}</div></div><span class="pill {{ $r->joursRetard() > 5 ? 'rouge' : 'orange' }}">{{ $r->joursRetard() }} j</span></div>
    @empty
      @include('partials.vide', ['icone' => 'bi-emoji-smile', 'texte' => 'Aucun retard. Bravo !'])
    @endforelse
  </div></div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/vendor/chartjs/chart.umd.min.js') }}" defer></script>
<script id="donnees-graph" type="application/json">{!! json_encode(['graph' => $graph, 'donut' => $donut], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) !!}</script>
<script src="{{ asset('assets/js/admin.js') }}?v={{ filemtime(public_path('assets/js/admin.js')) }}" defer></script>
@endpush
