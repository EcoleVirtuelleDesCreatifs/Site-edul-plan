/* Création de compte parent : vérification du numéro par SMS, enfants, sécurité, envoi. */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-inscription');
  if (!form) return;
  const $ = (s) => form.querySelector(s);

  /* ---- Téléphone + code SMS ---- */
  const tel = $('#i-tel'), telOk = $('#tel-ok'), statut = $('#tel-statut'), btnOtp = $('#btn-otp');
  const modal = new bootstrap.Modal(document.getElementById('modal-otp'));
  const cases = [...document.querySelectorAll('#modal-otp .otp input')];
  const err = document.getElementById('otp-err'), demo = document.getElementById('otp-demo');
  let minuterie;
  tel.addEventListener('input', () => {
    telOk.checked = false; btnOtp.disabled = false; btnOtp.textContent = 'Vérifier';
    statut.innerHTML = '<i class="bi bi-shield-lock me-1"></i>Un code vous sera envoyé par SMS.';
  });
  const chrono = () => {
    let s = 30; const t = document.getElementById('otp-timer'), r = document.getElementById('otp-renvoyer'); clearInterval(minuterie); r.disabled = true;
    minuterie = setInterval(() => { t.textContent = s > 0 ? `(${s--} s)` : ''; if (s < 0) { clearInterval(minuterie); r.disabled = false; } }, 1000);
  };
  async function envoyerCode() {
    const r = await EP.requete(form.dataset.otp, { method: 'POST', body: { telephone: tel.value } });
    document.getElementById('otp-num').textContent = '+226 ' + tel.value;
    demo.classList.toggle('d-none', !r.code_demo); if (r.code_demo) demo.innerHTML = `<i class="bi bi-cone-striped me-1"></i>Mode test : votre code est <strong>${r.code_demo}</strong>`;
    chrono(); return r;
  }
  btnOtp.addEventListener('click', async () => {
    if (!tel.checkValidity()) { tel.closest('.wizard-panel').classList.add('was-validated'); tel.focus(); return; }
    EP.occupe(btnOtp, true);
    try {
      await envoyerCode();
      cases.forEach((c) => (c.value = '')); err.classList.add('d-none');
      modal.show(); setTimeout(() => cases[0].focus(), 400);
    } catch (e) {
      EP.toast(EP.echapper(e.data?.errors?.telephone?.[0] || e.data?.message || 'Envoi du SMS impossible.'), 'danger');
    } finally { EP.occupe(btnOtp, false); }
  });
  cases.forEach((c, i) => {
    c.addEventListener('input', () => { c.value = c.value.replace(/\D/g, '').slice(0, 1); if (c.value && cases[i + 1]) cases[i + 1].focus(); if (cases.every((x) => x.value)) document.getElementById('otp-valider').click(); });
    c.addEventListener('keydown', (e) => { if (e.key === 'Backspace' && !c.value && cases[i - 1]) cases[i - 1].focus(); });
    c.addEventListener('paste', (e) => { const v = (e.clipboardData.getData('text') || '').replace(/\D/g, ''); if (v.length === 6) { e.preventDefault(); cases.forEach((x, j) => (x.value = v[j])); document.getElementById('otp-valider').click(); } });
  });
  document.getElementById('otp-renvoyer').addEventListener('click', async () => {
    try { await envoyerCode(); EP.toast('Nouveau code envoyé.', 'info'); } catch (e) { EP.toast(EP.echapper(e.data?.message || 'Patientez avant de redemander un code.'), 'danger'); }
  });
  document.getElementById('otp-valider').addEventListener('click', async (ev) => {
    const b = ev.currentTarget; EP.occupe(b, true);
    try {
      await EP.requete(form.dataset.otpVerifier, { method: 'POST', body: { telephone: tel.value, code: cases.map((c) => c.value).join('') } });
      telOk.checked = true; modal.hide();
      statut.innerHTML = '<i class="bi bi-patch-check-fill text-vert me-1"></i><strong class="text-vert">Numéro vérifié</strong>';
      btnOtp.innerHTML = '<i class="bi bi-check-lg"></i>'; btnOtp.disabled = true;
      EP.toast('Numéro vérifié.');
    } catch (e) {
      err.textContent = e.data?.message || 'Code incorrect.'; err.classList.remove('d-none');
      cases.forEach((c) => (c.value = '')); cases[0].focus();
    } finally { EP.occupe(b, false); }
  });

  /* ---- Enfants ---- */
  const zone = document.getElementById('enfants'), tpl = document.getElementById('tpl-enfant');
  const renum = () => zone.querySelectorAll('.enfant').forEach((e, i) => {
    e.querySelector('.num').textContent = i + 1; e.querySelector('.suppr').classList.toggle('invisible', zone.children.length === 1);
    e.querySelectorAll('[data-champ]').forEach((c) => (c.name = `enfants[${i}][${c.dataset.champ}]`));
  });
  const ajouter = () => {
    const c = tpl.content.firstElementChild.cloneNode(true);
    c.querySelector('.suppr').addEventListener('click', () => { c.remove(); renum(); });
    if ($('#i-nom').value) c.querySelector('.e-nom').value = $('#i-nom').value;
    const civ = form.querySelector('input[name=civilite]:checked')?.value; c.querySelector('.e-lien').value = civ === 'Mme' ? 'Mère' : 'Père';
    zone.appendChild(c); renum();
    if (zone.children.length > 1) c.querySelector('.e-prenom').focus();
  };
  document.getElementById('btn-enfant').addEventListener('click', ajouter);

  /* ---- Mot de passe ---- */
  const mdp = $('#i-mdp'), mdp2 = $('#i-mdp2'), bar = document.getElementById('force-bar'), ftxt = document.getElementById('force-txt');
  const verifier = () => {
    const v = mdp.value; let s = 0;
    if (v.length >= 8) s++; if (/[A-Z]/.test(v)) s++; if (/[0-9]/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++; if (v.length >= 12) s++;
    const niv = [['#D93B3B', 'Trop faible'], ['#D93B3B', 'Faible'], ['#E39B26', 'Moyen'], ['#4A9E2F', 'Bon'], ['#4A9E2F', 'Excellent'], ['#2F7A1B', 'Excellent']][s];
    bar.style.width = (s / 5 * 100) + '%'; bar.style.background = niv[0]; ftxt.innerHTML = v ? `Sécurité : <strong style="color:${niv[0]}">${niv[1]}</strong>` : 'Utilisez au moins 8 caractères, une majuscule et un chiffre.';
    mdp.setCustomValidity(v.length >= 8 && /[A-Z]/.test(v) && /[a-z]/.test(v) && /[0-9]/.test(v) ? '' : 'faible');
    mdp2.setCustomValidity(mdp2.value && mdp2.value === v ? '' : 'diff');
  };
  mdp.addEventListener('input', verifier); mdp2.addEventListener('input', verifier);

  /* ---- Récapitulatif ---- */
  const val = (s) => $(s).value;
  function recap() {
    const e = EP.echapper;
    const bloc = (t, rows, k) => `<div class="col-md-6"><div class="bg-creme rounded-4 p-3 h-100"><div class="d-flex justify-content-between mb-2"><strong class="text-bleu">${t}</strong><a href="#" class="small fw-bold" data-aller="${k}">Modifier</a></div>${rows.map(([a, b]) => `<div class="d-flex justify-content-between small py-1 border-bottom gap-3"><span class="text-gris">${a}</span><span class="fw-bold text-bleu text-end">${e(b) || '—'}</span></div>`).join('')}</div></div>`;
    const enfants = [...zone.querySelectorAll('.enfant')].map((x) => [`${x.querySelector('.e-prenom').value} ${x.querySelector('.e-nom').value.toUpperCase()}`, `${x.querySelector('.e-classe').value} · ${x.querySelector('.e-etab').value}`]);
    const r = document.getElementById('ins-recap');
    r.innerHTML = bloc('Identité', [['Nom', `${form.querySelector('input[name=civilite]:checked')?.value || ''} ${val('#i-prenom')} ${val('#i-nom').toUpperCase()}`], ['Né(e) le', val('#i-naiss') && EP.dateCourte(new Date(val('#i-naiss')))], ['Pièce', `${val('#i-piece')} n° ${val('#i-num').toUpperCase()}`], ['Profession', val('#i-prof')]], 0)
      + bloc('Coordonnées', [['Téléphone', `+226 ${val('#i-tel')} ✓`], ['E-mail', val('#i-mail')], ['Adresse', `${val('#i-adr')}, ${val('#i-commune')}`]], 1)
      + `<div class="col-12"><div class="bg-creme rounded-4 p-3"><div class="d-flex justify-content-between mb-2"><strong class="text-bleu">Enfants (${enfants.length})</strong><a href="#" class="small fw-bold" data-aller="2">Modifier</a></div>${enfants.map(([a, b]) => `<div class="d-flex justify-content-between small py-1 border-bottom gap-3"><span class="fw-bold text-bleu">${e(a)}</span><span class="text-gris text-end">${e(b)}</span></div>`).join('')}</div></div>`;
    r.querySelectorAll('[data-aller]').forEach((a) => a.addEventListener('click', (ev) => { ev.preventDefault(); wz.go(+a.dataset.aller); }));
  }

  const wz = Wizard(form, {
    steps: document.getElementById('ins-steps'), prev: document.getElementById('ins-prec'), next: document.getElementById('ins-suiv'),
    finishLabel: 'Créer mon compte',
    onEnter: (k) => { if (k === 2 && !zone.children.length) ajouter(); if (k === 4) recap(); },
    onValidate: (k) => {
      if (k === 1 && !telOk.checked) { EP.toast('Vérifiez d’abord votre numéro de téléphone (bouton « Vérifier »).', 'danger'); btnOtp.focus(); return false; }
      if (k === 2 && !zone.children.length) { EP.toast('Ajoutez au moins un enfant.', 'danger'); return false; }
      return true;
    },
    onFinish: async () => {
      try {
        const r = await EP.requete(form.action, { method: 'POST', body: new FormData(form) });
        document.getElementById('ins-prenom').textContent = r.prenom;
        document.getElementById('ins-suite').href = r.redirection;
        return true;
      } catch (e) {
        const premier = EP.erreurs(form, e.data?.errors);
        EP.toast(EP.echapper(e.data?.message || 'Création du compte impossible.'), 'danger');
        if (premier) wz.allerAuChamp(premier);
        return false;
      }
    },
  });
});
