@extends('layouts.app')
@section('title', 'Journal d’activité')
@section('content')
<div class="panneau-titre mb-4"><h1 class="h3 mb-0">Journal d’activité</h1>@include('admin.partials.filtres', ['export' => false])</div>
<div class="panneau"><ul class="list-unstyled mb-0">
  @forelse ($entrees as $j)
    <li class="d-flex gap-3 py-3 border-bottom"><i class="bi {{ $j->icone }} fs-5"></i><div class="flex-grow-1"><div class="fw-bold text-bleu">{{ $j->description }}</div>@if($j->user)<div class="small text-gris">{{ $j->user->nom_complet }}{{ $j->ip ? ' · '.$j->ip : '' }}</div>@endif</div><span class="small text-gris text-nowrap" title="{{ $j->created_at->format('d/m/Y H:i:s') }}">{{ $j->created_at->locale('fr')->diffForHumans() }}</span></li>
  @empty
    <li>@include('partials.vide', ['icone' => 'bi-clock-history', 'texte' => 'Aucune activité.'])</li>
  @endforelse
</ul><div class="mt-3">{{ $entrees->links() }}</div></div>
@endsection
