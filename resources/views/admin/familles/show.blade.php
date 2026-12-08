@extends('layouts.app')
@section('title', $f->nom_complet)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
  <div class="d-flex align-items-center gap-3"><span class="avatar" style="width:60px;height:60px;font-size:1.3rem">{{ $f->initiales }}</span><div><a class="small fw-bold" href="{{ route('admin.familles.index') }}"><i class="bi bi-arrow-left me-1"></i>Familles</a><h1 class="h3 mb-0">{{ $f->civilite }} {{ $f->nom_complet }} {{ badge($f->situation()) }}</h1><div class="small text-gris fw-bold">Inscrit·e le {{ date_fr($f->created_at) }} · dernière connexion {{ $f->last_login_at ? $f->last_login_at->locale('fr')->diffForHumans() : 'jamais' }}</div></div></div>
  <div class="d-flex gap-2"><a class="btn btn-ghost" href="tel:+226{{ $f->telephone }}"><i class="bi bi-telephone me-1"></i>Appeler</a><a class="btn btn-ghost" href="https://wa.me/226{{ $f->whatsapp ?: $f->telephone }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-1"></i>WhatsApp</a><a class="btn btn-ghost" href="mailto:{{ $f->email }}"><i class="bi bi-envelope me-1"></i>E-mail</a></div>
</div>
<div class="row g-4">
  <div class="col-xl-4"><div class="panneau mb-4"><h5 class="mb-3">Coordonnées</h5>
    @foreach ([['Téléphone', telephone_affiche($f->telephone).($f->telephone_verified_at ? ' ✓' : '')], ['WhatsApp', $f->whatsapp ? telephone_affiche($f->whatsapp) : '—'], ['E-mail', $f->email], ['Adresse', $f->adresse.', '.$f->commune], ['Profession', $f->profession], ['Employeur', $f->employeur ?: '—'], ['Revenus', $f->revenus ?: '—'], ['Pièce', $f->type_piece.' · '.$f->numero_piece], ['Notifications', collect(['SMS' => $f->notif_sms, 'E-mail' => $f->notif_email, 'WhatsApp' => $f->notif_whatsapp])->filter()->keys()->join(', ') ?: '—']] as [$k, $v])
      <div class="d-flex justify-content-between small py-1 border-bottom gap-3"><span class="text-gris">{{ $k }}</span><span class="fw-bold text-bleu text-end">{{ $v }}</span></div>
    @endforeach</div>
    <div class="panneau"><h5 class="mb-3">Enfants</h5>
      @foreach ($f->enfants as $e)<div class="d-flex align-items-center gap-2 py-2 border-bottom"><span class="avatar sm" style="background:{{ $e->couleur }}">{{ $e->initiales }}</span><div><div class="fw-bold text-bleu">{{ $e->nom_complet }}</div><div class="small text-gris">{{ $e->classe }} · {{ $e->ecole }}</div></div></div>@endforeach</div>
  </div>
  <div class="col-xl-8">
    @foreach ($f->plans as $p)
      @php $nx = $p->prochaineEcheance(); @endphp
      <div class="panneau mb-4"><div class="panneau-titre"><div><h5>{{ $p->reference }} · {{ $p->enfant->prenoms }}</h5><div class="small text-gris fw-bold">{{ $p->annee_scolaire }} · {{ fcfa($p->montant_total) }} · payé {{ fcfa($p->montantPaye()) }}</div></div>{{ badge($p->statut_libelle) }}</div>
        <div class="table-responsive"><table class="table table-ep table-sm mb-0"><thead><tr><th>#</th><th>Date</th><th class="text-end">Montant</th><th>Statut</th><th>Relances</th><th></th></tr></thead><tbody>
          @foreach ($p->echeances as $x)
            <tr><td>{{ $x->numero }}</td><td>{{ date_fr($x->date_echeance, 'court') }}</td><td class="text-end fw-bold">{{ fcfa($x->montant) }}</td><td>{{ badge($x->libelle($nx)) }}@if($x->estEnRetard()) <span class="small text-danger fw-bold">{{ $x->joursRetard() }} j</span>@endif</td><td class="small">{{ $x->nb_relances ?: '—' }}</td>
              <td class="text-end">@if (! $x->estPayee())@can('paiements.gerer')<button class="btn btn-sm btn-ghost" data-bs-toggle="modal" data-bs-target="#m-manuel" data-echeance="{{ $x->id }}" data-libelle="{{ $p->reference }} · échéance {{ $x->numero }} · {{ fcfa($x->montant) }}">Encaisser</button>@endcan @endif</td></tr>
          @endforeach
        </tbody></table></div></div>
    @endforeach
    <div class="panneau mb-4"><h5 class="mb-3">Demandes</h5>@include('admin.partials.table-demandes', ['liste' => $f->demandes->each(fn ($d) => $d->setRelation('user', $f))])</div>
    <div class="row g-4">
      <div class="col-lg-6"><div class="panneau h-100"><h5 class="mb-3">Derniers paiements</h5>
        @forelse ($f->paiements as $pa)
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom small"><div><span class="fw-bold text-bleu">{{ fcfa($pa->montant) }}</span> · {{ $pa->moyen_libelle }}<div class="text-gris">{{ date_fr($pa->paye_le ?? $pa->created_at, 'heure') }} · {{ $pa->recu_numero ?? $pa->reference }}</div></div>{{ badge($pa->statut_libelle) }}</div>
        @empty <p class="small text-gris mb-0">Aucun paiement.</p> @endforelse</div></div>
      <div class="col-lg-6"><div class="panneau h-100"><h5 class="mb-3">Documents</h5>
        @forelse ($f->documents as $doc)
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom small gap-2"><a href="{{ route('admin.documents.show', $doc) }}" target="_blank" data-sans-transition>{{ $doc->libelle }}</a>{{ badge($doc->statut_libelle) }}</div>
        @empty <p class="small text-gris mb-0">Aucun document.</p> @endforelse</div></div>
    </div>
  </div>
</div>
@endsection
@section('modals')@include('admin.partials.modal-manuel')@endsection
