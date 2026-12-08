@php $err = $errors->getBag($bag); $v = fn ($c, $d = null) => $err->any() ? old($c, $d) : $d; @endphp
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:22px">
  <form class="modal-body p-4" method="POST" action="{{ $e ? route('admin.etablissements.update', $e) : route('admin.etablissements.store') }}">@csrf @if ($e) @method('PUT') @endif
    <h2 class="h4 mb-3">{{ $e ? 'Modifier l’établissement' : 'Nouvel établissement' }}</h2>
    @if ($err->any())<div class="alert alert-danger small py-2">{{ $err->first() }}</div>@endif
    <div class="row g-3">
      <div class="col-12"><label class="form-label">Nom</label><input class="form-control" name="nom" required maxlength="150" value="{{ $v('nom', $e?->nom) }}"></div>
      <div class="col-6"><label class="form-label">Commune</label><input class="form-control" name="commune" required list="communes-adm" value="{{ $v('commune', $e?->commune) }}"></div>
      <div class="col-6"><label class="form-label">Niveau</label><select class="form-select" name="niveau">@foreach (config('eduplan.niveaux') as $n)<option @selected($v('niveau', $e?->niveau) === $n)>{{ $n }}</option>@endforeach</select></div>
      <div class="col-12"><label class="form-label">Statut</label><select class="form-select" name="statut">@foreach (\App\Support\Statut::ETABLISSEMENT as $k => $l)<option value="{{ $k }}" @selected($v('statut', $e?->statut ?? 'prospect') === $k)>{{ $l }}</option>@endforeach</select></div>
      <div class="col-6"><label class="form-label">Contact</label><input class="form-control" name="contact_nom" maxlength="120" value="{{ $v('contact_nom', $e?->contact_nom) }}"></div>
      <div class="col-6"><label class="form-label">Téléphone</label><input class="form-control" name="contact_telephone" maxlength="30" value="{{ $v('contact_telephone', $e?->contact_telephone) }}"></div>
      <div class="col-12"><label class="form-label">E-mail</label><input type="email" class="form-control" name="contact_email" maxlength="150" value="{{ $v('contact_email', $e?->contact_email) }}"></div>
      <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="2" maxlength="1000">{{ $v('notes', $e?->notes) }}</textarea></div>
    </div>
    <div class="d-flex justify-content-between gap-2 mt-4">
      <span>@if ($e)<button form="suppr-{{ $e->id }}" class="btn btn-ghost text-danger" type="submit"><i class="bi bi-trash"></i></button>@endif</span>
      <span class="d-flex gap-2"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Annuler</button><button class="btn btn-success" type="submit">Enregistrer</button></span></div>
  </form>
  @if ($e)<form id="suppr-{{ $e->id }}" method="POST" action="{{ route('admin.etablissements.destroy', $e) }}" data-confirmer="Supprimer « {{ $e->nom }} » ?" data-bouton="Supprimer" data-danger>@csrf @method('DELETE')</form>@endif
</div></div></div>
@if ($err->any())@push('scripts')<script>document.addEventListener('DOMContentLoaded', () => bootstrap.Modal.getOrCreateInstance('#{{ $id }}').show());</script>@endpush @endif
@once<datalist id="communes-adm">@foreach (config('eduplan.communes') as $c)<option value="{{ $c }}">@endforeach</datalist>@endonce
