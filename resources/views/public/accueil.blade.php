@extends('layouts.public')
@section('title', 'Payer l’école étape par étape, par mobile money')
@section('description', 'EDUPLAN permet aux familles du Burkina Faso de payer la scolarité de leurs enfants en plusieurs versements, par Orange Money ou Moov Money. Simulez votre échéancier gratuitement.')

@section('content')
<section class="hero-slider" id="hero" data-theme="creme" aria-roledescription="carrousel" aria-label="Présentation d’EDUPLAN">
  <div class="hs-deco" aria-hidden="true">
    <span class="hs-blob b1" data-depth="18"></span><span class="hs-blob b2" data-depth="-12"></span><span class="hs-ring" data-depth="26"></span>
    <img class="hs-sym" data-depth="-20" src="{{ asset('assets/img/symbole.svg') }}" alt="">
  </div>
  <div class="container hs-viewport" aria-live="off">
    <div class="hs-slide is-active" data-theme="creme" role="group" aria-roledescription="diapositive" aria-label="1 sur 4 : Familles">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 hs-texte">
          <p class="eyebrow a" style="--i:0">Scolarité sereine</p>
          <h1 class="display-4 mb-3 a" style="--i:1">Payez l’école <span class="vert">étape par étape.</span></h1>
          <p class="lead mb-4 a" style="--i:2">Répartissez les frais de scolarité de vos enfants en plusieurs versements, selon un calendrier clair. Vous savez toujours où vous en êtes.</p>
          <div class="d-flex flex-wrap gap-2 a" style="--i:3"><a class="btn btn-success btn-lg" href="{{ route('demande.create') }}">Faire une demande</a><a class="btn btn-outline-primary btn-lg" href="#simulateur">Simuler mon échéancier</a></div>
        </div>
        <div class="col-lg-5 offset-lg-1"><div class="hs-visuel"><div class="plan hs-card hs-float">
      <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap"><strong class="text-bleu fw-black">Plan de paiement · exemple</strong><span class="pill">2 sur 4 réglées</span></div>
      <div class="d-flex align-items-center gap-3 mb-3"><div class="avatar bleu">AK</div><div><div class="fw-black text-bleu">Aya K.</div><div class="small text-gris fw-bold">CM2 · Année 2026-2027</div></div></div>
      <div class="montant-box mb-3"><span>Prochaine échéance</span><strong><span data-count="25000">25 000</span> F CFA</strong></div>
      <ol class="etapes hs-etapes"><li class="ok" style="--k:0"><span class="pt"></span>Septembre<small>Payé</small></li><li class="ok" style="--k:1"><span class="pt"></span>Novembre<small>Payé</small></li><li class="cours" style="--k:2"><span class="pt"></span>Janvier<small>Prochain</small></li><li class="avenir" style="--k:3"><span class="pt"></span>Mars<small>À venir</small></li></ol>
    </div>
    <div class="hs-chip hs-chip-a"><i class="bi bi-bell-fill text-vert"></i> Rappel envoyé · J-3</div>
    <div class="hs-chip hs-chip-b"><i class="bi bi-receipt text-bleu"></i> Reçu RC-000245</div></div></div>
      </div>
    </div>
    <div class="hs-slide" data-theme="bleu" role="group" aria-roledescription="diapositive" aria-label="2 sur 4 : Mobile money" aria-hidden="true">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 hs-texte">
          <p class="eyebrow a" style="--i:0">Paiement en 2 clics</p>
          <h2 class="display-4 mb-3 a" style="--i:1">Payez depuis votre <span class="vert-clair">téléphone.</span></h2>
          <p class="lead mb-4 a" style="--i:2">Orange Money ou Moov Money : réglez chaque étape où que vous soyez, depuis votre téléphone, et recevez votre reçu par e-mail.</p>
          <div class="d-flex flex-wrap gap-2 a" style="--i:3"><a class="btn btn-success btn-lg" href="{{ route('register') }}">Créer mon compte</a><a class="btn btn-outline-light btn-lg" href="{{ route('processus') }}">Voir le processus</a></div>
        </div>
        <div class="col-lg-5 offset-lg-1"><div class="hs-visuel"><div class="hs-phone hs-float">
      <div class="hs-phone-ecran">
        <div class="d-flex justify-content-between align-items-center mb-3"><img src="{{ asset('assets/img/logo-eduplan.svg') }}" loading="lazy" alt="" height="22"><i class="bi bi-bell text-bleu"></i></div>
        <div class="hs-check"><svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="24"/><path d="M15 27 l8 8 l15 -16"/></svg></div>
        <div class="text-center fw-black text-bleu fs-5 mt-2">Paiement réussi</div>
        <div class="text-center small text-gris fw-bold mb-3">Orange Money · 3 nov.</div>
        <div class="montant-box mb-3 py-2"><span class="small">Échéance 2/4</span><strong class="fs-4">75 000 F</strong></div>
        <div class="etapes-h mb-2"><span class="p ok"></span><span class="l ok"></span><span class="p ok"></span><span class="l ok"></span><span class="p cours"></span><span class="l"></span><span class="p"></span></div>
        <div class="small fw-bold text-gris text-center">2 étapes sur 4 réglées</div>
      </div>
    </div>
    <div class="hs-chip hs-chip-c"><span class="logo-dot" style="background:#F27A1A">OM</span> Orange Money</div>
    <div class="hs-chip hs-chip-d"><span class="logo-dot" style="background:#0066B3">Mv</span> Moov Money</div>
    <div class="hs-chip hs-chip-e"><i class="bi bi-receipt text-vert"></i> Reçu par e-mail</div></div></div>
      </div>
    </div>
    <div class="hs-slide" data-theme="menthe" role="group" aria-roledescription="diapositive" aria-label="3 sur 4 : Simulateur" aria-hidden="true">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 hs-texte">
          <p class="eyebrow a" style="--i:0">Simulation gratuite</p>
          <h2 class="display-4 mb-3 a" style="--i:1">Combien par mois ? <span class="vert">Calculez-le.</span></h2>
          <p class="lead mb-4 a" style="--i:2">Indiquez le montant de la scolarité et le nombre de versements : votre échéancier s’affiche en quelques secondes.</p>
          <div class="d-flex flex-wrap gap-2 a" style="--i:3"><a class="btn btn-success btn-lg" href="#simulateur">Lancer la simulation</a><a class="btn btn-outline-primary btn-lg" href="{{ route('eligibilite') }}">Suis-je éligible ?</a></div>
        </div>
        <div class="col-lg-5 offset-lg-1"><div class="hs-visuel"><div class="plan hs-card hs-float">
      <div class="small fw-bold text-gris">Scolarité annuelle</div>
      <div class="fs-3 fw-black text-bleu mb-1"><span data-count="300000">300 000</span> F CFA</div>
      <div class="d-flex align-items-center gap-2 mb-4"><span class="pill">4 versements</span><span class="pill bleu">tous les 2 mois</span></div>
      <div class="hs-barres"><div class="hs-barre" style="--k:0"><span>75 000</span><i></i><em>Sept.</em></div><div class="hs-barre" style="--k:1"><span>75 000</span><i></i><em>Nov.</em></div><div class="hs-barre" style="--k:2"><span>75 000</span><i></i><em>Janv.</em></div><div class="hs-barre" style="--k:3"><span>75 000</span><i></i><em>Mars</em></div></div>
      <div class="hs-curseur mt-4"><div class="hs-curseur-rail"><i></i></div><div class="d-flex justify-content-between small fw-bold text-gris mt-1"><span>2</span><span>10 versements</span></div></div>
    </div>
    <div class="hs-chip hs-chip-a"><i class="bi bi-lightning-charge-fill text-vert"></i> Résultat en 30 secondes</div></div></div>
      </div>
    </div>
    <div class="hs-slide" data-theme="nuit" role="group" aria-roledescription="diapositive" aria-label="4 sur 4 : Établissements" aria-hidden="true">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 hs-texte">
          <p class="eyebrow a" style="--i:0">Établissements partenaires</p>
          <h2 class="display-4 mb-3 a" style="--i:1">Des frais encaissés <span class="vert-clair">plus régulièrement.</span></h2>
          <p class="lead mb-4 a" style="--i:2">Proposez EDUPLAN aux familles de votre établissement et suivez les paiements de chaque élève en temps réel.</p>
          <div class="d-flex flex-wrap gap-2 a" style="--i:3"><a class="btn btn-success btn-lg" href="#contact">Devenir partenaire</a><a class="btn btn-outline-light btn-lg" href="{{ route('a-propos') }}">Qui sommes-nous</a></div>
        </div>
        <div class="col-lg-5 offset-lg-1"><div class="hs-visuel"><div class="plan hs-card hs-float">
      <div class="d-flex justify-content-between align-items-center mb-3"><strong class="text-bleu fw-black">Établissement · tableau de bord</strong><span class="pill">En direct</span></div>
      <div class="row g-2 mb-3"><div class="col-6"><div class="hs-kpi"><div class="small text-gris fw-bold">Encaissé</div><div class="fw-black text-bleu fs-4"><span data-count="92">92</span> %</div></div></div>
        <div class="col-6"><div class="hs-kpi"><div class="small text-gris fw-bold">Élèves suivis</div><div class="fw-black text-bleu fs-4"><span data-count="148">148</span></div></div></div></div>
      <div class="hs-cols"><div class="hs-col" style="--h:22%;--k:0"></div><div class="hs-col" style="--h:38%;--k:1"></div><div class="hs-col" style="--h:64%;--k:2"></div><div class="hs-col" style="--h:92%;--k:3"></div><div class="hs-col" style="--h:78%;--k:4"></div><div class="hs-col" style="--h:86%;--k:5"></div></div>
      <div class="d-flex justify-content-between small fw-bold text-gris mt-2"><span>Juin</span><span>Nov.</span></div>
    </div>
    <div class="hs-chip hs-chip-b"><i class="bi bi-graph-up-arrow text-vert"></i> Moins d’impayés</div></div></div>
      </div>
    </div>
  </div>
  <div class="container hs-controles">
    <div class="hs-dots"><button class="hs-dot is-active" type="button" data-go="0" aria-label="Aller à la diapositive 1 : Familles"><span class="hs-dot-label">Familles</span><span class="hs-bar"><i></i></span></button><button class="hs-dot" type="button" data-go="1" aria-label="Aller à la diapositive 2 : Mobile money"><span class="hs-dot-label">Mobile money</span><span class="hs-bar"><i></i></span></button><button class="hs-dot" type="button" data-go="2" aria-label="Aller à la diapositive 3 : Simulateur"><span class="hs-dot-label">Simulateur</span><span class="hs-bar"><i></i></span></button><button class="hs-dot" type="button" data-go="3" aria-label="Aller à la diapositive 4 : Établissements"><span class="hs-dot-label">Établissements</span><span class="hs-bar"><i></i></span></button></div>
    <div class="hs-fleches">
      <button class="hs-btn" type="button" data-prev aria-label="Diapositive précédente"><i class="bi bi-arrow-left"></i></button>
      <button class="hs-btn" type="button" data-pause aria-label="Mettre en pause le défilement"><i class="bi bi-pause-fill"></i></button>
      <button class="hs-btn" type="button" data-next aria-label="Diapositive suivante"><i class="bi bi-arrow-right"></i></button>
    </div>
  </div>
  <svg class="courbe" viewBox="0 0 1440 110" preserveAspectRatio="none" aria-hidden="true"><path d="M0 20 Q720 120 1440 20 L1440 110 L0 110Z" fill="#4A9E2F"/><path d="M0 44 Q720 144 1440 44 L1440 110 L0 110Z" fill="#fff"/></svg>
