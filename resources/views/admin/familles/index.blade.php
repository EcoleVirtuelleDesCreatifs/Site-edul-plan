@extends('layouts.app')
@section('title', 'Familles')
@section('content')
<div class="panneau-titre mb-4"><h1 class="h3 mb-0">Familles <span class="text-gris fs-6 fw-bold">· {{ $familles->total() }}</span></h1>@include('admin.partials.filtres', ['statuts' => ['À jour' => 'À jour', 'En retard' => 'En retard', 'En étude' => 'En étude']])</div>
<div class="panneau">
  @if ($familles->isEmpty())
    @include('partials.vide', ['icone' => 'bi-people', 'texte' => 'Aucune famille.'])
  @else
  <div class="table-responsive"><table class="table table-ep table-hover mb-0">
    <thead><tr><th>Parent</th><th>Commune</th><th>Enfant(s)</th><th>Établissement</th><th>Avancement</th><th class="text-end">Reste</th><th>Statut</th><th></th></tr></thead><tbody>
    @foreach ($familles as $f)
      @php $plan = $f->plans->firstWhere('statut', 'actif') ?? $f->plans->first(); @endphp
      <tr data-href="{{ route('admin.familles.show', $f) }}"><td><div class="d-flex align-items-center gap-2"><span class="avatar sm">{{ $f->initiales }}</span><div><span class="fw-bold text-bleu d-block">{{ $f->nom_complet }}</span><span class="small text-gris">{{ telephone_affiche($f->telephone) }}</span></div></div></td>
        <td>{{ $f->commune }}</td><td>{{ $f->enfants->map(fn ($e) => $e->prenoms.' · '.$e->classe)->join(', ') }}</td><td class="small">{{ $f->enfants->map->ecole->unique()->join(', ') }}</td>
        <td style="min-width:160px">@if ($plan)@include('partials.etapes-h', ['n' => $plan->nb_echeances, 'payees' => $plan->nbPayees()])@else<span class="small text-gris">—</span>@endif</td>
        <td class="text-end fw-bold">{{ fcfa($f->plans->sum(fn ($p) => $p->resteAPayer())) }}</td>
        <td>{{ badge($f->situation_calc) }}</td><td class="text-end"><a class="btn btn-sm btn-ghost" href="{{ route('admin.familles.show', $f) }}">Fiche</a></td></tr>
    @endforeach
    </tbody></table></div>
  <div class="mt-3">{{ $familles->links() }}</div>
  @endif
</div>
@endsection
