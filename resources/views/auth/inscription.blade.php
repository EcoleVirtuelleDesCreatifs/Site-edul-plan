@extends('layouts.auth')
@section('title', 'Créer un compte parent')
@section('description', 'Créez gratuitement votre compte parent EDUPLAN en 5 minutes pour suivre la scolarité, les échéances et les reçus de tous vos enfants.')

@section('visuel')
  <h2 class="display-6 mb-3">Créez votre compte parent</h2><p class="opacity-75 mb-4">Un seul compte pour suivre la scolarité et les paiements de tous vos enfants.</p>
  <ul class="list-unstyled">@foreach (['Inscription en 5 minutes', 'Vos enfants et leurs établissements au même endroit', 'Des rappels avant chaque échéance', 'Vos reçus toujours disponibles'] as $t)<li class="mb-3 d-flex gap-2"><i class="bi bi-check-circle-fill" style="color:#9FD08A"></i><span>{{ $t }}</span></li>@endforeach</ul>
@endsection

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2"><a href="{{ route('home') }}" class="d-lg-none"><img src="{{ asset('assets/img/logo-eduplan.svg') }}" alt="EDUPLAN" height="38"></a>
    <span class="small fw-bold">Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></span></div>
  <h1 class="h2 mb-1">Créer mon compte parent</h1><p class="text-gris mb-4">Les champs marqués * sont obligatoires.</p>
  <div class="wizard-steps" id="ins-steps"><div class="ws active"><span>Identité</span></div><div class="ws"><span>Coordonnées</span></div><div class="ws"><span>Enfants</span></div><div class="ws"><span>Sécurité</span></div><div class="ws"><span>Récapitulatif</span></div></div>
  <form id="form-inscription" novalidate autocomplete="on" method="POST" action="{{ route('register') }}" data-otp="{{ route('register.otp') }}" data-otp-verifier="{{ route('register.otp.verify') }}">
    @csrf
    <div class="wizard-panel active" data-step="0">
      <div class="row g-3">
        <div class="col-12"><label class="form-label">Civilité *</label><div class="d-flex gap-2" role="group">
          <input type="radio" class="btn-check" name="civilite" id="civ1" value="M." required><label class="btn btn-sm btn-outline-primary" for="civ1">M.</label>
          <input type="radio" class="btn-check" name="civilite" id="civ2" value="Mme" required><label class="btn btn-sm btn-outline-primary" for="civ2">Mme</label></div></div>
        <div class="col-md-6"><label class="form-label" for="i-nom">Nom *</label><input id="i-nom" name="nom" class="form-control text-uppercase" required maxlength="80" autocomplete="family-name"><div class="invalid-feedback">Indiquez votre nom.</div></div>
        <div class="col-md-6"><label class="form-label" for="i-prenom">Prénoms *</label><input id="i-prenom" name="prenoms" class="form-control" required maxlength="120" autocomplete="given-name"><div class="invalid-feedback">Indiquez vos prénoms.</div></div>
        <div class="col-md-6"><label class="form-label" for="i-naiss">Date de naissance *</label><input id="i-naiss" name="date_naissance" type="date" class="form-control" required autocomplete="bday" max="{{ now()->subYears(18)->toDateString() }}"><div class="invalid-feedback">Vous devez avoir au moins 18 ans.</div></div>
        <div class="col-md-6"><label class="form-label" for="i-nat">Nationalité *</label><select id="i-nat" name="nationalite" class="form-select" required>@foreach (config('eduplan.nationalites') as $n)<option>{{ $n }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label" for="i-piece">Pièce d’identité *</label><select id="i-piece" name="type_piece" class="form-select" required><option value="">Choisir…</option>@foreach (config('eduplan.pieces') as $p)<option>{{ $p }}</option>@endforeach</select><div class="invalid-feedback">Choisissez un type de pièce.</div></div>
        <div class="col-md-6"><label class="form-label" for="i-num">Numéro de la pièce *</label><input id="i-num" name="numero_piece" class="form-control text-uppercase" required minlength="6" maxlength="40"><div class="invalid-feedback">Numéro invalide (6 caractères minimum).</div></div>
        <div class="col-md-6"><label class="form-label" for="i-exp">Date d’expiration *</label><input id="i-exp" name="expiration_piece" type="date" class="form-control" required min="{{ today()->toDateString() }}"><div class="invalid-feedback">La pièce doit être en cours de validité.</div></div>
        <div class="col-md-6"><label class="form-label" for="i-prof">Profession *</label><input id="i-prof" name="profession" class="form-control" required maxlength="120" autocomplete="organization-title"><div class="invalid-feedback">Indiquez votre profession.</div></div>
      </div></div>

    <div class="wizard-panel" data-step="1">
      <div class="row g-3">
        <div class="col-md-7"><label class="form-label" for="i-tel">Téléphone mobile * <span class="text-gris fw-semibold">(mobile money)</span></label>
          <div class="input-group"><span class="input-group-text">+225</span><input id="i-tel" name="telephone" class="form-control" required inputmode="tel" pattern="0[157]( ?[0-9]){8}" placeholder="07 00 00 00 00" autocomplete="tel-national">
          <button class="btn btn-primary" type="button" id="btn-otp" style="border-radius:0 12px 12px 0">Vérifier</button><div class="invalid-feedback">Numéro à 10 chiffres commençant par 01, 05 ou 07.</div></div>
          <div class="form-text" id="tel-statut"><i class="bi bi-shield-lock me-1"></i>Un code vous sera envoyé par SMS.</div><input type="checkbox" id="tel-ok" class="d-none" tabindex="-1" aria-hidden="true"></div>
        <div class="col-md-5"><label class="form-label" for="i-wa">WhatsApp <span class="text-gris fw-semibold">(si différent)</span></label><input id="i-wa" name="whatsapp" class="form-control" inputmode="tel" maxlength="20"></div>
        <div class="col-md-7"><label class="form-label" for="i-mail">E-mail *</label><input id="i-mail" name="email" type="email" class="form-control" required maxlength="150" autocomplete="email"><div class="invalid-feedback">Adresse e-mail invalide.</div><div class="form-text">Vos reçus et la réponse à vos demandes y seront envoyés.</div></div>
        <div class="col-md-5"><label class="form-label" for="i-commune">Commune / ville *</label><select id="i-commune" name="commune" class="form-select" required><option value="">Choisir…</option>@foreach (config('eduplan.communes') as $c)<option>{{ $c }}</option>@endforeach</select><div class="invalid-feedback">Choisissez.</div></div>
        <div class="col-12"><label class="form-label" for="i-adr">Adresse / quartier *</label><input id="i-adr" name="adresse" class="form-control" required maxlength="200" placeholder="Quartier, rue, repère" autocomplete="street-address"><div class="invalid-feedback">Indiquez votre adresse.</div></div>
        <div class="col-md-6"><label class="form-label" for="i-emp">Employeur / activité</label><input id="i-emp" name="employeur" class="form-control" maxlength="150"></div>
        <div class="col-md-6"><label class="form-label" for="i-rev">Revenus mensuels</label><select id="i-rev" name="revenus" class="form-select">@foreach (config('eduplan.revenus') as $r)<option>{{ $r }}</option>@endforeach</select></div>
        <div class="col-12"><label class="form-label">Comment souhaitez-vous être prévenu ?</label><div class="d-flex flex-wrap gap-3">
          <div class="form-check"><input class="form-check-input" type="checkbox" id="n-sms" name="notif_sms" value="1" checked><label class="form-check-label" for="n-sms">SMS</label></div>
          <div class="form-check"><input class="form-check-input" type="checkbox" id="n-wa" name="notif_whatsapp" value="1" checked><label class="form-check-label" for="n-wa">WhatsApp</label></div>
          <div class="form-check"><input class="form-check-input" type="checkbox" id="n-mail" name="notif_email" value="1" checked><label class="form-check-label" for="n-mail">E-mail</label></div></div></div>
      </div></div>

    <div class="wizard-panel" data-step="2">
      <p class="mb-3">Ajoutez les enfants dont vous gérez la scolarité. Vous pourrez en ajouter d’autres plus tard.</p>
      <div id="enfants"></div>
      <button type="button" class="btn btn-ghost w-100 py-3" id="btn-enfant"><i class="bi bi-plus-circle me-2"></i>Ajouter un enfant</button>
      <template id="tpl-enfant"><div class="carte-enfant mb-3 enfant">
        <div class="d-flex justify-content-between align-items-center mb-3"><strong class="text-bleu"><i class="bi bi-person-badge me-2 text-vert"></i>Enfant <span class="num"></span></strong><button type="button" class="btn btn-sm text-danger fw-bold suppr"><i class="bi bi-trash me-1"></i>Retirer</button></div>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Nom *</label><input class="form-control text-uppercase e-nom" data-champ="nom" required maxlength="80"><div class="invalid-feedback">Obligatoire.</div></div>
          <div class="col-md-6"><label class="form-label">Prénoms *</label><input class="form-control e-prenom" data-champ="prenoms" required maxlength="120"><div class="invalid-feedback">Obligatoire.</div></div>
          <div class="col-md-4"><label class="form-label">Date de naissance *</label><input type="date" class="form-control e-naiss" data-champ="date_naissance" required max="{{ now()->subDay()->toDateString() }}"><div class="invalid-feedback">Obligatoire.</div></div>
          <div class="col-md-4"><label class="form-label">Sexe *</label><select class="form-select e-sexe" data-champ="sexe" required><option value="">Choisir…</option><option>Fille</option><option>Garçon</option></select><div class="invalid-feedback">Obligatoire.</div></div>
          <div class="col-md-4"><label class="form-label">Classe *</label><select class="form-select e-classe" data-champ="classe" required><option value="">Choisir…</option>@foreach (config('eduplan.classes') as $c)<option>{{ $c }}</option>@endforeach</select><div class="invalid-feedback">Obligatoire.</div></div>
          <div class="col-md-8"><label class="form-label">Établissement *</label><input class="form-control e-etab" data-champ="etablissement" required maxlength="150" list="etabs-ins" placeholder="Nom de l’établissement"><div class="invalid-feedback">Obligatoire.</div></div>
          <div class="col-md-4"><label class="form-label">Lien</label><select class="form-select e-lien" data-champ="lien">@foreach (config('eduplan.liens') as $l)<option>{{ $l }}</option>@endforeach</select></div>
        </div></div></template>
      <datalist id="etabs-ins">@foreach ($etablissements as $e)<option value="{{ $e }}">@endforeach</datalist>
    </div>

    <div class="wizard-panel" data-step="3">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="i-mdp">Mot de passe *</label><div class="input-group"><input id="i-mdp" name="password" type="password" class="form-control" required minlength="8" autocomplete="new-password"><button class="btn btn-ghost voir" type="button" aria-label="Afficher le mot de passe" style="border-radius:0 12px 12px 0"><i class="bi bi-eye"></i></button><div class="invalid-feedback">8 caractères minimum, avec une majuscule, une minuscule et un chiffre.</div></div>
          <div class="force mt-2"><span id="force-bar"></span></div><div class="form-text" id="force-txt">Utilisez au moins 8 caractères, une majuscule et un chiffre.</div></div>
        <div class="col-md-6"><label class="form-label" for="i-mdp2">Confirmer le mot de passe *</label><input id="i-mdp2" name="password_confirmation" type="password" class="form-control" required autocomplete="new-password"><div class="invalid-feedback">Les mots de passe ne correspondent pas.</div></div>
        <div class="col-md-6"><label class="form-label" for="i-pin">Code PIN de paiement (4 chiffres) *</label><input id="i-pin" name="pin" type="password" class="form-control" required inputmode="numeric" pattern="[0-9]{4}" maxlength="4" autocomplete="off"><div class="invalid-feedback">4 chiffres.</div><div class="form-text">Demandé pour confirmer chaque paiement.</div></div>
        <div class="col-md-6"><label class="form-label" for="i-parrain">Code parrain <span class="text-gris fw-semibold">(facultatif)</span></label><input id="i-parrain" name="code_parrain" class="form-control text-uppercase" maxlength="20"></div>
        <div class="col-12 mt-4">
          <div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="i-cgu" name="cgu" value="1" required><label class="form-check-label" for="i-cgu">J’accepte les <a href="{{ route('legal.cgu') }}" target="_blank">conditions générales d’utilisation</a> *</label><div class="invalid-feedback">Obligatoire.</div></div>
          <div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="i-rgpd" name="rgpd" value="1" required><label class="form-check-label" for="i-rgpd">J’accepte le traitement de mes données pour l’étude de mes demandes (<a href="{{ route('legal.confidentialite') }}" target="_blank">politique de confidentialité</a>) *</label><div class="invalid-feedback">Obligatoire.</div></div>
          <div class="form-check"><input class="form-check-input" type="checkbox" id="i-news" name="newsletter" value="1"><label class="form-check-label" for="i-news">Je souhaite recevoir les conseils et actualités EDUPLAN</label></div>
        </div>
      </div></div>

    <div class="wizard-panel" data-step="4"><div id="ins-recap" class="row g-3"></div>
      <p class="small text-gris mt-3 mb-0"><i class="bi bi-info-circle me-1"></i>Vous ajouterez vos pièces justificatives lors de votre première demande.</p></div>

    <div class="wizard-panel" data-step="5"><div class="text-center py-3">
      <svg class="icone-ep mx-auto" viewBox="0 0 64 64" width="96" height="96" aria-hidden="true"><circle cx="32" cy="32" r="22" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M22 32 L29 39 L43 25" fill="none" stroke="#4A9E2F" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <h2 class="mb-2">Bienvenue, <span id="ins-prenom" class="text-vert"></span> !</h2>
      <p class="lead">Votre compte parent est créé.</p>
      <p class="mb-4">Un e-mail de bienvenue vient de vous être envoyé. Prochaine étape : votre première demande de plan de paiement.</p>
      <div class="d-flex justify-content-center gap-2 flex-wrap"><a class="btn btn-success" id="ins-suite" href="{{ route('demande.create') }}">Faire une demande</a><a class="btn btn-outline-primary" href="{{ route('espace.dashboard') }}">Accéder à mon espace</a></div></div></div>

    <div class="d-flex justify-content-between mt-4 pt-4 border-top"><button type="button" class="btn btn-ghost" id="ins-prec"><i class="bi bi-arrow-left me-1"></i>Précédent</button><button type="button" class="btn btn-success" id="ins-suiv">Continuer<i class="bi bi-arrow-right ms-1"></i></button></div>
  </form>
@endsection

@section('modals')
<div class="modal fade" id="modal-otp" tabindex="-1" aria-labelledby="otp-titre" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content p-3" style="border-radius:22px">
  <div class="modal-body text-center"><i class="bi bi-chat-dots fs-1 text-vert"></i><h2 class="h4 mt-2" id="otp-titre">Vérification du numéro</h2>
    <p>Saisissez le code à 6 chiffres envoyé au <strong id="otp-num"></strong>.</p>
    <div class="code-demo mb-3 d-none" id="otp-demo"></div>
    <div class="otp d-flex justify-content-center gap-2 mb-3">@for ($i = 0; $i < 6; $i++)<input class="form-control" maxlength="1" inputmode="numeric" autocomplete="{{ $i ? 'off' : 'one-time-code' }}" aria-label="Chiffre {{ $i + 1 }}">@endfor</div>
    <div class="text-danger small fw-bold mb-2 d-none" id="otp-err"></div>
    <button class="btn btn-success w-100 mb-2" id="otp-valider" type="button">Valider</button><button class="btn btn-link btn-sm" id="otp-renvoyer" type="button">Renvoyer le code <span id="otp-timer"></span></button></div></div></div></div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/wizard.js') }}" defer></script>
<script src="{{ asset('assets/js/inscription.js') }}?v={{ filemtime(public_path('assets/js/inscription.js')) }}" defer></script>
@endpush