</section>
<section class="section" id="comment">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width:680px"><p class="eyebrow">Comment ça marche</p><h2>Quatre étapes, et l’année est organisée</h2><p>Un parcours simple, pensé pour les familles.</p></div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3"><div class="card-ep creme"><div class="pastille mb-3">1</div><h3 class="h5">Créez votre compte</h3><p class="mb-0">Vos informations et celles de vos enfants, en quelques minutes.</p></div></div><div class="col-md-6 col-lg-3"><div class="card-ep creme"><div class="pastille mb-3">2</div><h3 class="h5">Faites votre demande</h3><p class="mb-0">Indiquez l’établissement, le montant et le nombre de versements souhaité.</p></div></div><div class="col-md-6 col-lg-3"><div class="card-ep creme"><div class="pastille mb-3">3</div><h3 class="h5">Recevez la validation</h3><p class="mb-0">EDUPLAN étudie votre dossier et vous propose votre échéancier.</p></div></div><div class="col-md-6 col-lg-3"><div class="card-ep creme"><div class="pastille mb-3">4</div><h3 class="h5">Payez étape par étape</h3><p class="mb-0">Réglez chaque versement par mobile money et suivez votre avancement.</p></div></div>
    </div>
    <div class="text-center mt-4"><a class="fw-bold" href="{{ route('processus') }}">Voir le processus détaillé <i class="bi bi-arrow-right"></i></a></div>
  </div>
