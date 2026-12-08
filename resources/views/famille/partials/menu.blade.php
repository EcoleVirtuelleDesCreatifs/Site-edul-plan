@php
    $u = auth()->user();
    $aPayer = \App\Models\Echeance::whereHas('plan', fn ($q) => $q->where('user_id', $u->id)->where('statut', 'actif'))->where('statut', '!=', 'payee')->whereDate('date_echeance', '<=', today()->addDays(7))->count();
    $docs = $u->documents()->where('statut', 'a_renouveler')->count() + $u->demandes()->where('statut', 'incomplete')->count();
    $items = [
        ['espace.dashboard', 'bi-grid-1x2', 'Tableau de bord', 0, ''],
        ['espace.enfants', 'bi-people', 'Mes enfants', 0, ''],
        ['espace.plans', 'bi-calendar2-check', 'Plans & échéances', $aPayer, 'bg-success'],
        ['espace.paiements', 'bi-receipt', 'Paiements & reçus', 0, ''],
        ['espace.demandes', 'bi-file-earmark-text', 'Mes demandes', 0, ''],
        ['espace.documents', 'bi-folder2-open', 'Documents', $docs, 'bg-warning text-dark'],
        ['espace.profil', 'bi-person-gear', 'Mon profil', 0, ''],
    ];
@endphp
@foreach ($items as [$r, $ico, $lib, $nb, $cl])
  <a class="nav-link {{ request()->routeIs($r.'*') ? 'active' : '' }}" href="{{ route($r) }}" @if(request()->routeIs($r.'*')) aria-current="page" @endif><i class="bi {{ $ico }}"></i>{{ $lib }}@if($nb)<span class="badge rounded-pill {{ $cl }}">{{ $nb }}</span>@endif</a>
@endforeach
