@extends('layouts.app')
@section('title', 'Mes demandes')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2"><h1 class="h3 mb-0">Mes demandes</h1><a class="btn btn-success" href="{{ route('demande.create') }}"><i class="bi bi-plus-lg me-1"></i>Nouvelle demande</a></div>
<div class="panneau">
  @if ($demandes->isEmpty())
    @include('partials.vide', ['icone' => 'bi-file-earmark-text', 'texte' => 'Vous n’avez pas encore fait de demande.', 'action' => '<a class="btn btn-success" href="'.route('demande.create').'">Faire une demande</a>'])
  @else
  <div class="table-responsive"><table class="table table-ep table-hover mb-0"><thead><tr><th>Référence</th><th>Enfant</th><th>Établissement</th><th class="text-end">Montant</th><th>Versements</th><th>Date</th><th>Statut</th></tr></thead><tbody>
    @foreach ($demandes as $d)
      <tr data-href="{{ route('espace.demandes.show', $d) }}"><td class="fw-bold text-bleu"><a href="{{ route('espace.demandes.show', $d) }}">{{ $d->reference }}</a></td><td>{{ $d->enfant->nom_complet }}</td><td>{{ $d->etablissement_nom }}</td><td class="text-end fw-bold">{{ fcfa($d->montant_total) }}</td><td>{{ $d->nb_versements }}</td><td>{{ date_fr($d->created_at, 'court') }}</td><td>{{ badge($d->statut_libelle) }}</td></tr>
    @endforeach
  </tbody></table></div>
  @endif
</div>
@endsection