</section>

<section class="section bg-creme" id="simulateur">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width:680px"><p class="eyebrow">Simulateur</p><h2>Combien par versement ?</h2><p>Estimez votre échéancier en quelques secondes. Le plan définitif vous est proposé après étude de votre demande.</p></div>
    <div class="simu row g-0">
      <div class="col-lg-6 gauche">
        <div class="mb-4"><label class="form-label" for="simu-montant">Montant total de la scolarité</label>
          <div class="input-group input-group-lg"><input id="simu-montant" class="form-control fw-bold text-bleu" inputmode="numeric" value="300 000"><span class="input-group-text">F CFA</span></div></div>
        <div class="mb-4"><label class="form-label d-flex justify-content-between" for="simu-n">Nombre de versements <span id="simu-n-val" class="text-vert"></span></label>
          <input id="simu-n" type="range" class="form-range" min="2" max="10" value="4"><div class="d-flex justify-content-between small text-gris fw-bold"><span>2</span><span>10</span></div></div>
        <div class="mb-4"><label class="form-label" for="simu-debut">Premier versement</label><input id="simu-debut" type="month" class="form-control"></div>
        <p class="small text-gris mb-0"><i class="bi bi-info-circle me-1"></i>Simulation indicative, hors frais de service éventuels.</p>
      </div>
      <div class="col-lg-6 droite">
        <p class="eyebrow text-white-50 mb-1" style="color:#9FD08A!important">Votre estimation</p>
        <div class="d-flex align-items-end gap-2 mb-3 flex-wrap"><span class="display-6 fw-black"><span id="simu-par">0</span> F CFA</span><span class="pb-2 opacity-75">par versement</span></div>
        <div id="simu-resultat" class="mb-4" style="max-height:290px;overflow:auto"></div>
        <a class="btn btn-success" id="simu-lien" data-base="{{ route('demande.create') }}" href="{{ route('demande.create') }}">Faire ma demande avec ce plan</a>
      </div>
    </div>
  </div>
