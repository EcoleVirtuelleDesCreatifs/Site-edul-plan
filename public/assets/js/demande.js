/* Demande de plan de paiement : assistant en 5 étapes, envoi avec les justificatifs. */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-demande');
  if (!form) return;
  const $ = (s) => form.querySelector(s);
  const num = (el) => parseInt((el.value || '').replace(/\D/g, '') || '0', 10);
  const fmt = (el) => el.addEventListener('input', () => { const v = el.value.replace(/\D/g, ''); el.value = v ? EP.fmtN(v) : ''; });
  fmt($('#d-montant')); fmt($('#d-frais'));
  const min = +form.dataset.min || 0, fraisPct = +form.dataset.fraisPct || 0;

  // valeurs venant du simulateur de l'accueil
  const d0 = new Date(); d0.setMonth(d0.getMonth() + 1, 5);
  const iso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
  $('#d-debut').value = form.dataset.debut ? form.dataset.debut + '-05' : iso(d0);
  if (form.dataset.montant) $('#d-montant').value = EP.fmtN(form.dataset.montant);
  if (form.dataset.versements) $('#d-n').value = form.dataset.versements;

  // enfants déjà enregistrés
  form.querySelectorAll('[data-enfant]').forEach((b) => b.addEventListener('click', () => {
    form.querySelectorAll('[data-enfant]').forEach((x) => x.classList.toggle('active', x === b));
    if (b.dataset.enfant === 'nouveau') { $('#d-enfant-id').value = ''; ['#d-prenom', '#d-naiss', '#d-matricule'].forEach((s) => ($(s).value = '')); $('#d-sexe').value = ''; $('#d-classe').value = ''; $('#d-prenom').focus(); return; }
    const e = JSON.parse(b.dataset.enfant);
    $('#d-enfant-id').value = e.id; $('#d-nom').value = e.nom || ''; $('#d-prenom').value = e.prenoms || ''; $('#d-naiss').value = e.naiss || '';
    $('#d-sexe').value = e.sexe || ''; $('#d-matricule').value = e.matricule || '';
    const cl = [...$('#d-classe').options].find((o) => o.value === e.classe || o.value.startsWith(e.classe || '§')); $('#d-classe').value = cl ? cl.value : '';
    if (e.lien) $('#d-lien').value = [...$('#d-lien').options].some((o) => o.value === e.lien) ? e.lien : $('#d-lien').value;
    if (e.etab && e.etab !== '—') { $('#d-etab').value = e.etab; if (e.commune) $('#d-ville').value = e.commune; }
  }));
  form.querySelector('[data-enfant]:not([data-enfant="nouveau"])')?.click();

  // commune proposée automatiquement pour un établissement connu
  $('#d-etab').addEventListener('change', () => {
    const o = [...form.querySelectorAll('#etabs option')].find((x) => x.value === $('#d-etab').value);
    if (o?.dataset.commune && !$('#d-ville').value) $('#d-ville').value = o.dataset.commune;
    $('#d-etab-info').innerHTML = o && o.textContent.startsWith('Partenaire') ? '<i class="bi bi-patch-check-fill text-vert me-1"></i><strong class="text-vert">Établissement partenaire</strong> : traitement prioritaire.' : 'Les établissements partenaires sont traités plus rapidement.';
  });

  function plan() {
    const n = parseInt($('#d-n').value, 10), pas = parseInt(form.querySelector('input[name=frequence]:checked').value, 10);
    const debut = $('#d-debut').value ? new Date($('#d-debut').value + 'T00:00') : d0;
    const montant = num($('#d-montant')) + num($('#d-frais'));
    return EP.echeancier(montant, n, debut, pas, Math.round(montant * fraisPct / 100));
  }
  function apercu() {
    $('#d-n-val').textContent = $('#d-n').value + ' versements';
    const l = plan();
    $('#d-total').textContent = 'Total ' + EP.fcfa(l.reduce((s, x) => s + x.montant, 0));
    $('#d-apercu').innerHTML = EP.etapesHTML(l.map((x, i) => ({ etat: i === 0 ? 'cours' : 'avenir', titre: EP.dateLongue(x.date), droite: EP.fcfa(x.montant) })));
  }
  form.addEventListener('input', (e) => { if (e.target.closest('[data-step="2"]') || ['d-montant', 'd-frais'].includes(e.target.id)) apercu(); });
  form.addEventListener('change', (e) => { if (e.target.name === 'frequence') apercu(); });

  // dépôt de fichiers (cliquer ou glisser-déposer)
  form.querySelectorAll('.zone-depot').forEach((z) => {
    const inp = z.querySelector('input'), nom = z.querySelector('.nom-fichier');
    const set = (file) => {
      if (!file) return;
      if (file.size > 5 * 1024 * 1024) { EP.toast('Fichier trop lourd : 5 Mo maximum.', 'danger'); inp.value = ''; return; }
      z.classList.add('ok'); z.style.borderColor = ''; nom.innerHTML = `<i class="bi bi-check-circle-fill text-vert me-1"></i>${EP.echapper(file.name)}`; z.querySelector('i').className = 'bi bi-file-earmark-check fs-2 text-vert d-block mb-1';
    };
    inp.addEventListener('change', () => set(inp.files[0]));
    ['dragenter', 'dragover'].forEach((ev) => z.addEventListener(ev, (e) => { e.preventDefault(); z.classList.add('drag'); }));
    ['dragleave', 'drop'].forEach((ev) => z.addEventListener(ev, (e) => { e.preventDefault(); z.classList.remove('drag'); }));
    z.addEventListener('drop', (e) => { const f = e.dataTransfer.files[0]; if (!f) return; const dt = new DataTransfer(); dt.items.add(f); inp.files = dt.files; set(f); });
  });

  function recap() {
    const l = plan();
    const opt = (s) => $(s).selectedOptions?.[0]?.textContent || $(s).value;
    const bloc = (t, rows, step) => `<div class="col-md-6"><div class="bg-creme rounded-4 p-3 h-100"><div class="d-flex justify-content-between mb-2"><strong class="text-bleu">${t}</strong><a href="#" class="small fw-bold" data-aller="${step}">Modifier</a></div>${rows.map(([k, v]) => `<div class="d-flex justify-content-between small py-1 border-bottom gap-3"><span class="text-gris">${k}</span><span class="fw-bold text-bleu text-end">${EP.echapper(v) || '—'}</span></div>`).join('')}</div></div>`;
    $('#d-recap').innerHTML =
      bloc('Enfant', [['Nom', `${$('#d-prenom').value} ${$('#d-nom').value.toUpperCase()}`], ['Classe', $('#d-classe').value], ['Lien', $('#d-lien').value]], 0) +
      bloc('Établissement', [['Nom', $('#d-etab').value], ['Commune', $('#d-ville').value], ['Année', $('#d-annee').value], ['Frais', EP.fcfa(num($('#d-montant')) + num($('#d-frais')))]], 1) +
      bloc('Plan', [['Versements', `${l.length} × ~${EP.fcfa(l[0].montant)}`], ['Premier', EP.dateLongue(l[0].date)], ['Dernier', EP.dateLongue(l[l.length - 1].date)], ['Paiement', opt('#d-moyen')]], 2) +
      bloc('Documents', [...form.querySelectorAll('.zone-depot')].map((z) => [z.querySelector('.fw-black').textContent.replace(' *', ''), z.classList.contains('ok') ? '✓ Ajouté' : 'Non fourni']), 3);
    $('#d-recap').querySelectorAll('[data-aller]').forEach((a) => a.addEventListener('click', (e) => { e.preventDefault(); wz.go(+a.dataset.aller); }));
  }

  const wz = Wizard(form, {
    steps: document.getElementById('dm-steps'), prev: document.getElementById('dm-prec'), next: document.getElementById('dm-suiv'),
    finishLabel: 'Envoyer ma demande',
    onEnter: (k) => { if (k === 2) apercu(); if (k === 4) recap(); },
    onValidate: (k) => {
      if (k === 1 && num($('#d-montant')) < min) { EP.toast(`Le montant minimum d’un plan est de ${EP.fcfa(min)}.`, 'danger'); $('#d-montant').focus(); return false; }
      if (k === 3) {
        const manquants = [...form.querySelectorAll('.zone-depot[data-requis="1"]')].filter((z) => !z.classList.contains('ok'));
        manquants.forEach((z) => (z.style.borderColor = '#D93B3B'));
        if (manquants.length) { EP.toast('Ajoutez les documents obligatoires (*).', 'danger'); return false; }
      }
      return true;
    },
    onFinish: async () => {
      try {
        const r = await EP.requete(form.action, { method: 'POST', body: new FormData(form) });
        $('#d-ref').textContent = r.reference; $('#d-suivre').href = r.redirection;
        EP.toast('Demande envoyée.');
        return true;
      } catch (err) {
        const premier = EP.erreurs(form, err.data?.errors);
        EP.toast(EP.echapper(err.data?.message || 'Envoi impossible. Vérifiez votre connexion.'), 'danger');
        if (premier) wz.allerAuChamp(premier);
        return false;
      }
    },
  });
});
