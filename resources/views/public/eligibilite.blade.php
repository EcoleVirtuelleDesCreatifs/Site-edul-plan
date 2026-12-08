@extends('layouts.public')
@section('title', 'Éligibilité et test en une minute')
@section('description', 'Les 6 conditions pour bénéficier d’un plan de paiement de la scolarité EDUPLAN, le test d’éligibilité gratuit et la liste des pièces à préparer.')

@section('content')
<section class="hero-page">
  <div class="container">
    @include('partials.fil-ariane', ['items' => [['Éligibilité', null]]])
    <p class="eyebrow">Être éligible</p><h1 class="display-5 mb-3" style="max-width:820px">Êtes-vous <span class="vert">éligible</span> ?</h1>
    <p class="lead mb-0" style="max-width:680px">Découvrez les conditions pour bénéficier d’un plan de paiement EDUPLAN, puis faites le test en une minute.</p>
  </div>
  <svg class="courbe" viewBox="0 0 1440 110" preserveAspectRatio="none" aria-hidden="true"><path d="M0 20 Q720 120 1440 20 L1440 110 L0 110Z" fill="#4A9E2F"/><path d="M0 44 Q720 144 1440 44 L1440 110 L0 110Z" fill="#fff"/></svg>
</section>
<section class="section"><div class="container">
  <div class="text-center mx-auto mb-5" style="max-width:680px"><p class="eyebrow">Les conditions</p><h2>Six conditions pour bénéficier d’un plan</h2>{{-- À VALIDER PAR EDUPLAN : Critères indicatifs, à valider par EDUPLAN. --}}</div>
  <div class="row g-4"><div class="col-md-6 col-lg-4"><div class="card-ep d-flex gap-3"><i class="bi bi-person-vcard fs-2 text-vert"></i><div><h3 class="h6 fw-black text-bleu mb-1">Être parent ou tuteur légal majeur</h3><p class="mb-0 small">Vous êtes responsable de la scolarité de l’enfant et avez au moins 18 ans.</p></div></div></div><div class="col-md-6 col-lg-4"><div class="card-ep d-flex gap-3"><i class="bi bi-card-heading fs-2 text-vert"></i><div><h3 class="h6 fw-black text-bleu mb-1">Avoir une pièce d’identité valide</h3><p class="mb-0 small">CNIB, passeport, carte consulaire ou carte de résident en cours de validité.</p></div></div></div><div class="col-md-6 col-lg-4"><div class="card-ep d-flex gap-3"><i class="bi bi-house fs-2 text-vert"></i><div><h3 class="h6 fw-black text-bleu mb-1">Résider au Burkina Faso</h3><p class="mb-0 small">Avec une adresse et un justificatif de domicile récent.</p></div></div></div><div class="col-md-6 col-lg-4"><div class="card-ep d-flex gap-3"><i class="bi bi-mortarboard fs-2 text-vert"></i><div><h3 class="h6 fw-black text-bleu mb-1">Un enfant inscrit ou en cours d’inscription</h3><p class="mb-0 small">Dans un établissement scolaire reconnu, pour l’année en cours ou à venir.</p></div></div></div><div class="col-md-6 col-lg-4"><div class="card-ep d-flex gap-3"><i class="bi bi-briefcase fs-2 text-vert"></i><div><h3 class="h6 fw-black text-bleu mb-1">Des revenus réguliers</h3><p class="mb-0 small">Activité salariée, indépendante ou commerciale, justifiable.</p></div></div></div><div class="col-md-6 col-lg-4"><div class="card-ep d-flex gap-3"><i class="bi bi-phone fs-2 text-vert"></i><div><h3 class="h6 fw-black text-bleu mb-1">Un numéro mobile money actif</h3><p class="mb-0 small">À votre nom, pour les paiements et la vérification par SMS.</p></div></div></div></div>
</div></section>

