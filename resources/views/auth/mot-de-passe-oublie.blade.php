@extends('layouts.auth')
@section('title', 'Mot de passe oublié')
@section('robots', 'noindex, follow')
@section('visuel')<h2 class="display-6 mb-3">Pas de panique.</h2><p class="opacity-75">Recevez un lien sécurisé pour choisir un nouveau mot de passe.</p>@endsection
@section('content')
<div style="max-width:440px;width:100%" class="mx-auto">
  <h1 class="h2 mb-1">Mot de passe oublié</h1><p class="text-gris mb-4">Indiquez votre e-mail ou votre numéro de téléphone.</p>
  <form method="POST" action="{{ route('password.email') }}" class="needs-validation" novalidate>@csrf
    <input class="form-control mb-3" name="identifiant" required value="{{ old('identifiant') }}" placeholder="vous@exemple.com ou 07 00 00 00 00"><div class="invalid-feedback mb-2">Champ obligatoire.</div>
    <button class="btn btn-success w-100 btn-lg mb-3" type="submit">Envoyer le lien</button>
    <p class="text-center small"><a href="{{ route('login') }}"><i class="bi bi-arrow-left me-1"></i>Retour à la connexion</a></p>
  </form>
</div>
@endsection
