@extends('admin.auth.cadre')
@section('title', 'Administration')
@section('carte')
  <span class="pill bleu mb-2"><i class="bi bi-shield-lock me-1"></i>Back-office</span>
  <h1 class="h3 mt-2 mb-1">Administration</h1><p class="text-gris mb-4">Accès réservé à l’équipe EDUPLAN.</p>
  <form method="POST" action="{{ route('admin.login') }}" class="needs-validation" novalidate>@csrf
    <div class="mb-3"><label class="form-label" for="a-mail">E-mail professionnel</label><input id="a-mail" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autocomplete="username"><div class="invalid-feedback">{{ $errors->first('email') ?: 'E-mail obligatoire.' }}</div></div>
    <div class="mb-3"><label class="form-label" for="a-mdp">Mot de passe</label><div class="input-group"><input id="a-mdp" name="password" type="password" class="form-control" required autocomplete="current-password"><button class="btn btn-ghost voir" type="button" aria-label="Afficher" style="border-radius:0 12px 12px 0"><i class="bi bi-eye"></i></button></div></div>
    <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="a-souv" name="souvenir" value="1"><label class="form-check-label" for="a-souv">Rester connecté·e sur cet appareil</label></div>
    <button class="btn btn-success w-100 btn-lg" type="submit">Continuer</button>
    <p class="small text-gris text-center mt-3 mb-0">Un code de sécurité vous sera envoyé par e-mail.<br><a href="{{ route('password.request') }}">Mot de passe oublié</a> · <a href="{{ route('home') }}"><i class="bi bi-arrow-left me-1"></i>Retour au site</a></p>
  </form>
@endsection
