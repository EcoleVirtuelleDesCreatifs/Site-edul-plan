@if ($liste->isEmpty())
  @include('partials.vide', ['icone' => 'bi-receipt', 'texte' => 'Aucun paiement pour le moment.'])
@else
<div class="table-responsive"><table class="table table-ep table-hover mb-0">
  <thead><tr><th>Reçu</th><th>Enfant</th><th>Échéance</th><th>Date</th><th>Moyen</th><th class="text-end">Montant</th>@if($avecStatut ?? false)<th>Statut</th>@endif<th></th></tr></thead>
  <tbody>
  @foreach ($liste as $p)
    <tr><td class="fw-bold text-bleu">{{ $p->recu_numero ?? '—' }}</td><td>{{ $p->plan->enfant->nom_complet }}</td><td>Échéance {{ $p->echeance->numero }}/{{ $p->plan->nb_echeances }}</td>
      <td>{{ date_fr($p->paye_le ?? $p->created_at, 'court') }}</td><td>{{ $p->moyen_libelle }}</td><td class="text-end fw-black">{{ fcfa($p->montant) }}</td>
      @if($avecStatut ?? false)<td>{{ badge($p->statut_libelle) }}</td>@endif
      <td class="text-end">@if ($p->recu_numero)<a class="btn btn-sm btn-ghost" href="{{ route('espace.recus.show', $p->recu_numero) }}" data-recu="{{ route('espace.recus.show', $p->recu_numero) }}"><i class="bi bi-receipt me-1"></i>Reçu</a>@endif</td></tr>
  @endforeach
  </tbody></table></div>
@endif
