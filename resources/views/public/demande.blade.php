@extends('layouts.public')
@section('title', 'Faire une demande de plan de paiement')
@section('description', 'Demandez en 5 minutes votre plan de paiement de la scolarité : enfant, établissement, nombre de versements, justificatifs. Réponse rapide par SMS et e-mail.')

@section('content')
<section class="hero-page">
  <div class="container">
    @include('partials.fil-ariane', ['items' => [['Faire une demande', null]]])
    <p class="eyebrow">Demande</p><h1 class="display-5 mb-3" style="max-width:820px">Demande de <span class="vert">plan de paiement</span></h1>
    <p class="lead mb-0" style="max-width:680px">Cinq étapes, environ 5 minutes. Vous recevez la réponse par SMS, par e-mail et dans votre espace parent.</p>
  </div>
  @include('partials.courbe')
</section>
<section class="section pt-4"><div class="container" style="max-width:980px">
@if (! $parent)
  <div class="card-ep card-ombre p-4 p-lg-5 text-center">
    <svg class="icone-ep mx-auto" viewBox="0 0 64 64" width="80" height="80" aria-hidden="true"><circle cx="32" cy="22" r="10" fill="none" stroke="#0B2E6B" stroke-width="4.2"/><path d="M12 56 Q12 36 32 36 Q52 36 52 56" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round"/><circle cx="48" cy="18" r="6" fill="#4A9E2F"/></svg>
    <h2 class="h3 mb-2">Un compte parent est nécessaire</h2>
    <p class="mb-4 mx-auto" style="max-width:560px">Pour protéger vos informations et vos justificatifs, la demande se fait depuis votre compte. Vos enfants enregistrés seront préremplis.</p>
    <div class="d-flex justify-content-center gap-2 flex-wrap mb-4"><a class="btn btn-success btn-lg" href="{{ route('register') }}">Créer mon compte</a><a class="btn btn-outline-primary btn-lg" href="{{ route('login') }}">J’ai déjà un compte</a></div>
    <div class="row g-3 text-start mt-2">
      @foreach ([['bi-person-badge', 'L’enfant', 'Nom, classe, date de naissance'], ['bi-building', 'L’établissement', 'Nom, commune, frais de scolarité'], ['bi-calendar2-week', 'Le plan', 'De '.parametre('versements_min', 2).' à '.parametre('versements_max', 10).' versements'], ['bi-cloud-arrow-up', 'Les documents', 'Identité, inscription, revenus'], ['bi-send-check', 'L’envoi', 'Réponse par SMS et e-mail']] as [$ico, $t, $s])
        <div class="col-sm-6 col-lg"><div class="bg-creme rounded-4 p-3 h-100"><i class="bi {{ $ico }} fs-4 text-vert"></i><div class="fw-black text-bleu mt-1">{{ $t }}</div><div class="small">{{ $s }}</div></div></div>
      @endforeach
    </div>
  </div>
