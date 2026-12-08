@extends('layouts.app')
@section('title', 'Retards & relances')
@section('content')
<div class="panneau-titre mb-4"><h1 class="h3 mb-0">Retards & relances <span class="text-gris fs-6 fw-bold">· {{ $retards->count() }}</span></h1>
  @can('relances.envoyer')@if ($retards->isNotEmpty())<form method="POST" action="{{ route('admin.retards.relancer-tous') }}" data-confirmer="Envoyer une relance (SMS + e-mail) à toutes les familles en retard non relancées aujourd’hui ?" data-bouton="Relancer">@csrf<button class="btn btn-success btn-sm"><i class="bi bi-send me-1"></i>Relancer tout le monde</button></form>@endif @endcan</div>
<div class="alert bg-bleu-10 border-0 small fw-bold text-bleu"><i class="bi bi-info-circle me-1"></i>Règle actuelle : rappel J-{{ parametre('rappel_jours_avant', 3) }}, relance J+{{ parametre('relance_jours_apres', 1) }}, appel conseiller J+{{ parametre('appel_jours_apres', 5) }} · envoyés automatiquement chaque matin. @can('parametres.gerer') <a href="{{ route('admin.parametres.edit') }}">Modifier</a> @endcan</div>
<div class="panneau">
  @if ($retards->isEmpty())
    @include('partials.vide', ['icone' => 'bi-emoji-smile', 'texte' => 'Aucune échéance en retard.'])
  @else
  <div class="table-responsive"><table class="table table-ep mb-0">
    <thead><tr><th>Parent</th><th>Plan</th><th>Élève</th><th class="text-end">Montant dû</th><th>Échéance</th><th>Retard</th><th>Dernière relance</th><th>Contact</th><th></th></tr></thead><tbody>
    @foreach ($retards as $r)
      @php $u = $r->plan->user; @endphp
      <tr><td><a class="fw-bold text-bleu" href="{{ route('admin.familles.show', $u) }}">{{ $u->nom_complet }}</a></td><td class="small">{{ $r->plan->reference }}</td><td>{{ $r->plan->enfant->prenoms }}</td><td class="text-end fw-black">{{ fcfa($r->montant) }}</td>
        <td>{{ date_fr($r->date_echeance, 'court') }}</td><td><span class="pill {{ $r->joursRetard() > 5 ? 'rouge' : 'orange' }}">{{ $r->joursRetard() }} j</span></td>
        <td class="small">{{ $r->relance_envoyee_at ? $r->relance_envoyee_at->locale('fr')->diffForHumans().' ('.$r->nb_relances.')' : '—' }}@if($r->appel_planifie_at)<div class="text-bleu fw-bold"><i class="bi bi-telephone"></i> appel planifié</div>@endif</td>
        <td class="small text-nowrap"><a href="tel:+225{{ $u->telephone }}">{{ telephone_affiche($u->telephone) }}</a></td>
        <td class="text-end text-nowrap">
          @can('relances.envoyer')
            <form method="POST" action="{{ route('admin.retards.relancer', $r) }}" class="d-inline">@csrf<button class="btn btn-sm btn-ghost" @disabled($r->relance_envoyee_at?->isToday())><i class="bi bi-send me-1"></i>{{ $r->relance_envoyee_at?->isToday() ? 'Relancé' : 'Relancer' }}</button></form>
            <form method="POST" action="{{ route('admin.retards.appel', $r) }}" class="d-inline">@csrf<button class="btn btn-sm btn-ghost" title="Planifier un appel"><i class="bi bi-telephone"></i></button></form>
            <a class="btn btn-sm btn-ghost" href="https://wa.me/225{{ $u->whatsapp ?: $u->telephone }}?text={{ rawurlencode('Bonjour '.$u->prenom.', votre échéance EDUPLAN de '.fcfa($r->montant).' du '.date_fr($r->date_echeance, 'court').' est en attente. Vous pouvez la régler depuis votre espace : '.route('espace.plans')) }}" target="_blank" rel="noopener" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
          @endcan
          @can('paiements.gerer')<button class="btn btn-sm btn-ghost" data-bs-toggle="modal" data-bs-target="#m-manuel" data-echeance="{{ $r->id }}" data-libelle="{{ $u->nom_complet }} · {{ $r->plan->reference }} · échéance {{ $r->numero }} · {{ fcfa($r->montant) }}" title="Encaisser"><i class="bi bi-cash"></i></button>@endcan
        </td></tr>
    @endforeach
    </tbody></table></div>
  @endif
</div>
@endsection
@section('modals')@include('admin.partials.modal-manuel')@endsection