<section class="section bg-creme" id="test"><div class="container"><div class="row g-5">
  <div class="col-lg-5"><p class="eyebrow">Test d’éligibilité</p><h2>Le test en une minute</h2><p>Répondez aux six questions. Le résultat s’affiche immédiatement. Aucune donnée n’est enregistrée.</p>
    <div class="card-ep mt-4 h-auto"><div class="d-flex justify-content-between fw-bold text-bleu mb-2"><span>Progression</span><span id="test-prog-txt">0 / 6</span></div><div class="progress" style="height:10px"><div id="test-prog" class="progress-bar bg-success" style="width:0%"></div></div></div></div>
  <div class="col-lg-7"><form id="test-eligibilite" data-inscription="{{ route('register') }}" data-contact="{{ route('home') }}#contact"><div class="q card-ep p-3 mb-3" data-q="0"><div class="d-flex gap-3 align-items-center flex-wrap"><span class="pastille bleu" style="width:34px;height:34px;font-size:.95rem">1</span>
      <div class="fw-bold text-bleu flex-grow-1">Avez-vous 18 ans ou plus ?</div>
      <div class="btn-group" role="group" aria-label="Réponse question 1"><input type="radio" class="btn-check" name="q0" id="q0o" value="1"><label class="btn btn-sm btn-outline-primary px-3" for="q0o">Oui</label>
      <input type="radio" class="btn-check" name="q0" id="q0n" value="0"><label class="btn btn-sm btn-outline-primary px-3" for="q0n">Non</label></div></div></div><div class="q card-ep p-3 mb-3" data-q="1"><div class="d-flex gap-3 align-items-center flex-wrap"><span class="pastille bleu" style="width:34px;height:34px;font-size:.95rem">2</span>
      <div class="fw-bold text-bleu flex-grow-1">Êtes-vous le parent ou le tuteur légal de l’enfant ?</div>
      <div class="btn-group" role="group" aria-label="Réponse question 2"><input type="radio" class="btn-check" name="q1" id="q1o" value="1"><label class="btn btn-sm btn-outline-primary px-3" for="q1o">Oui</label>
      <input type="radio" class="btn-check" name="q1" id="q1n" value="0"><label class="btn btn-sm btn-outline-primary px-3" for="q1n">Non</label></div></div></div><div class="q card-ep p-3 mb-3" data-q="2"><div class="d-flex gap-3 align-items-center flex-wrap"><span class="pastille bleu" style="width:34px;height:34px;font-size:.95rem">3</span>
      <div class="fw-bold text-bleu flex-grow-1">Avez-vous une pièce d’identité en cours de validité ?</div>
      <div class="btn-group" role="group" aria-label="Réponse question 3"><input type="radio" class="btn-check" name="q2" id="q2o" value="1"><label class="btn btn-sm btn-outline-primary px-3" for="q2o">Oui</label>
      <input type="radio" class="btn-check" name="q2" id="q2n" value="0"><label class="btn btn-sm btn-outline-primary px-3" for="q2n">Non</label></div></div></div><div class="q card-ep p-3 mb-3" data-q="3"><div class="d-flex gap-3 align-items-center flex-wrap"><span class="pastille bleu" style="width:34px;height:34px;font-size:.95rem">4</span>
      <div class="fw-bold text-bleu flex-grow-1">Résidez-vous au Burkina Faso ?</div>
      <div class="btn-group" role="group" aria-label="Réponse question 4"><input type="radio" class="btn-check" name="q3" id="q3o" value="1"><label class="btn btn-sm btn-outline-primary px-3" for="q3o">Oui</label>
      <input type="radio" class="btn-check" name="q3" id="q3n" value="0"><label class="btn btn-sm btn-outline-primary px-3" for="q3n">Non</label></div></div></div><div class="q card-ep p-3 mb-3" data-q="4"><div class="d-flex gap-3 align-items-center flex-wrap"><span class="pastille bleu" style="width:34px;height:34px;font-size:.95rem">5</span>
      <div class="fw-bold text-bleu flex-grow-1">L’enfant est-il inscrit, ou en cours d’inscription, dans un établissement scolaire ?</div>
      <div class="btn-group" role="group" aria-label="Réponse question 5"><input type="radio" class="btn-check" name="q4" id="q4o" value="1"><label class="btn btn-sm btn-outline-primary px-3" for="q4o">Oui</label>
      <input type="radio" class="btn-check" name="q4" id="q4n" value="0"><label class="btn btn-sm btn-outline-primary px-3" for="q4n">Non</label></div></div></div><div class="q card-ep p-3 mb-3" data-q="5"><div class="d-flex gap-3 align-items-center flex-wrap"><span class="pastille bleu" style="width:34px;height:34px;font-size:.95rem">6</span>
      <div class="fw-bold text-bleu flex-grow-1">Disposez-vous de revenus réguliers et d’un numéro mobile money à votre nom ?</div>
      <div class="btn-group" role="group" aria-label="Réponse question 6"><input type="radio" class="btn-check" name="q5" id="q5o" value="1"><label class="btn btn-sm btn-outline-primary px-3" for="q5o">Oui</label>
      <input type="radio" class="btn-check" name="q5" id="q5n" value="0"><label class="btn btn-sm btn-outline-primary px-3" for="q5n">Non</label></div></div></div>
    <div id="test-resultat" class="mt-4" aria-live="polite"></div></form></div>
