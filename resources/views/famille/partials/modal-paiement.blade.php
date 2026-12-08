{{-- Fenêtre de paiement d'une échéance + fenêtre du reçu --}}
<div class="modal fade" id="modal-payer" tabindex="-1" aria-labelledby="pay-titre" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:22px"><div class="modal-body p-4">
  <div class="d-flex justify-content-between align-items-start mb-3"><div><h2 class="h4 mb-0" id="pay-titre">Payer une échéance</h2><div class="small text-gris fw-bold" id="pay-sous"></div></div><button class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button></div>
  <form id="pay-etape1" action="{{ route('espace.paiements.store') }}" novalidate>
    <input type="hidden" name="echeance_id" id="pay-echeance">
    <div class="montant-box mb-4"><span>Montant à payer</span><strong id="pay-montant"></strong></div>
    <label class="form-label">Moyen de paiement</label>
    <div class="row g-2 mb-3" id="pay-methodes">
      @foreach (\App\Http\Controllers\Famille\EspaceController::moyensActifs() as $code => $m)
        <div class="col-6"><div class="methode {{ $loop->first ? 'active' : '' }}" data-m="{{ $code }}" data-mobile="{{ $m['mobile'] ? 1 : 0 }}" tabindex="0" role="button"><span class="logo-pay" style="background:{{ $m['couleur'] }}">{{ $m['abr'] }}</span>{{ $m['libelle'] }}</div></div>
      @endforeach
    </div>
    <input type="hidden" name="moyen" id="pay-moyen" value="{{ array_key_first(\App\Http\Controllers\Famille\EspaceController::moyensActifs()) }}">
    <div class="mb-3" id="pay-num-zone"><label class="form-label" for="pay-num">Numéro à débiter</label><div class="input-group"><span class="input-group-text">+225</span><input id="pay-num" name="telephone" class="form-control" inputmode="tel" value="{{ trim(chunk_split(auth()->user()->telephone ?? '', 2, ' ')) }}"></div></div>
    <div class="mb-4"><label class="form-label" for="pay-pin">Code PIN EDUPLAN</label><input id="pay-pin" name="pin" type="password" maxlength="4" inputmode="numeric" pattern="[0-9]{4}" class="form-control" placeholder="••••" autocomplete="off" required>
      <div class="form-text"><a href="{{ route('espace.profil') }}#securite">PIN oublié ?</a></div></div>
    <button class="btn btn-success w-100 btn-lg" type="submit" id="pay-go">Confirmer le paiement</button>
    <p class="small text-gris text-center mt-2 mb-0"><i class="bi bi-lock me-1"></i>Paiement sécurisé. Vous allez recevoir une demande de validation sur votre téléphone.</p>
  </form>
  <div id="pay-etape2" class="text-center py-4 d-none"><div class="spinner-border text-success mb-3" style="width:3rem;height:3rem" role="status"></div><p class="fw-bold text-bleu mb-1" id="pay-attente">Validez le paiement sur votre téléphone…</p><p class="small text-gris mb-0">Composez le code reçu ou confirmez la notification de votre opérateur. Ne fermez pas cette fenêtre.</p></div>
  <div id="pay-etape3" class="text-center py-3 d-none"><i class="bi bi-check-circle-fill text-vert" style="font-size:4rem"></i><h3 class="h4 mt-2">Paiement réussi</h3><p class="mb-1">Reçu <strong id="pay-recu"></strong> · envoyé par e-mail</p><div id="pay-progress" class="my-3"></div><button class="btn btn-outline-primary me-2" id="pay-voir-recu" type="button">Voir le reçu</button><button class="btn btn-success" data-bs-dismiss="modal" type="button">Terminer</button></div>
  <div id="pay-etape4" class="text-center py-3 d-none"><i class="bi bi-x-circle-fill text-danger" style="font-size:4rem"></i><h3 class="h4 mt-2">Paiement non abouti</h3><p class="mb-3" id="pay-erreur"></p><button class="btn btn-success" type="button" id="pay-reessayer">Réessayer</button></div>
</div></div></div></div>

<div class="modal fade" id="modal-recu" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:22px"><div class="modal-body p-4" id="recu-contenu"><div class="text-center py-5"><div class="spinner-border text-success"></div></div></div>
  <div class="modal-footer border-0 pt-0 no-print"><button class="btn btn-ghost" data-bs-dismiss="modal">Fermer</button><a class="btn btn-outline-primary" id="recu-pdf" href="#" data-sans-transition><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a><button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Imprimer</button></div></div></div></div>
