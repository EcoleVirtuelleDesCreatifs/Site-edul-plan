@php $err = $errors->getBag($bag); $v = fn ($c, $d = null) => $err->any() ? old($c, $d) : $d; @endphp
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:22px">
  <form class="modal-body p-4 needs-validation" method="POST" action="{{ $enfant ? route('espace.enfants.update', $enfant) : route('espace.enfants.store') }}" novalidate>
    @csrf @if ($enfant) @method('PUT') @endif
    <h2 class="h4 mb-3">{{ $enfant ? 'Modifier · '.$enfant->prenoms : 'Ajouter un enfant' }}</h2>
    <div class="row g-3">
      <div class="col-6"><label class="form-label">Prénoms</label><input class="form-control @if($err->has('prenoms')) is-invalid @endif" name="prenoms" required maxlength="120" value="{{ $v('prenoms', $enfant?->prenoms) }}"><div class="invalid-feedback">{{ $err->first('prenoms') ?: 'Obligatoire.' }}</div></div>
      <div class="col-6"><label class="form-label">Nom</label><input class="form-control text-uppercase" name="nom" required maxlength="80" value="{{ $v('nom', $enfant?->nom ?? auth()->user()->nom) }}"></div>
      <div class="col-6"><label class="form-label">Date de naissance</label><input type="date" class="form-control @if($err->has('date_naissance')) is-invalid @endif" name="date_naissance" required max="{{ now()->subDay()->toDateString() }}" value="{{ $v('date_naissance', $enfant?->date_naissance?->format('Y-m-d')) }}"><div class="invalid-feedback">{{ $err->first('date_naissance') ?: 'Obligatoire.' }}</div></div>
      <div class="col-6"><label class="form-label">Sexe</label><select class="form-select" name="sexe" required><option value="">Choisir…</option>@foreach (['Fille', 'Garçon'] as $s)<option @selected($v('sexe', $enfant?->sexe) === $s)>{{ $s }}</option>@endforeach</select></div>
      <div class="col-6"><label class="form-label">Classe</label><select class="form-select" name="classe" required><option value="">Choisir…</option>@foreach (config('eduplan.classes') as $c)<option @selected($v('classe', $enfant?->classe) === $c)>{{ $c }}</option>@endforeach</select></div>
      <div class="col-6"><label class="form-label">Matricule</label><input class="form-control" name="matricule" maxlength="40" value="{{ $v('matricule', $enfant?->matricule) }}"></div>
      <div class="col-12"><label class="form-label">Établissement</label><input class="form-control" name="etablissement" list="etabs-enfant" required maxlength="150" value="{{ $v('etablissement', $enfant?->ecole === '—' ? '' : $enfant?->ecole) }}"></div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-4"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Annuler</button><button class="btn btn-success" type="submit">{{ $enfant ? 'Enregistrer' : 'Ajouter' }}</button></div>
  </form></div></div></div>
