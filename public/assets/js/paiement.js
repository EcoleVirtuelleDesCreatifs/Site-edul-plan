/* Espace parent : paiement d'une échéance en direct (mobile money) et affichage des reçus. */
document.addEventListener('DOMContentLoaded', () => {
  const mPay = document.getElementById('modal-payer');
  if (!mPay) return;
  const $ = (s) => document.querySelector(s);
  const modalPay = new bootstrap.Modal(mPay), modalRecu = new bootstrap.Modal('#modal-recu');
  const form = $('#pay-etape1');
  const etape = (k) => ['#pay-etape1', '#pay-etape2', '#pay-etape3', '#pay-etape4', '#pay-etape5'].forEach((s, i) => $(s)?.classList.toggle('d-none', i !== k));
  let suivi = null, recuUrl = null, ouvert = false;

  // choix du moyen de paiement
  const choisir = (m) => {
    document.querySelectorAll('#pay-methodes .methode').forEach((x) => x.classList.toggle('active', x === m));
    $('#pay-moyen').value = m.dataset.m; $('#pay-num-zone').classList.toggle('d-none', m.dataset.mobile !== '1');
    // paiement par transfert : numéro marchand à afficher
    if ($('#pay-consigne')) { $('#pay-consigne').classList.toggle('d-none', !m.dataset.numero); $('#pay-numero-marchand').textContent = m.dataset.numero; $('#pay-op').textContent = m.dataset.libelle; }
  };
  choisir(document.querySelector('#pay-methodes .methode.active') || document.querySelector('#pay-methodes .methode'));
  $('#pay-copier')?.addEventListener('click', async () => { try { await navigator.clipboard.writeText($('#pay-numero-marchand').textContent.replace(/\s/g, '')); EP.toast('Numéro copié.', 'info'); } catch (e) { /* presse-papiers indisponible */ } });
  $('#pay-methodes').addEventListener('click', (e) => { const m = e.target.closest('.methode'); if (m) choisir(m); });
  $('#pay-methodes').addEventListener('keydown', (e) => { const m = e.target.closest('.methode'); if (m && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); choisir(m); } });

  // ouverture depuis un bouton « Payer »
  document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-payer]'); if (!b) return;
    const d = JSON.parse(b.dataset.payer);
    $('#pay-echeance').value = d.id; $('#pay-montant').textContent = d.montant; $('#pay-sous').textContent = d.libelle;
    document.querySelectorAll('.pay-montant-txt').forEach((x) => (x.textContent = d.montant)); if ($('#pay-ref')) $('#pay-ref').value = '';
    $('#pay-pin').value = ''; EP.erreurs(form, {}); etape(0); modalPay.show(); setTimeout(() => $('#pay-pin').focus(), 400);
  });
  mPay.addEventListener('shown.bs.modal', () => { ouvert = true; });
  mPay.addEventListener('hidden.bs.modal', () => { ouvert = false; clearTimeout(suivi); if (recuUrl || form.dataset.recharger) location.reload(); });

  const succes = (r) => {
    recuUrl = r.url_recu; $('#pay-recu').textContent = r.recu;
    $('#pay-progress').innerHTML = EP.etapesH(r.total, r.payees, r.payees < r.total) + `<div class="small fw-bold text-gris mt-2">${r.payees}/${r.total} échéances réglées</div>`;
    etape(2); EP.toast('Paiement reçu. Merci !');
  };
  const echec = (msg) => { $('#pay-erreur').textContent = msg || 'L’opérateur a refusé la transaction.'; etape(3); form.dataset.recharger = 1; };

  // suivi de la transaction : le serveur interroge l'opérateur
  const suivre = (url, essais = 0) => {
    suivi = setTimeout(async () => {
      try {
        const r = await EP.requete(url);
        if (r.statut === 'reussi') return succes(r);
        if (r.statut === 'echoue') return echec(r.message);
      } catch (e) { /* réseau instable : on continue */ }
      if (essais > 90) { $('#pay-attente').textContent = 'Toujours en attente de l’opérateur. Vous serez notifié dès la confirmation.'; form.dataset.recharger = 1; return; }
      if (ouvert) suivre(url, essais + 1);
    }, 2000);
  };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if ($('#pay-ref') && $('#pay-ref').value.trim().length < 4) { EP.erreurs(form, { reference_transaction: ['Saisissez la référence de la transaction reçue par SMS.'] }); $('#pay-ref').focus(); return; }
    if (!/^\d{4}$/.test($('#pay-pin').value)) { EP.erreurs(form, { pin: ['Saisissez votre code PIN à 4 chiffres.'] }); $('#pay-pin').focus(); return; }
    EP.occupe($('#pay-go'), true);
    try {
      const r = await EP.requete(form.action, { method: 'POST', body: new FormData(form) });
      if (r.redirection) { location.href = r.redirection; return; } // page de paiement de l'agrégateur
      if (r.statut === 'reussi') return succes(r);
      if (r.statut === 'echoue') return echec(r.message);
      if (r.passerelle === 'transfert') { $('#pay-declare-msg').textContent = r.message; etape(4); form.dataset.recharger = 1; return; }
      if (r.message) $('#pay-attente').textContent = r.message;
      etape(1); suivre(r.url_statut);
    } catch (err) {
      EP.erreurs(form, err.data?.errors);
      EP.toast(EP.echapper(err.data?.message || 'Paiement impossible pour le moment.'), 'danger');
    } finally { EP.occupe($('#pay-go'), false); }
  });
  $('#pay-reessayer').addEventListener('click', () => { $('#pay-pin').value = ''; etape(0); });

  // reçus
  const afficherRecu = async (url) => {
    $('#recu-contenu').innerHTML = '<div class="text-center py-5"><div class="spinner-border text-success"></div></div>';
    $('#recu-pdf').href = url + '/pdf'; modalRecu.show();
    try {
      const r = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
      $('#recu-contenu').innerHTML = await r.text();
    } catch (e) { $('#recu-contenu').innerHTML = '<p class="text-danger">Reçu indisponible.</p>'; }
  };
  $('#pay-voir-recu').addEventListener('click', () => { const u = recuUrl; modalPay.hide(); recuUrl = null; afficherRecu(u); form.dataset.recharger = 1; });
  document.addEventListener('click', (e) => { const a = e.target.closest('[data-recu]'); if (a) { e.preventDefault(); afficherRecu(a.dataset.recu); } });
  document.getElementById('modal-recu').addEventListener('hidden.bs.modal', () => { if (form.dataset.recharger) location.reload(); });
  if (document.body.dataset.ouvrirRecu) afficherRecu(document.body.dataset.ouvrirRecu);
});
