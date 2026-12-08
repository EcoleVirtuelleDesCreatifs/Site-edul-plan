@extends('layouts.public')
@section('content')
<section class="hero-page"><div class="container">
  @include('partials.fil-ariane', ['items' => [[$titre, null]]])
  <h1 class="display-5 mb-0">{{ $titre }}</h1>
</div>@include('partials.courbe')</section>
<section class="section pt-4"><div class="container legal" style="max-width:860px">
  <p class="text-gris small">Dernière mise à jour : {{ date_fr(now()->startOfMonth()) }}</p>
  @yield('texte')
  <p class="mt-5 small text-gris">Une question ? Écrivez-nous à <a href="mailto:{{ config('eduplan.contact.email') }}">{{ config('eduplan.contact.email') }}</a>.</p>
</div></section>
@endsection
