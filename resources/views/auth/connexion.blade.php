@extends('layouts.auth')
@section('title', 'Se connecter à mon espace parent')
@section('description', 'Connectez-vous à votre espace parent EDUPLAN pour payer vos échéances, télécharger vos reçus et suivre vos demandes.')

@section('visuel')
  <h2 class="display-6 mb-3">Bon retour !</h2><p class="opacity-75 mb-4">Retrouvez vos plans de paiement, vos échéances et vos reçus.</p>
  <ul class="list-unstyled">@foreach (['Payer une échéance en 2 clics', 'Télécharger vos reçus', 'Suivre vos demandes'] as $t)<li class="mb-3 d-flex gap-2"><i class="bi bi-check-circle-fill" style="color:#9FD08A"></i><span>{{ $t }}</span></li>@endforeach</ul>
@endsection

@section('content')
<div style="max-width:440px;width:100%" class="mx-auto">
  <a href="{{ route('home') }}" class="d-lg-none d-block mb-4"><img src="{{ asset('assets/img/logo-eduplan.svg') }}" alt="EDUPLAN" height="38"></a>
  <h1 class="h2 mb-1">Se connecter</h1><p class="text-gris mb-4">Accédez à votre espace parent.</p>
  @php $mode = old('mode', 'telephone'); @endphp
  <form id="form-connexion" method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
    @csrf
    <input type="hidden" name="mode" id="l-mode" value="{{ $mode }}">
    <ul class="nav nav-pills mb-4 bg-bleu-10 rounded-pill p-1" role="tablist">
      <li class="nav-item flex-fill"><button class="nav-link {{ $mode === 'telephone' ? 'active' : '' }} rounded-pill w-100 fw-bold" data-mode="telephone" type="button" role="tab">Téléphone</button></li>
      <li class="nav-item flex-fill"><button class="nav-link {{ $mode === 'email' ? 'active' : '' }} rounded-pill w-100 fw-bold" data-mode="email" type="button" role="tab">E-mail</button></li></ul>
    <div class="mb-3">
      <label class="form-label" for="l-id" id="l-id-lib">{{ $mode === 'email' ? 'Adresse e-mail' : 'Numéro de téléphone' }}</label>
      <div class="input-group has-validation"><span class="input-group-text {{ $mode === 'email' ? 'd-none' : '' }}" id="l-prefixe">+225</span>
        <input id="l-id" name="identifiant" class="form-control @error('identifiant') is-invalid @enderror" value="{{ old('identifiant') }}" required
               inputmode="{{ $mode === 'email' ? 'email' : 'tel' }}" placeholder="{{ $mode === 'email' ? 'vous@exemple.com' : '07 00 00 00 00' }}" autocomplete="username">
        <div class="invalid-feedback">@error('identifiant'){{ $message }}@else Champ obligatoire.@enderror</div></div>
    </div>
    <div class="mb-2"><label class="form-label d-flex justify-content-between" for="l-mdp">Mot de passe <a href="{{ route('password.request') }}" class="small" data-bs-toggle="modal" data-bs-target="#modal-oubli">Mot de passe oublié ?</a></label>
      <div class="input-group"><input id="l-mdp" name="password" type="password" class="form-control" required autocomplete="current-password"><button class="btn btn-ghost voir" type="button" aria-label="Afficher le mot de passe" style="border-radius:0 12px 12px 0"><i class="bi bi-eye"></i></button><div class="invalid-feedback">Saisissez votre mot de passe.</div></div></div>
    <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="l-souv" name="souvenir" value="1" checked><label class="form-check-label" for="l-souv">Rester connecté</label></div>
    <button class="btn btn-success w-100 btn-lg mb-3" type="submit">Se connecter</button>
    <p class="text-center small mb-0">Pas encore de compte ? <a class="fw-bold" href="{{ route('register') }}">Créer un compte parent</a></p>
  </form>
</div>
@endsection

@section('modals')
<div class="modal fade" id="modal-oubli" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content p-3" style="border-radius:22px"><div class="modal-body">
  <h2 class="h4">Mot de passe oublié</h2><p>Indiquez votre e-mail ou votre numéro : vous recevrez un lien de réinitialisation par e-mail.</p>
  <form method="POST" action="{{ route('password.email') }}" data-ajax novalidate>@csrf<input class="form-control mb-3" name="identifiant" required placeholder="vous@exemple.com ou 07 00 00 00 00"><button class="btn btn-success w-100" type="submit">Envoyer le lien</button></form></div></div></div></div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const id = document.getElementById('l-id'), lib = document.getElementById('l-id-lib'), pre = document.getElementById('l-prefixe'), mode = document.getElementById('l-mode');
  document.querySelectorAll('[data-mode]').forEach((b) => b.addEventListener('click', () => {
    document.querySelectorAll('[data-mode]').forEach((x) => x.classList.toggle('active', x === b));
    const mail = b.dataset.mode === 'email'; mode.value = b.dataset.mode;
    lib.textContent = mail ? 'Adresse e-mail' : 'Numéro de téléphone'; pre.classList.toggle('d-none', mail);
    id.type = mail ? 'email' : 'text'; id.inputMode = mail ? 'email' : 'tel'; id.placeholder = mail ? 'vous@exemple.com' : '07 00 00 00 00'; id.value = ''; id.focus();
  }));
});
</script>
@endpush