</div></div></section>

<section class="section" id="documents"><div class="container"><div class="row g-5 align-items-start">
  <div class="col-lg-5"><p class="eyebrow">Documents</p><h2>Les pièces à préparer</h2><p>Préparez-les avant de faire votre demande : vous pourrez les envoyer en photo ou en PDF depuis votre téléphone.</p><svg class="icone-ep" viewBox="0 0 64 64" width="80" height="80" aria-hidden="true"><path d="M14 8 L50 8 L50 56 L44 52 L38 56 L32 52 L26 56 L20 52 L14 56 Z" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M22 20 L42 20 M22 30 L36 30" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><rect x="22" y="38" width="12" height="6" rx="2" fill="#4A9E2F"/></svg></div>
  <div class="col-lg-7"><ul class="list-group list-group-flush"><li class="list-group-item d-flex gap-3 py-3 bg-transparent"><i class="bi bi-file-earmark-check fs-4 text-vert"></i><div><div class="fw-black text-bleu">Pièce d’identité du parent</div><div class="small">Recto-verso, en cours de validité</div></div></li><li class="list-group-item d-flex gap-3 py-3 bg-transparent"><i class="bi bi-file-earmark-check fs-4 text-vert"></i><div><div class="fw-black text-bleu">Justificatif de domicile</div><div class="small">Facture SONABEL ou ONEA de moins de 3 mois, ou attestation de résidence</div></div></li><li class="list-group-item d-flex gap-3 py-3 bg-transparent"><i class="bi bi-file-earmark-check fs-4 text-vert"></i><div><div class="fw-black text-bleu">Justificatif de revenus</div><div class="small">Bulletin de salaire, attestation de travail ou relevé mobile money</div></div></li><li class="list-group-item d-flex gap-3 py-3 bg-transparent"><i class="bi bi-file-earmark-check fs-4 text-vert"></i><div><div class="fw-black text-bleu">Certificat d’inscription</div><div class="small">Ou fiche de frais / facture de l’établissement</div></div></li><li class="list-group-item d-flex gap-3 py-3 bg-transparent"><i class="bi bi-file-earmark-check fs-4 text-vert"></i><div><div class="fw-black text-bleu">Extrait d’acte de naissance de l’enfant</div><div class="small">Ou tout document justifiant du lien de parenté</div></div></li><li class="list-group-item d-flex gap-3 py-3 bg-transparent"><i class="bi bi-file-earmark-check fs-4 text-vert"></i><div><div class="fw-black text-bleu">Photo d’identité</div><div class="small">Facultative, pour le profil</div></div></li></ul></div>
</div></div></section>
<section class="section pt-0"><div class="container">
  <div class="cta-band">
    <img class="deco" src="{{ asset('assets/img/symbole-blanc.svg') }}" loading="lazy" alt="">
    <div class="row align-items-center g-4">
      <div class="col-lg-8"><p class="eyebrow">Commencer</p><h2 class="mb-2">Vous êtes éligible ?</h2><p class="mb-0 opacity-75">Créez votre compte puis faites votre demande de plan de paiement.</p></div>
      <div class="col-lg-4 text-lg-end"><a class="btn btn-success btn-lg mb-2" href="{{ route('register') }}">Créer mon compte</a><br><a class="text-white fw-bold small" href="{{ route('eligibilite') }}">Vérifier mon éligibilité <i class="bi bi-arrow-right"></i></a></div>
    </div>
  </div>
</div></section>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/eligibilite.js') }}" defer></script>
@endpush
