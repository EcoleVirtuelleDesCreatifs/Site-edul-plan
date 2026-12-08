@extends('layouts.auth')
@section('title', 'Choisir un nouveau mot de passe')
@section('robots', 'noindex, nofollow')
@section('visuel')<h2 class="display-6 mb-3">Nouveau mot de passe</h2><p class="opacity-75">Choisissez un mot de passe d’au moins 8 caractères, avec une majuscule, une minuscule et un chiffre.</p>@endsection
@section('content')
<div style="max-width:440px;width:100%" class="mx-auto">
  <h1 class="h2 mb-4">Choisir un mot de passe</h1>
  <form method="POST" action="{{ route('password.update') }}" class="needs-validation" novalidate>@csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="mb-3"><label class="form-label" for="r-mail">E-mail</label><input id="r-mail" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $email) }}" required readonly><div class="invalid-feedback">{{ $errors->first('email') }}</div></div>
    <div class="mb-3"><label class="form-label" for="r-mdp">Nouveau mot de passe</label><div class="input-group"><input id="r-mdp" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8" autocomplete="new-password"><button class="btn btn-ghost voir" type="button" aria-label="Afficher" style="border-radius:0 12px 12px 0"><i class="bi bi-eye"></i></button><div class="invalid-feedback">{{ $errors->first('password') ?: '8 caractères minimum.' }}</div></div></div>
    <div class="mb-4"><label class="form-label" for="r-mdp2">Confirmer</label><input id="r-mdp2" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password"></div>
    <button class="btn btn-success w-100 btn-lg" type="submit">Enregistrer</button>
  </form>
</div>
@endsection