</section>

<section class="section" id="avantages">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width:680px"><p class="eyebrow">Pourquoi EDUPLAN</p><h2>La scolarité, sans la pression du gros montant</h2></div>
    <div class="row g-4">
      <div class="col-sm-6 col-lg-3"><div class="card-ep"><svg class="icone-ep" viewBox="0 0 64 64" width="56" height="56" aria-hidden="true"><rect x="10" y="14" width="44" height="40" rx="6" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 26 L54 26 M22 8 L22 18 M42 8 L42 18" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><rect x="34" y="34" width="10" height="10" rx="2.5" fill="#4A9E2F"/></svg><h3 class="h5">Un calendrier clair</h3><p class="mb-0">Les dates et les montants sont fixés à l’avance. Pas de surprise.</p></div></div><div class="col-sm-6 col-lg-3"><div class="card-ep"><svg class="icone-ep" viewBox="0 0 64 64" width="56" height="56" aria-hidden="true"><path d="M18 44 L18 28 Q18 14 32 14 Q46 14 46 28 L46 44 L50 48 L14 48 Z" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M27 54 Q32 58 37 54" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="46" cy="16" r="6" fill="#4A9E2F"/></svg><h3 class="h5">Des rappels</h3><p class="mb-0">Vous êtes prévenu avant chaque échéance, par SMS et e-mail.</p></div></div><div class="col-sm-6 col-lg-3"><div class="card-ep"><svg class="icone-ep" viewBox="0 0 64 64" width="56" height="56" aria-hidden="true"><path d="M14 8 L50 8 L50 56 L44 52 L38 56 L32 52 L26 56 L20 52 L14 56 Z" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M22 20 L42 20 M22 30 L36 30" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><rect x="22" y="38" width="12" height="6" rx="2" fill="#4A9E2F"/></svg><h3 class="h5">Un reçu à chaque étape</h3><p class="mb-0">Chaque versement est tracé et justifié dans votre espace.</p></div></div><div class="col-sm-6 col-lg-3"><div class="card-ep"><svg class="icone-ep" viewBox="0 0 64 64" width="56" height="56" aria-hidden="true"><path d="M14 36 L14 30 Q14 12 32 12 Q50 12 50 30 L50 36" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><rect x="10" y="34" width="10" height="14" rx="3" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><rect x="44" y="34" width="10" height="14" rx="3" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M49 48 Q49 56 38 56" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="34" cy="56" r="4" fill="#4A9E2F"/></svg><h3 class="h5">Une équipe à l’écoute</h3><p class="mb-0">Un imprévu ? On cherche ensemble une solution.</p></div></div>
    </div>
  </div>
