@extends('legal.cadre', ['titre' => 'Mentions légales'])
@section('title', 'Mentions légales')
@section('description', 'Mentions légales du site EDUPLAN : éditeur, hébergement, propriété intellectuelle.')
@section('texte')
{{-- À COMPLÉTER PAR EDUPLAN : raison sociale, RCCM, capital, siège, directeur de publication, hébergeur --}}
<h2>Éditeur du site</h2>
<p>Le site {{ parse_url(config('app.url'), PHP_URL_HOST) }} est édité par EDUPLAN, {{ config('eduplan.contact.adresse') }}.<br>
Téléphone : {{ config('eduplan.contact.telephone') }} · E-mail : {{ config('eduplan.contact.email') }}<br>
Registre du commerce (RCCM) : <em>à compléter</em> · Directeur de la publication : <em>à compléter</em>.</p>
<h2>Hébergement</h2>
<p>Le site est hébergé par : <em>nom, adresse et téléphone de l’hébergeur à compléter</em>.</p>
<h2>Propriété intellectuelle</h2>
<p>La marque EDUPLAN, son logo, sa charte graphique et l’ensemble des contenus du site sont protégés. Toute reproduction sans autorisation écrite est interdite.</p>
<h2>Responsabilité</h2>
<p>Les simulations proposées sur le site sont indicatives. Seul le plan de paiement validé par EDUPLAN et affiché dans l’espace parent engage les parties.</p>
@endsection
