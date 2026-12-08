@extends('layouts.app')
@section('title', 'Mes enfants')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2"><h1 class="h3 mb-0">Mes enfants</h1><button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modal-enfant"><i class="bi bi-plus-lg me-1"></i>Ajouter un enfant</button></div>
<div class="row g-4">
@forelse ($enfants as $e)
  @php $p = $e->plans->firstWhere('statut', 'actif') ?? $e->plans->first(); @endphp
  <div class="col-md-6 col-xl-4"><div class="carte-enfant h-100">
    <div class="d-flex align-items-center gap-3 mb-3"><span class="avatar" style="background:{{ $e->couleur }};width:56px;height:56px;font-size:1.2rem">{{ $e->initiales }}</span><div class="flex-grow-1"><div class="fw-black text-bleu fs-5">{{ $e->nom_complet }}</div><div class="small text-gris fw-bold">{{ $e->date_naissance ? 'Né'.($e->sexe === 'Fille' ? 'e' : '').' le '.date_fr($e->date_naissance, 'court') : '' }}</div></div>
      <button class="btn btn-sm btn-ghost" data-bs-toggle="modal" data-bs-target="#modal-enfant-{{ $e->id }}" aria-label="Modifier"><i class="bi bi-pencil"></i></button></div>
    <div class="d-flex justify-content-between small py-2 border-top"><span class="text-gris">Classe</span><span class="fw-bold text-bleu">{{ $e->classe }}</span></div>
    <div class="d-flex justify-content-between small py-2 border-top"><span class="text-gris">Établissement</span><span class="fw-bold text-bleu text-end">{{ $e->ecole }}</span></div>
    <div class="py-3 border-top">
      @if ($p)
        @include('partials.etapes-h', ['n' => $p->nb_echeances, 'payees' => $p->nbPayees()])
        <div class="small fw-bold text-gris mt-2">{{ $p->nbPayees() }}/{{ $p->nb_echeances }} échéances réglées · {{ $p->annee_scolaire }}</div>
      @else
        <span class="pill gris">Aucun plan</span> <a class="small fw-bold ms-2" href="{{ route('demande.create') }}">Faire une demande</a>
      @endif
    </div></div></div>
@empty
  <div class="col-12"><div class="panneau">@include('partials.vide', ['icone' => 'bi-people', 'texte' => 'Aucun enfant enregistré.'])</div></div>
@endforelse
</div>
@endsection

@section('modals')
@include('famille.partials.form-enfant', ['enfant' => null, 'id' => 'modal-enfant', 'bag' => 'enfant'])
@foreach ($enfants as $e)
  @include('famille.partials.form-enfant', ['enfant' => $e, 'id' => 'modal-enfant-'.$e->id, 'bag' => 'enfant'.$e->id])
@endforeach
<datalist id="etabs-enfant">@foreach ($etablissements as $nom)<option value="{{ $nom }}">@endforeach</datalist>
@endsection

@push('scripts')
@foreach (array_merge(['enfant'], $enfants->map(fn ($e) => 'enfant'.$e->id)->all()) as $bag)
  @if ($errors->getBag($bag)->any())
    <script>document.addEventListener('DOMContentLoaded', () => bootstrap.Modal.getOrCreateInstance('#modal-{{ $bag === 'enfant' ? 'enfant' : 'enfant-'.substr($bag, 6) }}').show());</script>
  @endif
@endforeach
@endpush
