@extends('legal.cadre', ['titre' => 'Conditions générales d’utilisation'])
@section('title', 'Conditions générales d’utilisation')
@section('description', 'Conditions générales d’utilisation du service EDUPLAN de paiement échelonné de la scolarité.')
@section('texte')
{{-- À FAIRE VALIDER PAR LE CONSEIL JURIDIQUE D'EDUPLAN --}}
<h2>1. Objet</h2>
<p>EDUPLAN propose aux parents et tuteurs un service de paiement échelonné des frais de scolarité, selon un échéancier validé par EDUPLAN.</p>
<h2>2. Compte parent</h2>
<p>L’inscription est réservée aux personnes majeures. Le parent garantit l’exactitude des informations fournies et la confidentialité de son mot de passe et de son code PIN de paiement.</p>
<h2>3. Demande et plan de paiement</h2>
<p>Toute demande fait l’objet d’une étude. EDUPLAN peut demander des pièces complémentaires, accepter, ajuster ou refuser une demande. Le plan validé (montants, dates, frais éventuels) est communiqué avant le premier paiement.</p>
<h2>4. Paiements</h2>
<p>Les paiements s’effectuent par transfert Orange Money ou Moov Money vers les numéros marchands d’EDUPLAN indiqués sur le site. Le parent déclare la référence de la transaction dans son espace ; un reçu est émis après vérification du paiement par EDUPLAN.</p>
<h2>5. Retards</h2>
<p>En cas de difficulté, le parent s’engage à contacter EDUPLAN avant l’échéance. Des rappels et relances sont envoyés automatiquement. Des solutions (report, nouveau calendrier) peuvent être proposées.</p>
<h2>6. Données personnelles</h2>
<p>Voir la <a href="{{ route('legal.confidentialite') }}">politique de confidentialité</a>.</p>
<h2>7. Droit applicable</h2>
<p>Les présentes conditions sont régies par le droit burkinabè. Tout litige relève des juridictions de Ouagadougou.</p>
@endsection