</section>

<section class="section pt-0">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-6"><div class="card-ep creme p-4 p-lg-5">
        <svg class="icone-ep" viewBox="0 0 64 64" width="64" height="64" aria-hidden="true"><circle cx="20" cy="18" r="6" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="44" cy="18" r="6" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 50 Q10 30 20 30 Q30 30 30 44 M54 50 Q54 30 44 30 Q34 30 34 44" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="32" cy="38" r="5" fill="#4A9E2F"/><path d="M25 56 Q32 44 39 56 Z" fill="#4A9E2F"/></svg><p class="eyebrow">Pour les parents</p><h2 class="h3">Un budget maîtrisé toute l’année</h2>
        <ul class="list-unstyled my-4"><li class="mb-2"><i class="bi bi-check-circle-fill text-vert me-2"></i>Un seul espace pour tous vos enfants</li><li class="mb-2"><i class="bi bi-check-circle-fill text-vert me-2"></i>Paiement par mobile money, où que vous soyez</li><li class="mb-2"><i class="bi bi-check-circle-fill text-vert me-2"></i>Historique et reçus téléchargeables</li><li class="mb-2"><i class="bi bi-check-circle-fill text-vert me-2"></i>Rappels avant chaque échéance</li></ul>
        <a class="btn btn-primary" href="{{ route('register') }}">Créer mon compte parent</a></div></div>
      <div class="col-lg-6"><div class="card-ep p-4 p-lg-5" style="background:var(--ep-bleu);color:#fff;border:0">
        <svg class="icone-ep" viewBox="0 0 64 64" width="64" height="64" aria-hidden="true"><path d="M8 22 L32 10 L56 22 Z" fill="none" stroke="#FFFFFF" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 28 L14 46 M26 28 L26 46 M38 28 L38 46 M50 28 L50 46" fill="none" stroke="#FFFFFF" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><rect x="8" y="50" width="48" height="5" rx="2" fill="#9FD08A"/></svg><p class="eyebrow" style="color:#9FD08A">Pour les établissements</p><h2 class="h3 text-white">Des frais encaissés plus régulièrement</h2>
        <ul class="list-unstyled my-4"><li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color:#9FD08A"></i>Suivi des paiements par élève</li><li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color:#9FD08A"></i>Moins d’impayés en fin d’année</li><li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color:#9FD08A"></i>Relances gérées par EDUPLAN</li><li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color:#9FD08A"></i>Tableaux de bord et exports</li></ul>
        <a class="btn btn-light" href="#contact">Devenir établissement partenaire</a></div></div>
    </div>
  </div>
