@extends('admin.auth.cadre')
@section('title', 'Vérification')
@section('carte')
  <span class="pill bleu mb-2"><i class="bi bi-shield-check me-1"></i>Double authentification</span>
  <h1 class="h3 mt-2 mb-1">Code de sécurité</h1><p class="text-gris mb-4">Saisissez le code à 6 chiffres envoyé à <strong class="text-bleu">{{ $email }}</strong>. Il est valable 10 minutes.</p>
  @if (session('code_demo'))<div class="code-demo mb-3"><i class="bi bi-cone-striped me-1"></i>Mode test (e-mails dans le journal) : code <strong>{{ session('code_demo') }}</strong></div>@endif
  <form method="POST" action="{{ route('admin.2fa.verifier') }}" class="needs-validation" novalidate>@csrf
    <input name="code" class="form-control text-center fw-black fs-4 mb-1 @error('code') is-invalid @enderror" style="letter-spacing:.4em" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" autocomplete="one-time-code" required autofocus>
    <div class="invalid-feedback mb-2">{{ $errors->first('code') ?: '6 chiffres.' }}</div>
    <button class="btn btn-success w-100 btn-lg mt-3" type="submit">Se connecter</button>
  </form>
  <form method="POST" action="{{ route('admin.2fa.renvoyer') }}" class="text-center mt-3">@csrf<button class="btn btn-link btn-sm" type="submit">Renvoyer un code</button> · <a class="small" href="{{ route('admin.login') }}">Changer de compte</a></form>
@endsection
