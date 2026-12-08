@extends('layouts.public')
@section('title', 'Qui sommes-nous · notre mission')
@section('description', 'EDUPLAN, solution burkinabè de paiement échelonné de la scolarité : notre histoire, notre mission, nos valeurs et nos engagements envers les familles et les établissements.')

@section('content')
<section class="hero-page">
  <div class="container">
    @include('partials.fil-ariane', ['items' => [['Qui sommes-nous', null]]])
    <p class="eyebrow">À propos</p><h1 class="display-5 mb-3" style="max-width:820px">Qui est <span class="vert">EDUPLAN</span> ?</h1>
    <p class="lead mb-0" style="max-width:680px">Une solution burkinabè qui permet aux familles de payer la scolarité de leurs enfants étape par étape, et aux établissements d’encaisser plus sereinement.</p>
  </div>
  <svg class="courbe" viewBox="0 0 1440 110" preserveAspectRatio="none" aria-hidden="true"><path d="M0 20 Q720 120 1440 20 L1440 110 L0 110Z" fill="#4A9E2F"/><path d="M0 44 Q720 144 1440 44 L1440 110 L0 110Z" fill="#fff"/></svg>
</section>
<section class="section"><div class="container"><div class="row g-5 align-items-center">
  <div class="col-lg-6">
    <p class="eyebrow">Notre histoire</p><h2>Né d’une réalité préoccupante</h2>
    <p>Au Burkina Faso, les frais de scolarité représentent une charge financière importante pour de nombreuses familles. À chaque rentrée, les parents doivent mobiliser des sommes parfois difficiles à réunir, notamment pour assurer la scolarité de leurs enfants dans les établissements privés.</p>
    <p>Cette pression financière peut entraîner des retards de paiement, des impayés et parfois même l’exclusion des élèves en cours d’année. Le manque de moyens financiers figure parmi les principales causes d’interruption de la scolarité.</p>
    <p>Les chiffres de la sous-région sont parlants : en Côte d’Ivoire voisine, l’UNICEF relève un taux d’abandon de <strong>12,9 %</strong> dans les écoles primaires, et de <strong>15,9 %</strong> en milieu rural<sup><a href="#source-unicef" class="text-decoration-none">1</a></sup>.</p>
    <p>C’est face à cette réalité qu’EDUPLAN propose une alternative : permettre aux familles d’<strong>échelonner les frais de scolarité</strong> grâce à un plan de paiement clair, réparti sur l’année, avec un suivi en ligne et un accompagnement personnalisé.</p>
  </div>
  <div class="col-lg-6"><div class="card-ep creme p-4 p-lg-5 text-center"><img src="{{ asset('assets/img/logo-eduplan-vertical.svg') }}" loading="lazy" alt="EDUPLAN · Payer l’école étape par étape" class="img-fluid" style="max-height:300px"></div></div>
</div>
<p class="small text-gris mt-4 mb-0" id="source-unicef"><sup>1</sup> UNICEF Innocenti, ministère de l’Éducation nationale de Côte d’Ivoire et UNICEF Côte d’Ivoire, <a href="https://www.unicef.org/innocenti/media/2981/file/UNICEF-DMS-Cote-dIvoire-Unpacking-Factors-Influencing-School-Performance-11.09.2023-FR.pdf" target="_blank" rel="noopener">Data Must Speak : comprendre les facteurs de performance des écoles ivoiriennes</a> (2023), données 2021, p. 22.</p>
</div></section>

<section class="section bg-creme" id="mission"><div class="container">
  <div class="row g-4">
    <div class="col-lg-6"><div class="card-ep p-4 p-lg-5" style="background:var(--ep-bleu);border:0;color:#fff">
      <p class="eyebrow" style="color:#9FD08A">Notre mission</p>
      <h2 class="text-white mb-3">Permettre à chaque famille de financer la scolarité de ses enfants sereinement.</h2>
      <p class="mb-0 opacity-75">En payant l’école étape par étape plutôt qu’en une seule fois, les parents gardent la maîtrise de leur budget et les enfants poursuivent leur scolarité sans interruption.</p></div></div>
    <div class="col-lg-6"><div class="card-ep p-4 p-lg-5">
      <p class="eyebrow">Notre vision</p>
      <h2 class="mb-3">Aucun enfant ne devrait interrompre sa scolarité pour une question de calendrier de paiement.</h2>
      <p class="mb-0">Nous voulons devenir la référence du paiement échelonné de la scolarité au Burkina Faso, aux côtés des familles et des établissements.</p></div></div>
  </div>
</div></section>

