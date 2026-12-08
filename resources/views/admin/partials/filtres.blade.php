{{-- Barre de recherche + filtre de statut + export CSV --}}
<form class="d-flex gap-2 flex-wrap filtres" method="GET">
  <input class="form-control form-control-sm" style="width:230px" name="q" value="{{ request('q') }}" placeholder="Rechercher…" aria-label="Rechercher">
  @isset($statuts)<select class="form-select form-select-sm" style="width:180px" name="statut" data-auto-submit><option value="">Tous les statuts</option>@foreach ($statuts as $k => $l)<option value="{{ $k }}" @selected(request('statut') === (string) $k)>{{ $l }}</option>@endforeach</select>@endisset
  {{ $slot ?? '' }}
  <button class="btn btn-sm btn-primary" type="submit"><i class="bi bi-search"></i><span class="visually-hidden">Filtrer</span></button>
  @if (request()->hasAny(['q', 'statut', 'moyen', 'du', 'au']))<a class="btn btn-sm btn-ghost" href="{{ url()->current() }}">Effacer</a>@endif
  @if ($export ?? true)<a class="btn btn-sm btn-ghost" href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" data-sans-transition><i class="bi bi-download me-1"></i>Exporter</a>@endif
</form>
