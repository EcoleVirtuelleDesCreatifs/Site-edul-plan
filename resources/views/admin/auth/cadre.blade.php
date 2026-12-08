<!doctype html>
<html lang="fr">
<head>
@section('robots', 'noindex, nofollow')
@include('partials.head')
</head>
<body class="bg-bleu" @include('partials.flash', ['masquerErreurs' => true])>
<div class="min-vh-100 d-flex align-items-center justify-content-center p-3" style="background:var(--ep-bleu);position:relative;overflow:hidden">
  <svg class="courbe" style="height:180px" viewBox="0 0 1440 140" preserveAspectRatio="none" aria-hidden="true"><path d="M0 30 Q720 150 1440 30 L1440 140 L0 140Z" fill="#4A9E2F"/><path d="M0 60 Q720 180 1440 60 L1440 140 L0 140Z" fill="#0A2659"/></svg>
  <div class="bg-white p-4 p-md-5 shadow-lg" style="border-radius:26px;max-width:440px;width:100%;position:relative;z-index:1">
    <img src="{{ asset('assets/img/logo-eduplan.svg') }}" alt="EDUPLAN" height="44" class="mb-4">
    @yield('carte')
  </div>
</div>
<script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}" defer></script>
<script src="{{ asset('assets/js/main.js') }}" defer></script>
</body>
</html>