<section class="section"><div class="container">
  <div class="text-center mx-auto mb-5" style="max-width:680px"><p class="eyebrow">Nos valeurs</p><h2>Ce qui guide chacune de nos actions</h2></div>
  <div class="row g-4"><div class="col-sm-6 col-lg-3"><div class="card-ep text-center"><svg class="icone-ep mx-auto" viewBox="0 0 64 64" width="64" height="64" aria-hidden="true"><path d="M32 8 L52 16 L52 32 Q52 48 32 57 Q12 48 12 32 L12 16 Z" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M23 32 L29.5 38.5 L42 26" fill="none" stroke="#4A9E2F" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg><h3 class="h5">Confiance</h3><p class="mb-0">Chaque paiement est clair, tracé et sécurisé.</p></div></div><div class="col-sm-6 col-lg-3"><div class="card-ep text-center"><svg class="icone-ep mx-auto" viewBox="0 0 64 64" width="64" height="64" aria-hidden="true"><circle cx="20" cy="18" r="6" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="44" cy="18" r="6" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 50 Q10 30 20 30 Q30 30 30 44 M54 50 Q54 30 44 30 Q34 30 34 44" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="32" cy="38" r="5" fill="#4A9E2F"/><path d="M25 56 Q32 44 39 56 Z" fill="#4A9E2F"/></svg><h3 class="h5">Accessibilité</h3><p class="mb-0">L’école à la portée de toutes les familles.</p></div></div><div class="col-sm-6 col-lg-3"><div class="card-ep text-center"><svg class="icone-ep mx-auto" viewBox="0 0 64 64" width="64" height="64" aria-hidden="true"><path d="M6 24 L32 14 L58 24 L32 34 Z" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M18 30 L18 42 Q32 50 46 42 L46 30" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M54 26 L54 42" fill="none" stroke="#4A9E2F" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="54" cy="45" r="3.5" fill="#4A9E2F"/></svg><h3 class="h5">Réussite</h3><p class="mb-0">Notre finalité : que l’élève aille jusqu’au diplôme.</p></div></div><div class="col-sm-6 col-lg-3"><div class="card-ep text-center"><svg class="icone-ep mx-auto" viewBox="0 0 64 64" width="64" height="64" aria-hidden="true"><path d="M14 36 L14 30 Q14 12 32 12 Q50 12 50 30 L50 36" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><rect x="10" y="34" width="10" height="14" rx="3" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><rect x="44" y="34" width="10" height="14" rx="3" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M49 48 Q49 56 38 56" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="34" cy="56" r="4" fill="#4A9E2F"/></svg><h3 class="h5">Proximité</h3><p class="mb-0">Un accompagnement humain, à l’écoute.</p></div></div></div>
</div></section>

<section class="section pt-0"><div class="container"><div class="row g-5 align-items-center">
  <div class="col-lg-5"><p class="eyebrow">Nos engagements</p><h2>Transparence et sécurité</h2><p>Les familles nous confient leur budget et leurs données. Nous leur devons une clarté totale.</p></div>
  <div class="col-lg-7"><div class="row g-3"><div class="col-sm-6"><div class="card-ep p-3 d-flex gap-3"><i class="bi bi-eye fs-3 text-vert"></i><div><div class="fw-black text-bleu">Aucun frais caché</div><div class="small">Le coût total est affiché avant toute signature.</div></div></div></div><div class="col-sm-6"><div class="card-ep p-3 d-flex gap-3"><i class="bi bi-lock fs-3 text-vert"></i><div><div class="fw-black text-bleu">Données protégées</div><div class="small">Vos informations ne servent qu’à votre dossier.</div></div></div></div><div class="col-sm-6"><div class="card-ep p-3 d-flex gap-3"><i class="bi bi-receipt-cutoff fs-3 text-vert"></i><div><div class="fw-black text-bleu">Reçu systématique</div><div class="small">Chaque versement donne lieu à un reçu.</div></div></div></div><div class="col-sm-6"><div class="card-ep p-3 d-flex gap-3"><i class="bi bi-chat-heart fs-3 text-vert"></i><div><div class="fw-black text-bleu">Dialogue avant tout</div><div class="small">En cas d’imprévu, on cherche une solution ensemble.</div></div></div></div></div></div>
</div></div></section>

<section class="section bg-creme"><div class="container">
  <div class="text-center mx-auto mb-5" style="max-width:680px"><p class="eyebrow">L’équipe</p><h2>Les visages d’EDUPLAN</h2>{{-- À VALIDER PAR EDUPLAN : Photos et noms à fournir par EDUPLAN. --}}</div>
  <div class="row g-4 justify-content-center"><div class="col-6 col-md-3"><div class="card-ep text-center"><div class="avatar mx-auto mb-3" style="width:88px;height:88px;font-size:1.6rem;background:#0B2E6B">DG</div><div class="fw-black text-bleu">Prénom NOM</div><div class="small text-vert fw-bold">Direction générale</div></div></div><div class="col-6 col-md-3"><div class="card-ep text-center"><div class="avatar mx-auto mb-3" style="width:88px;height:88px;font-size:1.6rem;background:#4A9E2F">RF</div><div class="fw-black text-bleu">Prénom NOM</div><div class="small text-vert fw-bold">Relation familles</div></div></div><div class="col-6 col-md-3"><div class="card-ep text-center"><div class="avatar mx-auto mb-3" style="width:88px;height:88px;font-size:1.6rem;background:#3C5889">PE</div><div class="fw-black text-bleu">Prénom NOM</div><div class="small text-vert fw-bold">Partenariats écoles</div></div></div><div class="col-6 col-md-3"><div class="card-ep text-center"><div class="avatar mx-auto mb-3" style="width:88px;height:88px;font-size:1.6rem;background:#6EB159">FI</div><div class="fw-black text-bleu">Prénom NOM</div><div class="small text-vert fw-bold">Finance & risques</div></div></div></div>
</div></section>
<section class="section pt-0"><div class="container">
  <div class="cta-band">
    <img class="deco" src="{{ asset('assets/img/symbole-blanc.svg') }}" loading="lazy" alt="">
    <div class="row align-items-center g-4">
      <div class="col-lg-8"><p class="eyebrow">Commencer</p><h2 class="mb-2">Prêt à organiser l’année scolaire ?</h2><p class="mb-0 opacity-75">Créez votre compte en quelques minutes et faites votre première demande de plan de paiement.</p></div>
      <div class="col-lg-4 text-lg-end"><a class="btn btn-success btn-lg mb-2" href="{{ route('register') }}">Créer mon compte</a><br><a class="text-white fw-bold small" href="{{ route('eligibilite') }}">Vérifier mon éligibilité <i class="bi bi-arrow-right"></i></a></div>
    </div>
  </div>
</div></section>
@endsection
