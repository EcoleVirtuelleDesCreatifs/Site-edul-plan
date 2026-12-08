@extends('layouts.app')
@section('title', 'Plans & échéances')
@section('content')
<h1 class="h3 mb-4">Plans & échéances</h1>
@forelse ($plans as $p)
  @php $nx = $p->prochaineEcheance(); $e = $p->enfant; @endphp
  <div class="panneau mb-4"><div class="panneau-titre"><div class="d-flex align-items-center gap-3"><span class="avatar" style="background:{{ $e->couleur }}">{{ $e->initiales }}</span><div><h5>{{ $e->nom_complet }} · {{ $e->classe }}</h5><div class="small text-gris fw-bold">{{ $p->reference }} · {{ $e->ecole }} · {{ $p->annee_scolaire }}</div></div></div>
    <div class="d-flex gap-2 align-items-center">@if ($p->statut !== 'actif'){{ badge($p->statut_libelle) }}@endif<span class="pill">{{ $p->nbPayees() }}/{{ $p->nb_echeances }} réglées · {{ fcfa($p->montant_total) }}</span></div></div>
    <div class="row g-4"><div class="col-lg-5">
      <ol class="etapes">@foreach ($p->echeances as $x)<li class="{{ $x->etat($nx) }}"><span class="pt"></span><span>{{ date_fr($x->date_echeance) }}<br><span class="small text-gris fw-semibold">{{ fcfa($x->montant) }}</span></span><small>{{ $x->libelle($nx) }}</small></li>@endforeach</ol>
      <div class="small text-gris fw-bold mt-2">Payé {{ fcfa($p->montantPaye()) }} · reste {{ fcfa($p->resteAPayer()) }}</div>
    </div>
    <div class="col-lg-7"><div class="table-responsive"><table class="table table-ep mb-0"><thead><tr><th>#</th><th>Date</th><th class="text-end">Montant</th><th>Statut</th><th></th></tr></thead><tbody>
      @foreach ($p->echeances as $x)
        <tr><td>{{ $x->numero }}</td><td>{{ date_fr($x->date_echeance, 'court') }}</td><td class="text-end fw-black">{{ fcfa($x->montant) }}</td><td>{{ badge($x->libelle($nx)) }}</td>
          <td class="text-end">
            @if ($x->estPayee())
              @php $pr = $x->paiements->firstWhere('statut', 'reussi'); @endphp
              @if ($pr)<a class="btn btn-sm btn-ghost" href="{{ route('espace.recus.show', $pr->recu_numero) }}" data-recu="{{ route('espace.recus.show', $pr->recu_numero) }}">Reçu</a>@endif
            @elseif ($pv = $x->paiementEnVerification())
              <span class="small text-gris fw-bold" title="Référence {{ $pv->operateur_reference }}"><i class="bi bi-hourglass-split me-1"></i>Déclaré le {{ date_fr($pv->created_at, 'court') }}</span>
            @elseif ($p->statut === 'actif')
              @include('famille.partials.btn-payer', ['e' => $x, 'plan' => $p, 'classe' => 'btn-sm '.($nx && $nx->id === $x->id ? 'btn-success' : 'btn-ghost'), 'texte' => $nx && $nx->id === $x->id ? 'Payer' : 'Payer en avance'])
            @endif
          </td></tr>
      @endforeach
    </tbody></table></div></div></div></div>
@empty
  <div class="panneau">@include('partials.vide', ['icone' => 'bi-calendar2-check', 'texte' => 'Vous n’avez pas encore de plan de paiement.', 'action' => '<a class="btn btn-success" href="'.route('demande.create').'">Faire une demande</a>'])</div>
@endforelse
@if ($plans->isNotEmpty())<p class="small text-gris"><i class="bi bi-info-circle me-1"></i>Un imprévu ? <a href="{{ route('home') }}#contact">Contactez-nous</a> avant l’échéance : nous cherchons ensemble une solution (report, nouveau calendrier).</p>@endif
@endsection
@section('modals')@include('famille.partials.modal-paiement')@endsection
@push('scripts')<script src="{{ asset('assets/js/paiement.js') }}?v={{ filemtime(public_path('assets/js/paiement.js')) }}" defer></script>@endpush
