@php
  $m = fn ($n) => str_replace(["\u{202F}", "\u{00A0}"], ' ', fcfa($n));
  $plan = $p->plan; $n = $plan->echeances->where('statut', 'payee')->count();
@endphp
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><title>Reçu {{ $p->recu_numero }}</title>
<style>
  @page { margin: 26px 30px; }
  body { font-family: DejaVu Sans, sans-serif; color: #4A5468; font-size: 10.5px; }
  .bleu { color: #0B2E6B; } .vert { color: #4A9E2F; } .gris { color: #8A93A5; }
  table { width: 100%; border-collapse: collapse; }
  .lignes td { padding: 6px 0; border-bottom: 1px solid #E6E1D5; } .lignes td.v { text-align: right; font-weight: bold; color: #0B2E6B; }
  .montant { background: #FBF6EC; border-radius: 10px; padding: 12px 14px; margin: 16px 0; }
  .montant .val { font-size: 20px; font-weight: bold; color: #0B2E6B; text-align: right; }
  .etapes td { height: 8px; } .ok { background: #4A9E2F; } .ko { background: #E7EAF0; }
  .pied { margin-top: 18px; font-size: 9px; }
  .bande { height: 6px; background: #4A9E2F; margin: 0 -30px 14px; }
</style></head>
<body>
<div class="bande"></div>
<table><tr>
  <td><img src="{{ $logo }}" height="38" alt="EDUPLAN"></td>
  <td style="text-align:right"><div class="bleu" style="font-weight:bold;letter-spacing:1.5px;font-size:12px">REÇU DE PAIEMENT</div><div class="gris">N° {{ $p->recu_numero }} · {{ $p->paye_le->format('d/m/Y') }}</div></td>
</tr></table>
<table class="lignes" style="margin-top:16px">
  @foreach ([['Parent', $p->user->civilite.' '.$p->user->nom_complet], ['Téléphone', telephone_affiche($p->user->telephone)], ['Élève', $plan->enfant->nom_complet.' · '.$plan->enfant->classe], ['Établissement', $plan->enfant->ecole], ['Plan', $plan->reference.' · année '.$plan->annee_scolaire], ['Échéance', $p->echeance->numero.' sur '.$plan->nb_echeances.' (prévue le '.$p->echeance->date_echeance->format('d/m/Y').')'], ['Mode de paiement', $p->moyen_libelle.($p->telephone ? ' · '.telephone_affiche($p->telephone) : '')], ['Transaction', $p->operateur_reference ?: $p->reference], ['Date et heure', $p->paye_le->format('d/m/Y à H:i')]] as [$k, $v])
    <tr><td class="gris">{{ $k }}</td><td class="v">{{ $v }}</td></tr>
  @endforeach
</table>
<div class="montant"><table><tr><td class="bleu" style="font-weight:bold">Montant réglé</td><td class="val">{{ $m($p->montant) }}</td></tr></table></div>
<div class="bleu" style="font-weight:bold;margin-bottom:6px">Avancement du plan : {{ $n }}/{{ $plan->nb_echeances }} échéances réglées · reste à payer {{ $m($plan->resteAPayer()) }}</div>
<table class="etapes" style="border-spacing:3px;border-collapse:separate"><tr>@for ($i = 0; $i < $plan->nb_echeances; $i++)<td class="{{ $i < $n ? 'ok' : 'ko' }}"></td>@endfor</tr></table>
<p class="vert" style="font-weight:bold;margin-top:16px">Merci pour votre confiance.</p>
<div class="pied gris">
  Authenticité : {{ $p->urlVerification() }} (code {{ $p->empreinte() }})<br>
  EDUPLAN · {{ config('eduplan.contact.adresse') }} · {{ config('eduplan.contact.telephone') }} · {{ config('eduplan.contact.email') }}<br>
  Document généré électroniquement, valable sans signature.
</div>
</body></html>
