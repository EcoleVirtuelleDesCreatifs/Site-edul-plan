@if ($liste->isEmpty())
  @include('partials.vide', ['icone' => 'bi-inboxes', 'texte' => 'Aucune demande.'])
@else
<div class="table-responsive"><table class="table table-ep table-hover mb-0">
  <thead><tr><th>Référence</th><th>Parent</th><th>Élève</th><th>Établissement</th><th class="text-end">Montant</th><th>Vers.</th><th>Reçue le</th><th>Statut</th><th></th></tr></thead><tbody>
  @foreach ($liste as $d)
    <tr data-href="{{ route('admin.demandes.show', $d) }}"><td class="fw-bold text-bleu">{{ $d->reference }}</td><td><div class="d-flex align-items-center gap-2"><span class="avatar sm bleu">{{ $d->user->initiales }}</span>{{ $d->user->nom_complet }}</div></td>
      <td>{{ $d->enfant->prenoms }} · {{ $d->classe }}</td><td class="small">{{ $d->etablissement_nom }}</td><td class="text-end fw-bold">{{ fcfa($d->montant_total) }}</td><td>{{ $d->nb_versements }}</td>
      <td>{{ date_fr($d->created_at, 'court') }}</td><td>{{ badge($d->statut_libelle) }}</td><td class="text-end"><a class="btn btn-sm btn-ghost" href="{{ route('admin.demandes.show', $d) }}">Ouvrir</a></td></tr>
  @endforeach
  </tbody></table></div>
@endif
