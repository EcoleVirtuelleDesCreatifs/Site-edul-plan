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
  <div class="col-sm-4"><div class="kpi position-relative"><a class="stretched-link" href="{{ route('admin.paiements.index', ['statut' => 'en_attente']) }}" aria-label="Paiements à vérifier"></a><div class="lib">À vérifier</div><div class="val {{ $kpi['a_verifier'] ? 'text-danger' : '' }}">{{ $kpi['a_verifier'] }}</div></div></div>
</div>
<div class="panneau">
  @if ($paiements->isEmpty())
    @include('partials.vide', ['icone' => 'bi-cash-coin', 'texte' => 'Aucun paiement.'])
  @else
  <div class="table-responsive"><table class="table table-ep table-hover mb-0">
    <thead><tr><th>Reçu</th><th>Parent</th><th>Plan</th><th class="text-end">Montant</th><th>Moyen</th><th>Date</th><th>Statut</th><th></th></tr></thead><tbody>
    @foreach ($paiements as $p)
      <tr><td class="fw-bold text-bleu">{{ $p->recu_numero ?? '—' }}<div class="small text-gris fw-normal">{{ $p->reference }}</div></td><td><a href="{{ route('admin.familles.show', $p->user) }}">{{ $p->user->nom_complet }}</a></td><td class="small">{{ $p->plan->reference }} · éch. {{ $p->echeance->numero }}</td>
        <td class="text-end fw-black">{{ fcfa($p->montant) }}</td><td>{{ $p->moyen_libelle }}@if($p->passerelle === 'transfert')<div class="small text-gris">de {{ telephone_affiche($p->telephone) }}<br>réf. <strong class="text-bleu">{{ $p->operateur_reference }}</strong></div>@endif @if($p->passerelle === 'manuel')<div class="small text-gris">saisi par {{ $p->enregistrePar?->prenom }}</div>@endif</td><td class="small">{{ date_fr($p->paye_le ?? $p->created_at, 'heure') }}</td>
        <td>{{ badge($p->statut_libelle) }}@if($p->message)<div class="small text-gris" style="max-width:180px">{{ $p->message }}</div>@endif</td>
        <td class="text-end text-nowrap">
          @if ($p->statut === 'reussi')<a class="btn btn-sm btn-ghost" href="{{ route('admin.paiements.recu', $p) }}" target="_blank" data-sans-transition title="Reçu PDF"><i class="bi bi-file-earmark-pdf"></i></a>
          @elseif ($p->statut === 'en_attente' && $p->passerelle === 'transfert')
            @can('paiements.gerer')
              <form method="POST" action="{{ route('admin.paiements.confirmer', $p) }}" class="d-inline" data-confirmer="Vous avez retrouvé la transaction {{ $p->operateur_reference }} de {{ fcfa($p->montant) }} sur le compte {{ $p->moyen_libelle }} ? Le reçu sera envoyé à la famille." data-bouton="Confirmer">@csrf<button class="btn btn-sm btn-success"><i class="bi bi-check-lg me-1"></i>Confirmer</button></form>
              <button class="btn btn-sm btn-ghost text-danger" data-bs-toggle="modal" data-bs-target="#m-rejet" data-action="{{ route('admin.paiements.rejeter', $p) }}" data-libelle="{{ $p->user->nom_complet }} · {{ fcfa($p->montant) }} · réf. {{ $p->operateur_reference }}">Rejeter</button>
            @else<span class="small text-gris">À vérifier</span>@endcan
          @elseif ($p->statut === 'en_attente')<form method="POST" action="{{ route('admin.paiements.verifier', $p) }}" class="d-inline">@csrf<button class="btn btn-sm btn-ghost">Vérifier</button></form>@endif
        </td></tr>
    @endforeach
    </tbody></table></div>
  <div class="mt-3">{{ $paiements->links() }}</div>
  @endif
</div>
@endsection
@section('modals')
@can('paiements.gerer')
<div class="modal fade" id="m-rejet" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:22px">
  <form class="modal-body p-4" method="POST" id="f-rejet">@csrf
    <h2 class="h4 mb-1">Rejeter le paiement déclaré</h2><p class="small text-gris mb-3" id="m-rejet-lib"></p>
    <label class="form-label">Motif communiqué à la famille</label>
    <select class="form-select mb-2" id="m-rejet-choix"><option>Transaction introuvable sur notre compte marchand.</option><option>Montant reçu différent du montant de l’échéance.</option><option>Référence de transaction incorrecte.</option></select>
    <textarea class="form-control" name="motif" id="m-rejet-motif" rows="2" maxlength="250" required>Transaction introuvable sur notre compte marchand.</textarea>
    <div class="d-flex justify-content-end gap-2 mt-4"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Annuler</button><button class="btn btn-danger" type="submit">Rejeter</button></div>
  </form></div></div></div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('m-rejet').addEventListener('show.bs.modal', (e) => { const b = e.relatedTarget; document.getElementById('f-rejet').action = b.dataset.action; document.getElementById('m-rejet-lib').textContent = b.dataset.libelle; });
  document.getElementById('m-rejet-choix').addEventListener('change', (e) => { document.getElementById('m-rejet-motif').value = e.target.value; });
});
</script>
@endpush
@endcan
@endsection
