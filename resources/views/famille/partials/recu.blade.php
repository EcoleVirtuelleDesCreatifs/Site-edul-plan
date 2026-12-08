{{-- Reçu de paiement (fenêtre modale et page imprimable) --}}
@php $plan = $p->plan; $n = $plan->echeances->where('statut', 'payee')->count(); @endphp
<div class="d-flex justify-content-between align-items-start mb-4"><img src="{{ asset('assets/img/logo-eduplan.svg') }}" alt="EDUPLAN" height="44"><div class="text-end"><div class="fw-black text-bleu" style="letter-spacing:.08em">REÇU DE PAIEMENT</div><div class="small text-gris">N° {{ $p->recu_numero }} · {{ date_fr($p->paye_le, 'court') }}</div></div></div>
@foreach ([['Parent', $p->user->nom_complet], ['Élève', $plan->enfant->nom_complet.' · '.$plan->enfant->classe], ['Établissement', $plan->enfant->ecole], ['Plan', $plan->reference.' · '.$plan->annee_scolaire], ['Échéance', $p->echeance->numero.' sur '.$plan->nb_echeances.' · du '.date_fr($p->echeance->date_echeance, 'court')], ['Mode de paiement', $p->moyen_libelle.($p->telephone ? ' · '.telephone_affiche($p->telephone) : '')], ['Transaction', $p->operateur_reference ?: $p->reference], ['Date', date_fr($p->paye_le, 'heure')]] as [$k, $v])
  <div class="d-flex justify-content-between py-2 border-bottom small gap-3"><span class="text-gris">{{ $k }}</span><span class="fw-bold text-bleu text-end">{{ $v }}</span></div>
@endforeach
<div class="montant-box my-4"><span>Montant réglé</span><strong>{{ fcfa($p->montant) }}</strong></div>
<div class="fw-bold text-bleu small mb-2">Avancement du plan · {{ $n }}/{{ $plan->nb_echeances }} échéances réglées · reste {{ fcfa($plan->resteAPayer()) }}</div>
@include('partials.etapes-h', ['n' => $plan->nb_echeances, 'payees' => $n, 'enCours' => $n < $plan->nb_echeances])
<div class="d-flex justify-content-between align-items-end mt-4 gap-3"><p class="fw-bold text-vert mb-0">Merci pour votre confiance.</p><span class="small text-gris text-end">Authenticité : <a href="{{ $p->urlVerification() }}" target="_blank" rel="noopener">vérifier ce reçu</a><br>code {{ $p->empreinte() }}</span></div>