</section>

<section class="section bg-creme">
  <div class="container"><div class="row align-items-center g-5">
    <div class="col-lg-5"><p class="eyebrow">Être éligible</p><h2>Êtes-vous éligible à un plan de paiement ?</h2><p class="mb-4">Répondez à 6 questions simples pour le savoir tout de suite. Aucune donnée n’est enregistrée.</p><a class="btn btn-success" href="{{ route('eligibilite') }}#test">Faire le test d’éligibilité</a></div>
    <div class="col-lg-7"><div class="row g-3"><div class="col-sm-6"><div class="card-ep d-flex gap-3 align-items-start p-3"><i class="bi bi-person-vcard fs-3 text-vert"></i><div><div class="fw-black text-bleu">Parent ou tuteur majeur</div><div class="small">Avec une pièce d’identité valide.</div></div></div></div><div class="col-sm-6"><div class="card-ep d-flex gap-3 align-items-start p-3"><i class="bi bi-mortarboard fs-3 text-vert"></i><div><div class="fw-black text-bleu">Enfant scolarisé</div><div class="small">Inscrit ou en cours d’inscription.</div></div></div></div><div class="col-sm-6"><div class="card-ep d-flex gap-3 align-items-start p-3"><i class="bi bi-phone fs-3 text-vert"></i><div><div class="fw-black text-bleu">Un numéro mobile money</div><div class="small">À votre nom, actif.</div></div></div></div><div class="col-sm-6"><div class="card-ep d-flex gap-3 align-items-start p-3"><i class="bi bi-briefcase fs-3 text-vert"></i><div><div class="fw-black text-bleu">Des revenus réguliers</div><div class="small">Activité salariée ou indépendante.</div></div></div></div></div></div>
  </div></div>
</section>

<section class="section" id="faq">
  <div class="container"><div class="row g-5">
    <div class="col-lg-4"><p class="eyebrow">Questions fréquentes</p><h2>Vous vous demandez…</h2><p>Vous ne trouvez pas votre réponse ? <a href="#contact">Écrivez-nous</a>.</p></div>
    <div class="col-lg-8"><div class="accordion accordion-ep" id="faqAcc">
      @foreach ($faq as $i => [$q, $r])
        <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#q{{ $i }}" aria-expanded="{{ $i ? 'false' : 'true' }}" aria-controls="q{{ $i }}">{{ $q }}</button></h3>
          <div id="q{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faqAcc"><div class="accordion-body">{{ $r }}@if ($i === 4) <a href="{{ route('eligibilite') }}#documents">Voir la liste</a>.@endif</div></div></div>
      @endforeach
    </div></div>
  </div></div>
</section>

