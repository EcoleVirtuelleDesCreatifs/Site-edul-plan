@php
    $donnees = ['id' => $e->id, 'montant' => fcfa($e->montant), 'libelle' => $plan->enfant->prenoms.' '.mb_strtoupper($plan->enfant->nom).' · échéance '.$e->numero.'/'.$plan->nb_echeances.' · '.date_fr($e->date_echeance)];
@endphp
<button type="button" class="btn {{ $classe ?? 'btn-success' }}" data-payer='@json($donnees, JSON_HEX_APOS | JSON_HEX_QUOT)'>{!! $texte ?? 'Payer' !!}</button>
