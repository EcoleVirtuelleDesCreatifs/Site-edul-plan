@extends('layouts.public')
@section('title', 'Vérification d’un reçu')
@section('robots', 'noindex, nofollow')
@section('content')
<section class="section"><div class="container" style="max-width:620px">
  <div class="card-ep card-ombre p-4 p-lg-5 text-center">
    @if ($p)
      <i class="bi bi-patch-check-fill text-vert" style="font-size:4rem"></i>
      <h1 class="h3 mt-2">Reçu authentique</h1>
      <p class="mb-4">Le reçu <strong>{{ $p->recu_numero }}</strong> a bien été émis par EDUPLAN.</p>
      <div class="text-start">@foreach ([['Montant', fcfa($p->montant)], ['Date', date_fr($p->paye_le, 'heure')], ['Élève', $p->plan->enfant->prenoms.' '.mb_substr($p->plan->enfant->nom, 0, 1).'.'], ['Plan', $p->plan->reference]] as [$k, $v])<div class="d-flex justify-content-between py-2 border-bottom small"><span class="text-gris">{{ $k }}</span><span class="fw-bold text-bleu">{{ $v }}</span></div>@endforeach</div>
    @else
      <i class="bi bi-x-octagon-fill text-danger" style="font-size:4rem"></i>
      <h1 class="h3 mt-2">Reçu non reconnu</h1>
      <p class="mb-0">Le reçu {{ $numero }} n’a pas pu être vérifié. Contactez EDUPLAN au {{ config('eduplan.contact.telephone') }}.</p>
    @endif
  </div>
</div></section>
@endsection