<section class="section bg-creme" id="contact">
  <div class="container"><div class="row g-5">
    <div class="col-lg-5"><p class="eyebrow">Contact</p><h2>Parlons de votre projet</h2><p class="mb-4">Parent ou établissement, laissez-nous vos coordonnées : un conseiller vous rappelle.</p>
      <div class="card-ep p-3 mb-4 h-auto"><div class="fw-black text-bleu mb-2"><i class="bi bi-phone text-vert me-1"></i>Paiement mobile</div>@foreach (collect(config('eduplan.moyens'))->filter(fn ($m) => ! empty($m['numero'])) as $m)<div class="d-flex align-items-center gap-2 py-1"><span class="logo-dot" style="background:{{ $m['couleur'] }}">{{ mb_substr($m['abr'], 0, 2) }}</span><span class="fw-bold">{{ $m['libelle'] }}</span><span class="ms-auto fw-black text-bleu">{{ $m['numero'] }}</span></div>@endforeach</div>
      <ul class="list-unstyled fw-bold text-bleu"><li class="mb-2"><i class="bi bi-telephone text-vert me-2"></i>{{ config('eduplan.contact.telephone') }}</li><li class="mb-2"><i class="bi bi-whatsapp text-vert me-2"></i>WhatsApp : <a href="{{ config('eduplan.reseaux.whatsapp') }}" target="_blank" rel="noopener">{{ config('eduplan.contact.whatsapp') }}</a></li><li class="mb-2"><i class="bi bi-envelope text-vert me-2"></i><a href="mailto:{{ config('eduplan.contact.email') }}">{{ config('eduplan.contact.email') }}</a></li><li class="mb-2"><i class="bi bi-geo-alt text-vert me-2"></i>{{ config('eduplan.contact.adresse') }}</li><li class="d-flex flex-wrap gap-3">@if (config('eduplan.reseaux.facebook'))<a href="{{ config('eduplan.reseaux.facebook') }}" target="_blank" rel="noopener me"><i class="bi bi-facebook text-vert me-2"></i>Facebook</a>@endif @if (config('eduplan.reseaux.linkedin'))<a href="{{ config('eduplan.reseaux.linkedin') }}" target="_blank" rel="noopener me"><i class="bi bi-linkedin text-vert me-2"></i>LinkedIn</a>@endif</li></ul></div>
    <div class="col-lg-7"><form class="card-ep card-ombre p-4" novalidate method="POST" action="{{ route('contact.store') }}" data-ajax>
      @csrf
      <div class="d-none" aria-hidden="true"><label>Site web <input name="site_web" tabindex="-1" autocomplete="off"></label></div>
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="c-nom">Nom et prénoms</label><input id="c-nom" name="nom" class="form-control" maxlength="120" required autocomplete="name"><div class="invalid-feedback">Indiquez votre nom.</div></div>
        <div class="col-md-6"><label class="form-label" for="c-tel">Téléphone</label><div class="input-group"><span class="input-group-text">+226</span><input id="c-tel" name="telephone" class="form-control" required inputmode="tel" pattern="[0-9 ]{8,11}" placeholder="70 12 34 56"><div class="invalid-feedback">Numéro à 8 chiffres.</div></div></div>
        <div class="col-md-6"><label class="form-label" for="c-profil">Vous êtes</label><select id="c-profil" name="profil" class="form-select"><option>Parent d’élève</option><option>Établissement scolaire</option><option>Autre</option></select></div>
        <div class="col-md-6"><label class="form-label" for="c-mail">E-mail <span class="text-gris fw-semibold">(facultatif)</span></label><input id="c-mail" name="email" type="email" class="form-control" autocomplete="email"></div>
        <div class="col-12"><label class="form-label" for="c-msg">Message</label><textarea id="c-msg" name="message" class="form-control" rows="4" maxlength="2000"></textarea></div>
        <div class="col-12"><button class="btn btn-success" type="submit">Être rappelé</button></div>
      </div></form></div>
  </div></div>
</section>
@endsection

@push('jsonld')
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]])->all()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
</script>
@endpush

@push('scripts')
<script src="{{ asset('assets/js/slider.js') }}" defer></script>
@endpush
