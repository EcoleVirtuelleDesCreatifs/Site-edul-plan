@extends('layouts.app')
@section('title', 'Mon profil')
@section('content')
<h1 class="h3 mb-4">Mon profil</h1>
<div class="row g-4">
  <div class="col-lg-8"><form class="panneau needs-validation" method="POST" action="{{ route('espace.profil.update') }}" novalidate>@csrf @method('PUT')
    <h5 class="mb-3">Informations personnelles</h5>
    <div class="row g-3">
      @foreach ([['prenoms', 'Prénoms', 'text', true], ['nom', 'Nom', 'text', true], ['email', 'E-mail', 'email', true], ['whatsapp', 'WhatsApp', 'text', false], ['commune', 'Commune', 'text', true], ['adresse', 'Adresse', 'text', true], ['profession', 'Profession', 'text', true], ['employeur', 'Employeur', 'text', false]] as [$c, $l, $t, $req])
        <div class="col-md-6"><label class="form-label" for="p-{{ $c }}">{{ $l }}</label><input id="p-{{ $c }}" class="form-control @error($c) is-invalid @enderror" name="{{ $c }}" type="{{ $t }}" value="{{ old($c, $u->$c) }}" @if($req) required @endif><div class="invalid-feedback">{{ $errors->first($c) ?: 'Obligatoire.' }}</div></div>
      @endforeach
      <div class="col-md-6"><label class="form-label">Téléphone (identifiant)</label><input class="form-control" value="{{ telephone_affiche($u->telephone) }}" disabled><div class="form-text">Pour le modifier, contactez EDUPLAN.</div></div>
      <div class="col-md-6"><label class="form-label">Pièce d’identité</label><input class="form-control" value="{{ $u->type_piece }} · {{ $u->numero_piece }}" disabled></div>
    </div>
    <button class="btn btn-success mt-4" type="submit">Enregistrer</button></form></div>
  <div class="col-lg-4">
    <div class="panneau mb-4" id="securite"><h5 class="mb-3">Sécurité</h5>
      <button class="btn btn-ghost w-100 mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#f-mdp">Changer le mot de passe</button>
      <form id="f-mdp" class="collapse {{ $errors->mdp->any() ? 'show' : '' }} mb-3" method="POST" action="{{ route('espace.profil.password') }}">@csrf @method('PUT')
        <input class="form-control mb-2 @if($errors->mdp->has('actuel')) is-invalid @endif" type="password" name="actuel" placeholder="Mot de passe actuel" required autocomplete="current-password">
        <input class="form-control mb-2 @if($errors->mdp->has('password')) is-invalid @endif" type="password" name="password" placeholder="Nouveau mot de passe" required autocomplete="new-password">
        <input class="form-control mb-2" type="password" name="password_confirmation" placeholder="Confirmer" required autocomplete="new-password">
        @if ($errors->mdp->any())<div class="small text-danger fw-bold mb-2">{{ $errors->mdp->first() }}</div>@endif
        <button class="btn btn-success btn-sm w-100" type="submit">Modifier</button></form>
      <button class="btn btn-ghost w-100" type="button" data-bs-toggle="collapse" data-bs-target="#f-pin">Changer le code PIN</button>
      <form id="f-pin" class="collapse {{ $errors->pin->any() ? 'show' : '' }} mt-2" method="POST" action="{{ route('espace.profil.pin') }}">@csrf @method('PUT')
        <input class="form-control mb-2" type="password" name="actuel" placeholder="Mot de passe du compte" required autocomplete="current-password">
        <input class="form-control mb-2" type="password" name="pin" inputmode="numeric" maxlength="4" pattern="[0-9]{4}" placeholder="Nouveau PIN (4 chiffres)" required>
        <input class="form-control mb-2" type="password" name="pin_confirmation" inputmode="numeric" maxlength="4" placeholder="Confirmer le PIN" required>
        @if ($errors->pin->any())<div class="small text-danger fw-bold mb-2">{{ $errors->pin->first() }}</div>@endif
        <button class="btn btn-success btn-sm w-100" type="submit">Modifier</button></form>
    </div>
    <form class="panneau" method="POST" action="{{ route('espace.profil.notifications') }}" data-ajax="garder">@csrf @method('PUT')
      <h5 class="mb-3">Notifications</h5>
      @foreach ([['notif_rappel', 'Rappel '.parametre('rappel_jours_avant', 3).' jours avant l’échéance'], ['notif_sms', 'Alertes par SMS'], ['notif_email', 'Alertes par e-mail'], ['notif_whatsapp', 'WhatsApp'], ['newsletter', 'Actualités EDUPLAN']] as [$c, $l])
        <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" name="{{ $c }}" value="1" id="sw-{{ $c }}" @checked($u->$c)><label class="form-check-label" for="sw-{{ $c }}">{{ $l }}</label></div>
      @endforeach
      <p class="small text-gris mt-2">Les reçus et les décisions sur vos demandes vous sont toujours envoyés par e-mail.</p>
      <button class="btn btn-success btn-sm mt-1" type="submit">Enregistrer</button></form>
  </div>
</div>
@endsection