@else
  <div class="alert bg-bleu-10 border-0 d-flex flex-wrap flex-md-nowrap gap-3 align-items-center mb-4"><i class="bi bi-person-check fs-3 text-bleu"></i><div class="flex-grow-1"><strong class="text-bleu">Connecté en tant que {{ $parent->nom_complet }}.</strong> Choisissez un enfant enregistré pour préremplir la demande.</div><a class="btn btn-sm btn-primary" href="{{ route('espace.dashboard') }}">Mon espace</a></div>
  <div class="wizard-steps" id="dm-steps"><div class="ws active"><span>Enfant</span></div><div class="ws"><span>Établissement</span></div><div class="ws"><span>Plan</span></div><div class="ws"><span>Documents</span></div><div class="ws"><span>Validation</span></div></div>
  <form id="form-demande" class="card-ep card-ombre p-4 p-lg-5" novalidate method="POST" action="{{ route('demande.store') }}" enctype="multipart/form-data"
        data-min="{{ parametre('montant_min', 50000) }}" data-frais-pct="{{ parametre('frais_service_pct', 0) }}"
        data-montant="{{ (int) request('montant') ?: '' }}" data-versements="{{ (int) request('versements') ?: '' }}" data-debut="{{ request('debut') }}">
    @csrf
    <input type="hidden" name="enfant_id" id="d-enfant-id">
    <div class="wizard-panel active" data-step="0"><h2 class="h4 mb-1">L’enfant concerné</h2><p class="text-gris mb-4">Pour qui faites-vous cette demande ?</p>
      @if ($enfants->isNotEmpty())
        <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Enfants enregistrés">
          @foreach ($enfants as $e)
            <button type="button" class="btn btn-sm btn-outline-primary" data-enfant="{{ json_encode(['id' => $e->id, 'nom' => $e->nom, 'prenoms' => $e->prenoms, 'naiss' => $e->date_naissance?->format('Y-m-d'), 'sexe' => $e->sexe, 'classe' => $e->classe, 'etab' => $e->ecole, 'commune' => $e->etablissement?->commune, 'lien' => $e->lien, 'matricule' => $e->matricule]) }}"><i class="bi bi-person me-1"></i>{{ $e->prenoms }}</button>
          @endforeach
          <button type="button" class="btn btn-sm btn-ghost" data-enfant="nouveau"><i class="bi bi-plus-lg me-1"></i>Autre enfant</button>
        </div>
      @endif
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="d-nom">Nom de l’enfant</label><input id="d-nom" name="enfant_nom" class="form-control text-uppercase" required maxlength="80" value="{{ $parent->nom }}"><div class="invalid-feedback">Champ obligatoire.</div></div>
        <div class="col-md-6"><label class="form-label" for="d-prenom">Prénoms</label><input id="d-prenom" name="enfant_prenoms" class="form-control" required maxlength="120"><div class="invalid-feedback">Champ obligatoire.</div></div>
        <div class="col-md-4"><label class="form-label" for="d-naiss">Date de naissance</label><input id="d-naiss" name="enfant_naissance" type="date" class="form-control" required max="{{ now()->subDay()->toDateString() }}"><div class="invalid-feedback">Champ obligatoire.</div></div>
        <div class="col-md-4"><label class="form-label" for="d-sexe">Sexe</label><select id="d-sexe" name="enfant_sexe" class="form-select" required><option value="">Choisir…</option><option>Fille</option><option>Garçon</option></select><div class="invalid-feedback">Choisissez.</div></div>
        <div class="col-md-4"><label class="form-label" for="d-classe">Classe</label><select id="d-classe" name="classe" class="form-select" required><option value="">Choisir…</option>@foreach (config('eduplan.classes') as $c)<option>{{ $c }}</option>@endforeach</select><div class="invalid-feedback">Choisissez la classe.</div></div>
        <div class="col-12"><label class="form-label" for="d-lien">Votre lien avec l’enfant</label><select id="d-lien" name="lien" class="form-select">@foreach (config('eduplan.liens') as $l)<option @selected(($parent->civilite === 'Mme' && $l === 'Mère') || ($parent->civilite !== 'Mme' && $l === 'Père'))>{{ $l }}</option>@endforeach</select></div>
      </div></div>

    <div class="wizard-panel" data-step="1"><h2 class="h4 mb-1">L’établissement</h2><p class="text-gris mb-4">Où l’enfant est-il scolarisé ?</p>
      <div class="row g-3">
        <div class="col-md-8"><label class="form-label" for="d-etab">Nom de l’établissement</label><input id="d-etab" name="etablissement" class="form-control" list="etabs" required maxlength="150" placeholder="Commencez à taper…" autocomplete="off">
          <datalist id="etabs">@foreach ($etablissements as $e)<option value="{{ $e->nom }}" data-commune="{{ $e->commune }}">{{ $e->statut === 'partenaire' ? 'Partenaire · ' : '' }}{{ $e->commune }}</option>@endforeach</datalist>
          <div class="invalid-feedback">Champ obligatoire.</div><div class="form-text" id="d-etab-info">Les établissements partenaires sont traités plus rapidement.</div></div>
        <div class="col-md-4"><label class="form-label" for="d-ville">Ville</label><input id="d-ville" name="etablissement_commune" class="form-control" required maxlength="60" placeholder="Ouagadougou, Bobo-Dioulasso…" list="communes"><datalist id="communes">@foreach (config('eduplan.communes') as $c)<option value="{{ $c }}">@endforeach</datalist><div class="invalid-feedback">Champ obligatoire.</div></div>
        <div class="col-md-4"><label class="form-label" for="d-annee">Année scolaire</label><select id="d-annee" name="annee_scolaire" class="form-select">@foreach ($annees as $a)<option>{{ $a }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label" for="d-montant">Frais de scolarité</label><div class="input-group"><input id="d-montant" name="frais_scolarite" data-erreur="frais_scolarite_n" class="form-control fw-bold" inputmode="numeric" required placeholder="300 000"><span class="input-group-text">F CFA</span><div class="invalid-feedback">Indiquez le montant.</div></div><div class="form-text">Minimum {{ fcfa(parametre('montant_min', 50000)) }}.</div></div>
        <div class="col-md-4"><label class="form-label" for="d-frais">Frais annexes <span class="text-gris fw-semibold">(facultatif)</span></label><div class="input-group"><input id="d-frais" name="frais_annexes" class="form-control" inputmode="numeric" placeholder="0"><span class="input-group-text">F CFA</span></div><div class="form-text">Inscription, cantine, transport…</div></div>
        <div class="col-12"><label class="form-label" for="d-matricule">Matricule de l’élève <span class="text-gris fw-semibold">(si connu)</span></label><input id="d-matricule" name="matricule" class="form-control" maxlength="40"></div>
      </div></div>

    <div class="wizard-panel" data-step="2"><h2 class="h4 mb-1">Votre plan de paiement</h2><p class="text-gris mb-4">Choisissez le rythme qui convient à votre budget. Aperçu mis à jour en direct.</p>
      <div class="row g-4">
        <div class="col-lg-6">
          <label class="form-label d-flex justify-content-between" for="d-n">Nombre de versements <span id="d-n-val" class="text-vert"></span></label><input id="d-n" name="nb_versements" type="range" class="form-range mb-4" min="{{ parametre('versements_min', 2) }}" max="{{ parametre('versements_max', 10) }}" value="4">
          <label class="form-label">Fréquence</label><div class="d-flex flex-wrap gap-2 mb-4" role="group">
            @foreach (config('eduplan.frequences') as $v => $l)
              <input type="radio" class="btn-check" name="frequence" id="f{{ $v }}" value="{{ $v }}" @checked($v === 1)><label class="btn btn-sm btn-outline-primary" for="f{{ $v }}">{{ $l }}</label>
            @endforeach
          </div>
          <label class="form-label" for="d-debut">Date du premier versement</label><input id="d-debut" name="date_premier_versement" type="date" class="form-control mb-4" required min="{{ today()->toDateString() }}" max="{{ today()->addYear()->subDay()->toDateString() }}"><div class="invalid-feedback mb-3">Date à venir (moins d’un an).</div>
          <label class="form-label" for="d-moyen">Moyen de paiement préféré</label><select id="d-moyen" name="moyen_prefere" class="form-select">@foreach ($moyens as $code => $m)<option value="{{ $code }}">{{ $m['libelle'] }}</option>@endforeach</select>
        </div>
        <div class="col-lg-6"><div class="bg-creme rounded-4 p-4 h-100"><div class="d-flex justify-content-between align-items-center mb-3"><strong class="text-bleu">Aperçu de l’échéancier</strong><span class="pill" id="d-total"></span></div><div id="d-apercu"></div>
          @if (parametre('frais_service_pct', 0) > 0)<p class="small text-gris mb-0 mt-2"><i class="bi bi-info-circle me-1"></i>Inclut {{ parametre('frais_service_pct') }} % de frais de service.</p>@endif</div></div>
      </div></div>

    <div class="wizard-panel" data-step="3"><h2 class="h4 mb-1">Vos justificatifs</h2><p class="text-gris mb-4">Photo ou PDF, 5 Mo maximum par fichier.</p>
      <div class="row g-3">
        @foreach (config('eduplan.documents_demande') as $type => $doc)
          <div class="col-md-6"><label class="zone-depot d-block w-100" data-requis="{{ $doc['requis'] ? 1 : 0 }}"><input type="file" class="d-none" name="documents[{{ $type }}]" accept="image/jpeg,image/png,image/webp,application/pdf" data-erreur="documents.{{ $type }}">
            <i class="bi bi-cloud-arrow-up fs-2 text-bleu d-block mb-1"></i><span class="fw-black text-bleu d-block">{{ $doc['libelle'] }}{{ $doc['requis'] ? ' *' : '' }}</span><span class="small text-gris nom-fichier">Cliquer ou déposer le fichier</span></label></div>
        @endforeach
      </div>
      <p class="small text-gris mt-3 mb-0"><i class="bi bi-lock me-1"></i>Vos documents sont stockés de façon sécurisée et utilisés uniquement pour l’étude de votre dossier.</p></div>

    <div class="wizard-panel" data-step="4"><h2 class="h4 mb-1">Vérifiez et envoyez</h2><p class="text-gris mb-4">Relisez votre demande avant l’envoi.</p>
      <div id="d-recap" class="row g-3 mb-4"></div>
      <div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="d-cert" name="certification" value="1" required><label class="form-check-label" for="d-cert">Je certifie l’exactitude des informations fournies.</label><div class="invalid-feedback">Obligatoire.</div></div>
      <div class="form-check"><input class="form-check-input" type="checkbox" id="d-cgu" name="cgu" value="1" required><label class="form-check-label" for="d-cgu">J’accepte les <a href="{{ route('legal.cgu') }}" target="_blank">conditions générales</a> et la <a href="{{ route('legal.confidentialite') }}" target="_blank">politique de confidentialité</a>.</label><div class="invalid-feedback">Obligatoire.</div></div></div>

    <div class="wizard-panel" data-step="5"><div class="text-center py-4"><svg class="icone-ep mx-auto" viewBox="0 0 64 64" width="96" height="96" aria-hidden="true"><circle cx="32" cy="32" r="22" fill="none" stroke="#0B2E6B" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M22 32 L29 39 L43 25" fill="none" stroke="#4A9E2F" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <h2 class="mb-2">Demande envoyée !</h2><p class="lead mb-1">Référence : <strong class="text-vert" id="d-ref"></strong></p>
      <p class="mb-4">Un accusé de réception vient de vous être envoyé par e-mail et SMS. Délai indicatif de réponse : quelques jours ouvrés.</p>
      <div class="d-flex justify-content-center gap-2 flex-wrap"><a class="btn btn-success" id="d-suivre" href="{{ route('espace.demandes') }}">Suivre ma demande</a><a class="btn btn-outline-primary" href="{{ route('espace.dashboard') }}">Mon espace</a></div></div></div>

    <div class="d-flex justify-content-between mt-4 pt-4 border-top" id="dm-nav">
      <button type="button" class="btn btn-ghost" id="dm-prec" disabled><i class="bi bi-arrow-left me-1"></i>Précédent</button>
      <button type="button" class="btn btn-success" id="dm-suiv">Continuer<i class="bi bi-arrow-right ms-1"></i></button>
    </div>
  </form>
@endif
</div></section>
@endsection

@if ($parent)
@push('scripts')
<script src="{{ asset('assets/js/wizard.js') }}" defer></script>
<script src="{{ asset('assets/js/demande.js') }}?v={{ filemtime(public_path('assets/js/demande.js')) }}" defer></script>
@endpush
@endif
