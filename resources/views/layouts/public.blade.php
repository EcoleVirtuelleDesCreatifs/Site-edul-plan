<!doctype html>
<html lang="fr">
<head>
@include('partials.head')
</head>
<body @include('partials.flash')>
<a class="visually-hidden-focusable" href="#contenu">Aller au contenu</a>
<nav class="navbar navbar-expand-lg navbar-ep sticky-top py-2" aria-label="Navigation principale">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}"><img src="{{ asset('assets/img/logo-eduplan.svg') }}" alt="EDUPLAN · accueil" width="160" height="40"></a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu"><i class="bi bi-list fs-2 text-bleu"></i></button>
    <div class="collapse navbar-collapse" id="menu">
      @php $liens = [['home', 'Accueil'], ['a-propos', 'Qui sommes-nous'], ['processus', 'Processus'], ['eligibilite', 'Éligibilité'], ['demande.create', 'Faire une demande']]; @endphp
      <ul class="navbar-nav mx-auto gap-lg-1 my-3 my-lg-0">
        @foreach ($liens as [$r, $lib])
          <li class="nav-item"><a class="nav-link {{ request()->routeIs($r) ? 'active' : '' }}" href="{{ route($r) }}" @if(request()->routeIs($r)) aria-current="page" @endif>{{ $lib }}</a></li>
        @endforeach
      </ul>
      <div class="d-flex gap-2 flex-wrap">
        @auth
          @if (auth()->user()->estStaff())
            <a class="btn btn-primary btn-sm px-3" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>Back-office</a>
          @else
            <a class="btn btn-primary btn-sm px-3" href="{{ route('espace.dashboard') }}"><i class="bi bi-person-circle me-1"></i>Mon espace</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-ghost btn-sm px-3" type="submit"><i class="bi bi-box-arrow-right"></i><span class="visually-hidden">Déconnexion</span></button></form>
          @endif
        @else
          <a class="btn btn-outline-primary btn-sm px-3" href="{{ route('login') }}"><i class="bi bi-person me-1"></i>Se connecter</a>
          <a class="btn btn-success btn-sm px-3" href="{{ route('register') }}">Créer un compte</a>
        @endauth
      </div>
    </div>
  </div>
</nav>
<main id="contenu">
@yield('content')
</main>
<footer class="pied">
  <svg class="courbe" viewBox="0 0 1440 110" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0 L1440 0 L1440 66 Q720 166 0 66Z" fill="#4A9E2F"/><path d="M0 0 L1440 0 L1440 40 Q720 140 0 40Z" fill="@yield('fond_pied', '#FBF6EC')"/></svg>
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <img src="{{ asset('assets/img/logo-eduplan-blanc.svg') }}" alt="EDUPLAN" height="48" class="mb-3" loading="lazy">
        <p class="mb-3">Payer l’école étape par étape. Un plan de paiement clair pour la scolarité de vos enfants.</p>
        <div class="reseaux">
          <a href="{{ config('eduplan.reseaux.facebook') }}" aria-label="Facebook" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
          <a href="{{ config('eduplan.reseaux.instagram') }}" aria-label="Instagram" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
          <a href="{{ config('eduplan.reseaux.linkedin') }}" aria-label="LinkedIn" target="_blank" rel="noopener"><i class="bi bi-linkedin"></i></a>
          <a href="{{ config('eduplan.reseaux.whatsapp') }}" aria-label="WhatsApp" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>
      <div class="col-6 col-lg-2"><h2 class="h6">EDUPLAN</h2><ul><li><a href="{{ route('a-propos') }}">Qui sommes-nous</a></li><li><a href="{{ route('a-propos') }}#mission">Notre mission</a></li><li><a href="{{ route('processus') }}">Le processus</a></li><li><a href="{{ route('home') }}#faq">Questions fréquentes</a></li></ul></div>
      <div class="col-6 col-lg-2"><h2 class="h6">Familles</h2><ul><li><a href="{{ route('eligibilite') }}">Être éligible</a></li><li><a href="{{ route('demande.create') }}">Faire une demande</a></li><li><a href="{{ route('register') }}">Créer un compte</a></li><li><a href="{{ route('espace.dashboard') }}">Espace parent</a></li></ul></div>
      <div class="col-lg-4"><h2 class="h6">Contact</h2><ul>
        <li><i class="bi bi-telephone me-2"></i><a href="tel:{{ preg_replace('/\s/', '', config('eduplan.contact.telephone')) }}">{{ config('eduplan.contact.telephone') }}</a></li>
        <li><i class="bi bi-envelope me-2"></i><a href="mailto:{{ config('eduplan.contact.email') }}">{{ config('eduplan.contact.email') }}</a></li>
        <li><i class="bi bi-geo-alt me-2"></i>{{ config('eduplan.contact.adresse') }}</li>
        <li><i class="bi bi-clock me-2"></i>{{ config('eduplan.contact.horaires') }}</li></ul></div>
    </div>
    <div class="bas d-flex flex-wrap justify-content-between gap-2">
      <span>© {{ date('Y') }} EDUPLAN · Tous droits réservés</span>
      <span><a href="{{ route('legal.mentions') }}">Mentions légales</a> · <a href="{{ route('legal.confidentialite') }}">Confidentialité</a> · <a href="{{ route('legal.cgu') }}">CGU</a> · <a href="{{ route('admin.login') }}" rel="nofollow">Administration</a></span>
    </div>
  </div>
</footer>
<script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}" defer></script>
<script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
