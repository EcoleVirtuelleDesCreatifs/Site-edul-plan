@extends('layouts.public')
@section('title', 'Le processus en 6 étapes')
@section('description', 'De la création du compte au dernier versement : les 6 étapes pour payer la scolarité par mobile money avec EDUPLAN, les documents à fournir et que faire en cas d’imprévu.')

@section('content')
<section class="hero-page">
  <div class="container">
    @include('partials.fil-ariane', ['items' => [['Processus', null]]])
    <p class="eyebrow">Comment ça marche</p><h1 class="display-5 mb-3" style="max-width:820px">Le processus, <span class="vert">étape par étape</span></h1>
    <p class="lead mb-0" style="max-width:680px">De la création de votre compte jusqu’au dernier versement, voici comment se déroule votre plan de paiement.</p>
  </div>
  <svg class="courbe" viewBox="0 0 1440 110" preserveAspectRatio="none" aria-hidden="true"><path d="M0 20 Q720 120 1440 20 L1440 110 L0 110Z" fill="#4A9E2F"/><path d="M0 44 Q720 144 1440 44 L1440 110 L0 110Z" fill="#fff"/></svg>
</section>
<section class="section"><div class="container"><div class="row g-5">
  <div class="col-lg-7"><ol class="timeline"><li><span class="pastille">1</span><div class="card-ep"><h3 class="h4 mb-2">Créer votre compte parent</h3><p>Renseignez votre identité, vos coordonnées et vérifiez votre numéro de téléphone par code SMS.</p>
      <div class="d-flex flex-wrap gap-2 mb-3"><span class="pill bleu"><i class="bi bi-check2 me-1"></i>Pièce d’identité</span><span class="pill bleu"><i class="bi bi-check2 me-1"></i>Numéro de téléphone actif</span></div>
      <a class="btn btn-sm btn-success" href="{{ route('register') }}">Créer mon compte</a></div></li><li><span class="pastille">2</span><div class="card-ep"><h3 class="h4 mb-2">Ajouter vos enfants</h3><p>Pour chaque enfant : nom, date de naissance, classe et établissement fréquenté.</p>
      <div class="d-flex flex-wrap gap-2 "><span class="pill bleu"><i class="bi bi-check2 me-1"></i>Certificat d’inscription ou de scolarité</span></div>
      </div></li><li><span class="pastille">3</span><div class="card-ep"><h3 class="h4 mb-2">Faire votre demande de plan</h3><p>Indiquez le montant de la scolarité, le nombre de versements souhaité et la date du premier versement. Joignez vos justificatifs.</p>
      <div class="d-flex flex-wrap gap-2 mb-3"><span class="pill bleu"><i class="bi bi-check2 me-1"></i>Facture ou fiche de frais de l’établissement</span><span class="pill bleu"><i class="bi bi-check2 me-1"></i>Justificatif de revenus</span><span class="pill bleu"><i class="bi bi-check2 me-1"></i>Justificatif de domicile</span></div>
      <a class="btn btn-sm btn-success" href="{{ route('demande.create') }}">Faire une demande</a></div></li><li><span class="pastille">4</span><div class="card-ep"><h3 class="h4 mb-2">Étude de votre dossier</h3><p>L’équipe EDUPLAN vérifie votre dossier et contacte l’établissement si nécessaire. Vous suivez l’avancement dans votre espace.</p>
      <div class="d-flex flex-wrap gap-2 "><span class="pill bleu"><i class="bi bi-check2 me-1"></i>Délai indicatif : quelques jours ouvrés (à préciser)</span></div>
      </div></li><li><span class="pastille">5</span><div class="card-ep"><h3 class="h4 mb-2">Validation et signature</h3><p>Vous recevez votre échéancier définitif : dates, montants, coût total. Vous l’acceptez en ligne.</p>
      <div class="d-flex flex-wrap gap-2 "><span class="pill bleu"><i class="bi bi-check2 me-1"></i>Échéancier signé électroniquement</span></div>
      </div></li><li><span class="pastille">6</span><div class="card-ep"><h3 class="h4 mb-2">Paiement étape par étape</h3><p>Vous réglez chaque versement depuis votre espace par mobile money ou carte. Un reçu est émis à chaque paiement et l’établissement est informé.</p>
      <div class="d-flex flex-wrap gap-2 mb-3"><span class="pill bleu"><i class="bi bi-check2 me-1"></i>Rappel avant chaque échéance</span><span class="pill bleu"><i class="bi bi-check2 me-1"></i>Reçu téléchargeable</span></div>
      <a class="btn btn-sm btn-success" href="{{ route('espace.dashboard') }}">Voir l’espace parent</a></div></li></ol></div>
  <div class="col-lg-5"><div class="sticky-lg-top" style="top:100px">
    <div class="card-ep creme mb-4"><h3 class="h5 mb-3">Moyens de paiement</h3>
      <div class="row g-2"><div class="col-6"><div class="methode py-2"><span class="logo-pay" style="background:#F27A1A">OM</span>Orange Money</div></div><div class="col-6"><div class="methode py-2"><span class="logo-pay" style="background:#E5B800">MoMo</span>MTN MoMo</div></div><div class="col-6"><div class="methode py-2"><span class="logo-pay" style="background:#0066B3">Moov</span>Moov Money</div></div><div class="col-6"><div class="methode py-2"><span class="logo-pay" style="background:#1DC8F2">W</span>Wave</div></div><div class="col-6"><div class="methode py-2"><span class="logo-pay" style="background:#0B2E6B">CB</span>Carte bancaire</div></div><div class="col-6"><div class="methode py-2"><span class="logo-pay" style="background:#4A5468">VIR</span>Virement</div></div></div>
      {{-- À VALIDER PAR EDUPLAN : Liste indicative, à confirmer par EDUPLAN. --}}</div>
    <div class="card-ep"><h3 class="h5 mb-3"><i class="bi bi-life-preserver text-vert me-2"></i>En cas d’imprévu</h3>
      <p>Un retard de paiement peut arriver. Prévenez-nous <strong>avant la date d’échéance</strong> : nous étudions avec vous un report ou un nouveau calendrier.</p>
      <ol class="small mb-0"><li>Rappel automatique quelques jours avant l’échéance.</li><li>Relance douce le jour J en cas de non-paiement.</li><li>Appel d’un conseiller pour trouver une solution.</li></ol></div>
  </div></div>
</div></div></section>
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
