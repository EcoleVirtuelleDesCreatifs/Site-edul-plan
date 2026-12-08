@extends('layouts.app')
@section('title', 'Équipe & rôles')
@section('content')
<div class="panneau-titre mb-4"><h1 class="h3 mb-0">Équipe & rôles</h1><button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#m-inviter"><i class="bi bi-person-plus me-1"></i>Inviter</button></div>
<div class="row g-4"><div class="col-xl-7"><div class="panneau"><div class="table-responsive"><table class="table table-ep mb-0">
  <thead><tr><th>Membre</th><th>Rôle</th><th>Statut</th><th>Dernière connexion</th><th></th></tr></thead><tbody>
  @foreach ($membres as $m)
    <tr><td><div class="d-flex align-items-center gap-2"><span class="avatar sm bleu">{{ $m->initiales }}</span><div><div class="fw-bold text-bleu">{{ $m->nom_complet }}</div><div class="small text-gris">{{ $m->email }}</div></div></div></td>
      <td>{{ $m->role_libelle }}</td><td>{{ badge(\App\Support\Statut::libelle(\App\Support\Statut::UTILISATEUR, $m->statut)) }}</td><td class="small">{{ $m->last_login_at ? $m->last_login_at->locale('fr')->diffForHumans() : '—' }}</td>
      <td class="text-end"><div class="dropdown"><button class="btn btn-sm btn-ghost" data-bs-toggle="dropdown" aria-label="Modifier"><i class="bi bi-pencil"></i></button><div class="dropdown-menu dropdown-menu-end p-2" style="min-width:240px">
        <form method="POST" action="{{ route('admin.equipe.update', $m) }}">@csrf @method('PUT')
          <label class="form-label small">Rôle</label><select class="form-select form-select-sm mb-2" name="role">@foreach ($roles as $k => $r)<option value="{{ $k }}" @selected($m->role === $k)>{{ $r['libelle'] }}</option>@endforeach</select>
          <label class="form-label small">Statut</label><select class="form-select form-select-sm mb-2" name="statut">@foreach (\App\Support\Statut::UTILISATEUR as $k => $l)<option value="{{ $k }}" @selected($m->statut === $k)>{{ $l }}</option>@endforeach</select>
          <button class="btn btn-sm btn-success w-100">Enregistrer</button></form></div></div></td></tr>
  @endforeach
  </tbody></table></div></div></div>
  <div class="col-xl-5"><div class="panneau"><h5 class="mb-3">Droits par rôle</h5><div class="table-responsive"><table class="table table-ep table-sm text-center mb-0">
    <thead><tr><th class="text-start">Droit</th>@foreach ($roles as $r)<th>{{ $r['court'] }}</th>@endforeach</tr></thead><tbody>
    @foreach ($permissions as $p)
      <tr><td class="text-start small fw-bold">{{ $p['libelle'] }}</td>@foreach (array_keys($roles) as $k)<td>@if ($k === 'admin' || in_array($k, $p['roles'], true))<i class="bi bi-check-circle-fill text-vert"></i>@else<i class="bi bi-dash text-gris"></i>@endif</td>@endforeach</tr>
    @endforeach
    </tbody></table></div><p class="small text-gris mt-3 mb-0">Les droits se règlent dans <code>config/eduplan.php</code>.</p></div></div></div>
@endsection
@section('modals')
<div class="modal fade" id="m-inviter" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:22px">
  <form class="modal-body p-4" method="POST" action="{{ route('admin.equipe.store') }}">@csrf
    <h2 class="h4 mb-1">Inviter un membre</h2><p class="small text-gris mb-3">Un e-mail d’activation lui sera envoyé (lien valable 24 h).</p>
    @if ($errors->invitation->any())<div class="alert alert-danger small py-2">{{ $errors->invitation->first() }}</div>@endif
    <div class="row g-3"><div class="col-6"><label class="form-label">Prénoms</label><input class="form-control" name="prenoms" required value="{{ old('prenoms') }}"></div><div class="col-6"><label class="form-label">Nom</label><input class="form-control" name="nom" required value="{{ old('nom') }}"></div>
      <div class="col-12"><label class="form-label">E-mail professionnel</label><input type="email" class="form-control" name="email" required value="{{ old('email') }}"></div>
      <div class="col-12"><label class="form-label">Rôle</label><select class="form-select" name="role">@foreach ($roles as $k => $r)<option value="{{ $k }}" @selected(old('role', 'conseiller') === $k)>{{ $r['libelle'] }}</option>@endforeach</select></div></div>
    <div class="d-flex justify-content-end gap-2 mt-4"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Annuler</button><button class="btn btn-success" type="submit">Envoyer l’invitation</button></div>
  </form></div></div></div>
@endsection
@if ($errors->invitation->any())@push('scripts')<script>document.addEventListener('DOMContentLoaded', () => bootstrap.Modal.getOrCreateInstance('#m-inviter').show());</script>@endpush @endif
