<!doctype html>
<html lang="fr">
<head>
@section('robots', 'noindex, nofollow')
@include('partials.head')
</head>
<body>
<main class="min-vh-100 d-flex align-items-center bg-creme"><div class="container text-center py-5" style="max-width:640px">
  <a href="{{ url('/') }}"><img src="{{ asset('assets/img/logo-eduplan.svg') }}" alt="EDUPLAN" height="46" class="mb-5"></a>
  <div class="display-1 fw-black text-vert mb-2">{{ $code }}</div>
  <h1 class="h2 mb-3">{{ $titre }}</h1>
  <p class="lead mb-4">{{ $texte }}</p>
  <div class="d-flex justify-content-center gap-2 flex-wrap"><a class="btn btn-success" href="{{ url('/') }}">Retour à l’accueil</a>@auth<a class="btn btn-outline-primary" href="{{ auth()->user()->estStaff() ? route('admin.dashboard') : route('espace.dashboard') }}">Mon espace</a>@endauth</div>
</div></main>
</body>
</html>
