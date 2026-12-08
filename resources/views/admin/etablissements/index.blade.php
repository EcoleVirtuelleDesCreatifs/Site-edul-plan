@extends('layouts.app')
@section('title', 'Établissements')
@section('content')
@php $peut = auth()->user()->peut('etablissements.gerer'); @endphp
<div class="panneau-titre mb-4"><h1 class="h3 mb-0">Établissements</h1>
  <div class="d-flex gap-2"><form class="filtres"><select class="form-select form-select-sm" name="statut" data-auto-submit style="width:180px"><option value="">Tous</option>@foreach (\App\Support\Statut::ETABLISSEMENT as $k => $l)<option value="{{ $k }}" @selected(request('statut') === $k)>{{ $l }}</option>@endforeach</select></form>
  @if ($peut)<button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#m-etab"><i class="bi bi-plus-lg me-1"></i>Ajouter</button>@endif</div></div>
<div class="row g-4">
  @forelse ($etablissements as $e)
    <div class="col-md-6 col-xl-4"><div class="panneau h-100"><div class="d-flex justify-content-between align-items-start mb-3"><div class="kpi ico"><i class="bi bi-building"></i></div><div class="d-flex gap-1 align-items-center">{{ badge($e->statut_libelle) }}@if($peut)<button class="btn btn-sm btn-ghost" data-bs-toggle="modal" data-bs-target="#m-etab-{{ $e->id }}" aria-label="Modifier"><i class="bi bi-pencil"></i></button>@endif</div></div>
      <h5 class="mb-1">{{ $e->nom }}</h5><div class="small text-gris fw-bold mb-3">{{ $e->commune }} · {{ $e->niveau }}</div>
      <div class="d-flex justify-content-between small py-2 border-top"><span class="text-gris">Familles EDUPLAN</span><span class="fw-black text-bleu">{{ $e->nb_familles }}</span></div>
      <div class="d-flex justify-content-between small py-2 border-top"><span class="text-gris">Demandes</span><span class="fw-black text-bleu">{{ $e->demandes_count }}</span></div>
      <div class="d-flex justify-content-between small py-2 border-top"><span class="text-gris">Contact</span><span class="fw-bold text-bleu text-end">{{ $e->contact_nom ?: '—' }}@if($e->contact_telephone)<br><a href="tel:{{ $e->contact_telephone }}">{{ $e->contact_telephone }}</a>@endif</span></div>
    </div></div>
  @empty
    <div class="col-12"><div class="panneau">@include('partials.vide', ['icone' => 'bi-building', 'texte' => 'Aucun établissement.'])</div></div>
  @endforelse
</div>
@endsection
@section('modals')
@if ($peut)
  @include('admin.etablissements.form', ['e' => null, 'id' => 'm-etab', 'bag' => 'etab'])
  @foreach ($etablissements as $e)@include('admin.etablissements.form', ['e' => $e, 'id' => 'm-etab-'.$e->id, 'bag' => 'etab'.$e->id])@endforeach
@endif
@endsection
