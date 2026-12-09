{{-- En-tête commun : SEO, réseaux sociaux, données structurées --}}
@php
    $titre = trim($__env->yieldContent('title'));
    $titreComplet = $titre ? $titre.' · EDUPLAN' : 'Payer l’école étape par étape · EDUPLAN';
    $description = trim($__env->yieldContent('description')) ?: config('eduplan.description');
    $canonique = trim($__env->yieldContent('canonical')) ?: url()->current();
    $robots = trim($__env->yieldContent('robots')) ?: (app()->environment('production') ? 'index, follow, max-image-preview:large' : 'noindex, nofollow');
    $image = asset('assets/img/og-eduplan.png');
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $titreComplet }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonique }}">
<meta name="theme-color" content="#0B2E6B">
<meta name="author" content="EDUPLAN">
<meta name="geo.region" content="BF">
<meta name="geo.placename" content="Ouagadougou">

<meta property="og:type" content="website">
<meta property="og:site_name" content="EDUPLAN">
<meta property="og:locale" content="fr_BF">
<meta property="og:title" content="{{ $titreComplet }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonique }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $titreComplet }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">

<link rel="icon" href="{{ asset('assets/img/favicon.svg') }}" type="image/svg+xml">
<link rel="icon" href="{{ asset('assets/img/favicon-32.png') }}" sizes="32x32">
<link rel="apple-touch-icon" href="{{ asset('assets/img/favicon-180.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<link rel="preload" href="{{ asset('assets/fonts/Nunito.ttf') }}" as="font" type="font/ttf" crossorigin>
<link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/eduplan.css') }}?v={{ filemtime(public_path('assets/css/eduplan.css')) }}">

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'FinancialService',
            '@id' => url('/').'#organisation',
            'name' => 'EDUPLAN',
            'description' => config('eduplan.description'),
            'url' => url('/'),
            'logo' => asset('assets/img/favicon-512.png'),
            'image' => $image,
            'email' => config('eduplan.contact.email'),
            'telephone' => config('eduplan.contact.telephone'),
            'areaServed' => ['@type' => 'Country', 'name' => 'Burkina Faso'],
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => config('eduplan.contact.rue'), 'addressLocality' => config('eduplan.contact.ville'), 'addressRegion' => config('eduplan.contact.region'), 'addressCountry' => config('eduplan.contact.pays')],
            'openingHours' => 'Mo-Fr 08:00-18:00',
            'currenciesAccepted' => 'XOF',
            'paymentAccepted' => 'Orange Money, Moov Money',
            'priceRange' => 'XOF',
            'sameAs' => array_values(array_filter(\Illuminate\Support\Arr::except(config('eduplan.reseaux'), ['whatsapp']))),
        ],
        [
            '@type' => 'WebSite',
            '@id' => url('/').'#site',
            'url' => url('/'),
            'name' => 'EDUPLAN',
            'inLanguage' => 'fr-BF',
            'publisher' => ['@id' => url('/').'#organisation'],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
</script>
@stack('jsonld')
@stack('head')
