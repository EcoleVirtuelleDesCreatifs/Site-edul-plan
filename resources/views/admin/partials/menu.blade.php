@php
    $nbDemandes = \App\Models\Demande::aTraiter()->count();
    $nbRetards = \App\Models\Echeance::where('statut', '!=', 'payee')->whereDate('date_echeance', '<', today())->whereHas('plan', fn ($q) => $q->where('statut', 'actif'))->count();
    $nbMessages = \App\Models\MessageContact::where('statut', 'nouveau')->count();
    $nbAVerifier = \App\Models\Paiement::where('statut', 'en_attente')->where('passerelle', 'transfert')->count();
    $lien = function (string $route, string $ico, string $lib, int $nb = 0, string $cl = '', ?string $actif = null) {
        $on = request()->routeIs($actif ?? $route);
        return '<a class="nav-link '.($on ? 'active' : '').'" href="'.route($route).'"'.($on ? ' aria-current="page"' : '').'><i class="bi '.$ico.'"></i>'.e($lib).($nb ? '<span class="badge rounded-pill '.$cl.'">'.$nb.'</span>' : '').'</a>';
    };
@endphp
<div class="rubrique">Pilotage</div>
{!! $lien('admin.dashboard', 'bi-speedometer2', 'Tableau de bord') !!}
@can('demandes.voir'){!! $lien('admin.demandes.index', 'bi-inboxes', 'Demandes', $nbDemandes, 'bg-warning text-dark', 'admin.demandes.*') !!}@endcan
@can('familles.voir'){!! $lien('admin.familles.index', 'bi-people', 'Familles', 0, '', 'admin.familles.*') !!}@endcan
@can('paiements.voir'){!! $lien('admin.paiements.index', 'bi-cash-coin', 'Paiements', $nbAVerifier, 'bg-primary', 'admin.paiements.*') !!}@endcan
@can('familles.voir'){!! $lien('admin.retards.index', 'bi-exclamation-triangle', 'Retards & relances', $nbRetards, 'bg-danger', 'admin.retards.*') !!}@endcan
@can('messages.voir'){!! $lien('admin.messages.index', 'bi-telephone-inbound', 'Demandes de rappel', $nbMessages, 'bg-success', 'admin.messages.*') !!}@endcan
<div class="rubrique">Référentiels</div>
{!! $lien('admin.etablissements.index', 'bi-building', 'Établissements', 0, '', 'admin.etablissements.*') !!}
@can('equipe.gerer'){!! $lien('admin.equipe.index', 'bi-person-badge', 'Équipe & rôles', 0, '', 'admin.equipe.*') !!}@endcan
@can('parametres.gerer'){!! $lien('admin.parametres.edit', 'bi-sliders', 'Paramètres', 0, '', 'admin.parametres.*') !!}@endcan
{!! $lien('admin.journal.index', 'bi-clock-history', 'Journal d’activité', 0, '', 'admin.journal.*') !!}
