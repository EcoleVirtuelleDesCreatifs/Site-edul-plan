@extends('legal.cadre', ['titre' => 'Politique de confidentialité'])
@section('title', 'Politique de confidentialité')
@section('description', 'Comment EDUPLAN collecte, utilise et protège les données personnelles des familles, conformément à la loi ivoirienne n° 2013-450.')
@section('texte')
{{-- À FAIRE VALIDER PAR LE CONSEIL JURIDIQUE D'EDUPLAN --}}
<p>EDUPLAN accorde une grande importance à la protection des données personnelles des familles. Cette politique s’inscrit dans le cadre de la loi n° 2013-450 du 19 juin 2013 relative à la protection des données à caractère personnel en Côte d’Ivoire.</p>
<h2>Données collectées</h2>
<p>Identité et coordonnées du parent, pièce d’identité, informations sur les enfants et leur établissement, justificatifs (domicile, revenus, inscription), historique des demandes et des paiements.</p>
<h2>Utilisation</h2>
<ul><li>étude des demandes de plan de paiement ;</li><li>gestion des échéances, des paiements et des reçus ;</li><li>envoi des rappels et des informations liées à votre compte (SMS, e-mail, WhatsApp) ;</li><li>respect de nos obligations légales et prévention de la fraude.</li></ul>
<h2>Destinataires</h2>
<p>Les données sont accessibles à l’équipe EDUPLAN habilitée, selon son rôle, et aux prestataires techniques strictement nécessaires (hébergement, envoi de SMS et d’e-mails, agrégateur de paiement). L’établissement scolaire peut être informé de l’état des paiements de l’élève concerné.</p>
<h2>Sécurité</h2>
<p>Les justificatifs sont stockés dans un espace privé, jamais accessible par une adresse publique. Les mots de passe et codes PIN sont chiffrés. Chaque action de l’équipe est tracée dans un journal d’activité.</p>
<h2>Durée de conservation</h2>
<p>Les données sont conservées pendant la durée de la relation puis archivées pendant la durée légale applicable aux pièces comptables.</p>
<h2>Vos droits</h2>
<p>Vous pouvez accéder à vos données, les faire rectifier ou demander leur suppression en écrivant à {{ config('eduplan.contact.email') }}. Vous pouvez également saisir l’ARTCI.</p>
@endsection
