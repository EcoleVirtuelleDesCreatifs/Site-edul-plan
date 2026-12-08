<!doctype html>
<html lang="fr">
<head>
@include('partials.head')
</head>
<body @include('partials.flash', ['masquerErreurs' => true])>
<div class="auth"><div class="visuel">
    <a href="{{ route('home') }}"><img src="{{ asset('assets/img/logo-eduplan-blanc.svg') }}" alt="EDUPLAN · accueil" height="46"></a>
    <div style="max-width:440px;position:relative;z-index:1">
      @yield('visuel')
    </div>
    <p class="small opacity-50 mb-0" style="position:relative;z-index:1">© {{ date('Y') }} EDUPLAN</p>
    <svg class="courbe" viewBox="0 0 1440 140" preserveAspectRatio="none" aria-hidden="true"><path d="M0 30 Q720 150 1440 30 L1440 140 L0 140Z" fill="#4A9E2F"/><path d="M0 60 Q720 180 1440 60 L1440 140 L0 140Z" fill="#0A2659"/></svg>
  </div>
  <div class="formulaire">
    @yield('content')
  </div>
</div>
@yield('modals')
<script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}" defer></script>
<script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
