/* EDUPLAN · fonctions communes (site, espace parent, back-office) */
const EP = (() => {
  const fmtN = (n) => new Intl.NumberFormat('fr-FR').format(Math.round(n)).replace(/\s/g, ' ');
  const fcfa = (n) => fmtN(n) + ' F CFA';
  const dateLongue = (d) => d.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
  const dateCourte = (d) => d.toLocaleDateString('fr-FR');
  const ajouterMois = (d, n) => { const r = new Date(d); const j = r.getDate(); r.setDate(1); r.setMonth(r.getMonth() + n); r.setDate(Math.min(j, new Date(r.getFullYear(), r.getMonth() + 1, 0).getDate())); return r; };

  /** Échéancier : même règle que le serveur (arrondi à 100 F, le dernier versement absorbe l'écart). */
  function echeancier(montant, n, debut, pas = 1, frais = 0) {
    const total = montant + frais, base = Math.floor(total / n / 100) * 100, out = [];
    for (let i = 0; i < n; i++) out.push({ numero: i + 1, date: ajouterMois(debut, i * pas), montant: i === n - 1 ? total - base * (n - 1) : base });
    return out;
  }

  function etapesHTML(lignes) {
    return '<ol class="etapes">' + lignes.map((l) => `<li class="${l.etat}"><span class="pt"></span><span>${l.titre}${l.sous ? `<br><span class="small text-gris fw-semibold">${l.sous}</span>` : ''}</span><small>${l.droite || ''}</small></li>`).join('') + '</ol>';
  }
  function etapesH(n, payees, enCours = true) {
    let h = '<div class="etapes-h" aria-label="' + payees + ' sur ' + n + ' réglées">';
    for (let i = 0; i < n; i++) { const c = i < payees ? 'ok' : (i === payees && enCours ? 'cours' : ''); h += `<span class="p ${c}"></span>`; if (i < n - 1) h += `<span class="l ${i < payees ? 'ok' : ''}"></span>`; }
    return h + '</div>';
  }

  const echapper = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  function toast(message, type = 'success', lien = null) {
    let zone = document.querySelector('.toast-container');
    if (!zone) { zone = document.createElement('div'); zone.className = 'toast-container position-fixed bottom-0 end-0 p-3'; document.body.appendChild(zone); }
    const ico = type === 'success' ? 'bi-check-circle-fill text-vert' : type === 'danger' ? 'bi-x-circle-fill text-danger' : 'bi-info-circle-fill text-bleu';
    const el = document.createElement('div');
    el.className = 'toast align-items-center border-0 shadow'; el.setAttribute('role', 'status');
    const corps = lien ? `<a class="text-bleu text-decoration-none" href="${echapper(lien)}">${message}</a>` : message;
    el.innerHTML = `<div class="d-flex"><div class="toast-body fw-bold text-bleu"><i class="bi ${ico} me-2"></i>${corps}</div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button></div>`;
    zone.appendChild(el);
    const t = new bootstrap.Toast(el, { delay: type === 'danger' ? 6000 : 4000 }); t.show();
    el.addEventListener('hidden.bs.toast', () => el.remove());
  }

  const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content;

  /** Requête JSON (avec jeton CSRF). Rejette avec {status, data} si la réponse n'est pas 2xx. */
  async function requete(url, { method = 'GET', body = null } = {}) {
    const opts = { method, headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf() }, credentials: 'same-origin' };
    if (body instanceof FormData) opts.body = body;
    else if (body) { opts.body = JSON.stringify(body); opts.headers['Content-Type'] = 'application/json'; }
    const r = await fetch(url, opts);
    let data = {}; try { data = await r.json(); } catch (e) { /* réponse vide */ }
    if (r.status === 419) { toast('Votre session a expiré. La page va être rechargée.', 'danger'); setTimeout(() => location.reload(), 1500); }
    if (!r.ok) throw { status: r.status, data };
    return data;
  }

  /** Affiche les erreurs de validation Laravel sous les champs. Renvoie le premier champ en erreur. */
  function erreurs(form, errors = {}) {
    form.querySelectorAll('.is-invalid').forEach((c) => c.classList.remove('is-invalid'));
    form.querySelectorAll('.erreur-serveur').forEach((e) => e.remove());
    let premier = null;
    Object.entries(errors).forEach(([nom, msgs]) => {
      const html = nom.replace(/\.(\w+)/g, '[$1]');
      const champ = form.querySelector(`[name="${html}"]`) || form.querySelector(`[name="${html}[]"]`) || form.querySelector(`[data-erreur="${nom}"]`);
      if (!champ) return;
      champ.classList.add('is-invalid');
      const fb = document.createElement('div'); fb.className = 'invalid-feedback d-block erreur-serveur'; fb.textContent = msgs[0];
      (champ.closest('.input-group') || champ.closest('.zone-depot') || champ).insertAdjacentElement('afterend', fb);
      if (!premier) premier = champ;
    });
    return premier;
  }

  const occupe = (btn, oui) => { if (!btn) return; btn.toggleAttribute('disabled', oui); btn.setAttribute('aria-busy', oui ? 'true' : 'false'); };

  return { fcfa, fmtN, dateLongue, dateCourte, ajouterMois, echeancier, etapesHTML, etapesH, toast, requete, erreurs, occupe, echapper, csrf };
})();

EP.initiales = (n) => n.split(/[\s-]+/).filter(Boolean).slice(0, 2).map((x) => x[0]).join('').toUpperCase();

/* ---------- Mouvement : compteurs ---------- */
EP.compter = function (el, cible, duree = 900) {
  const depart = parseInt((el.textContent || '0').replace(/\D/g, '') || '0', 10);
  const de = el.dataset.depuis !== undefined ? +el.dataset.depuis : (el.closest('.hs-slide') ? 0 : depart);
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { el.textContent = EP.fmtN(cible); return; }
  const t0 = performance.now();
  const pas = (t) => { const p = Math.min(1, (t - t0) / duree), e = 1 - Math.pow(1 - p, 3); el.textContent = EP.fmtN(de + (cible - de) * e); if (p < 1) requestAnimationFrame(pas); };
  requestAnimationFrame(pas);
};

/* ---------- Fenêtre de confirmation (remplace window.confirm) ---------- */
EP.confirmer = function (message, { titre = 'Confirmer', bouton = 'Confirmer', danger = false } = {}) {
  return new Promise((resoudre) => {
    let m = document.getElementById('modal-confirmer');
    if (!m) {
      m = document.createElement('div'); m.className = 'modal fade'; m.id = 'modal-confirmer'; m.tabIndex = -1;
      m.innerHTML = '<div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:22px"><div class="modal-body p-4"><h2 class="h4 mb-2" data-t></h2><p class="mb-4" data-m></p><div class="d-flex justify-content-end gap-2"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Annuler</button><button type="button" class="btn" data-ok></button></div></div></div></div>';
      document.body.appendChild(m);
    }
    m.querySelector('[data-t]').textContent = titre; m.querySelector('[data-m]').textContent = message;
    const ok = m.querySelector('[data-ok]'); ok.textContent = bouton; ok.className = 'btn ' + (danger ? 'btn-danger' : 'btn-success');
    const modal = bootstrap.Modal.getOrCreateInstance(m); let choix = false;
    ok.onclick = () => { choix = true; modal.hide(); };
    m.addEventListener('hidden.bs.modal', () => resoudre(choix), { once: true });
    modal.show();
  });
};

document.addEventListener('DOMContentLoaded', () => {
  const reduit = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.querySelectorAll('[data-annee]').forEach((e) => (e.textContent = new Date().getFullYear()));

  /* messages flash du serveur => toasts */
  try { (JSON.parse(document.body.dataset.flash || '[]')).forEach(([type, msg]) => EP.toast(EP.echapper(msg), type)); } catch (e) { /* rien */ }

  /* ---------- Simulateur de la page d'accueil ---------- */
  const simu = document.getElementById('simulateur');
  if (simu) {
    const m = simu.querySelector('#simu-montant'), n = simu.querySelector('#simu-n'), d = simu.querySelector('#simu-debut');
    const nOut = simu.querySelector('#simu-n-val'), res = simu.querySelector('#simu-resultat'), parV = simu.querySelector('#simu-par'), lien = simu.querySelector('#simu-lien');
    const nx = new Date(); nx.setMonth(nx.getMonth() + 1, 1); d.value = `${nx.getFullYear()}-${String(nx.getMonth() + 1).padStart(2, '0')}`;
    const maj = () => {
      const montant = Math.max(0, parseInt(m.value.replace(/\D/g, '') || '0', 10));
      const nb = parseInt(n.value, 10); nOut.textContent = nb + ' versements';
      const [y, mo] = (d.value || '2026-09').split('-').map(Number);
      const lignes = EP.echeancier(montant, nb, new Date(y, mo - 1, 5));
      EP.compter(parV, lignes[0]?.montant || 0, 500);
      res.innerHTML = '<table class="table table-sm mb-0"><tbody>' + lignes.map((l) => `<tr><td class="fw-bold">${l.numero}</td><td>${EP.dateLongue(l.date)}</td><td class="text-end fw-black">${EP.fcfa(l.montant)}</td></tr>`).join('') + '</tbody></table>';
      if (lien) lien.href = lien.dataset.base + `?montant=${montant}&versements=${nb}&debut=${d.value}`;
    };
    m.addEventListener('input', () => { const v = m.value.replace(/\D/g, ''); m.value = v ? EP.fmtN(v) : ''; maj(); });
    [n, d].forEach((e) => e.addEventListener('input', maj));
    maj();
  }

  /* ---------- Formulaires envoyés sans recharger la page (contact, préférences…) ---------- */
  document.querySelectorAll('form[data-ajax]').forEach((f) => f.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!f.checkValidity()) { f.classList.add('was-validated'); return; }
    const btn = f.querySelector('[type=submit]'); EP.occupe(btn, true);
    try {
      const r = await EP.requete(f.action, { method: 'POST', body: new FormData(f) });
      EP.toast(EP.echapper(r.message || 'Enregistré.'));
      if (f.dataset.ajax !== 'garder') { f.reset(); f.classList.remove('was-validated'); }
      EP.erreurs(f, {});
    } catch (err) {
      const premier = EP.erreurs(f, err.data?.errors); premier?.focus();
      EP.toast(EP.echapper(err.data?.message || 'Une erreur est survenue.'), 'danger');
    } finally { EP.occupe(btn, false); }
  }));

  /* validation Bootstrap côté navigateur pour les formulaires classiques */
  document.querySelectorAll('form.needs-validation').forEach((f) => f.addEventListener('submit', (e) => {
    if (!f.checkValidity()) { e.preventDefault(); e.stopPropagation(); f.classList.add('was-validated'); f.querySelector(':invalid')?.focus(); return; }
    EP.occupe(f.querySelector('[type=submit]'), true);
  }));

  /* confirmation avant action sensible : <form data-confirmer="Message"> */
  document.addEventListener('submit', async (e) => {
    const f = e.target.closest('form[data-confirmer]'); if (!f || f.dataset.confirme) return;
    e.preventDefault();
    if (await EP.confirmer(f.dataset.confirmer, { titre: f.dataset.titre || 'Confirmer', bouton: f.dataset.bouton || 'Confirmer', danger: 'danger' in f.dataset })) { f.dataset.confirme = 1; f.requestSubmit ? f.requestSubmit() : f.submit(); }
  }, true);

  /* filtres qui s'appliquent dès le changement */
  document.querySelectorAll('[data-auto-submit]').forEach((el) => el.addEventListener('change', () => el.form.submit()));
  /* lignes de tableau cliquables */
  document.addEventListener('click', (e) => { const tr = e.target.closest('tr[data-href]'); if (tr && !e.target.closest('a,button,form,input,select')) location.href = tr.dataset.href; });

  /* menu latéral mobile */
  const side = document.getElementById('sidebar');
  document.getElementById('ouvrir-menu')?.addEventListener('click', () => side.classList.add('ouverte'));
  document.getElementById('fermer-menu')?.addEventListener('click', () => side.classList.remove('ouverte'));

  /* afficher / masquer un mot de passe */
  document.querySelectorAll('.voir').forEach((b) => b.addEventListener('click', () => { const i = b.previousElementSibling; i.type = i.type === 'password' ? 'text' : 'password'; b.firstElementChild.className = i.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash'; }));

  /* ---------- Alertes en direct : la cloche interroge le serveur ---------- */
  const flux = document.body.dataset.notifs;
  if (flux) {
    let depuis = Math.floor(Date.now() / 1000);
    const badge = document.getElementById('notif-badge');
    const verifier = async () => {
      if (document.hidden) return;
      try {
        const r = await EP.requete(flux + '?depuis=' + depuis);
        depuis = r.maintenant;
        if (badge) { badge.textContent = r.non_lues; badge.classList.toggle('d-none', !r.non_lues); }
        r.nouvelles.forEach((n) => EP.toast(`<i class="bi ${EP.echapper(n.icone)} me-1"></i>${EP.echapper(n.titre)} · <span class="fw-semibold">${EP.echapper(n.texte)}</span>`, 'info', n.lien));
      } catch (e) { /* hors ligne : on réessaiera */ }
    };
    setInterval(verifier, 45000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) verifier(); });
    document.getElementById('notif-tout-lire')?.addEventListener('click', async (e) => {
      e.preventDefault(); await EP.requete(e.currentTarget.dataset.url, { method: 'POST' });
      badge?.classList.add('d-none'); document.querySelectorAll('.notif-item.non-lue').forEach((x) => x.classList.remove('non-lue'));
    });
  }

  /* ---------- Apparitions au défilement (site public) ---------- */
  if (!document.querySelector('.app')) {
    const cibles = document.querySelectorAll('main .section h2, main .section .eyebrow, main .section .lead, main .section p.mb-4, .card-ep, .timeline > li, .cta-band, .simu, .accordion-item, .list-group-item, footer.pied .row > *');
    const io = new IntersectionObserver((entrees) => entrees.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('vu'); io.unobserve(en.target); } }), { threshold: .12, rootMargin: '0px 0px -40px 0px' });
    cibles.forEach((el) => {
      if (el.closest('.hero-slider, .hero-page, .wizard-panel, .modal, form#form-demande, .auth')) return;
      el.classList.add('reveal');
      const gp = el.parentElement?.parentElement; const freres = gp ? [...gp.children] : [];
      const rang = Math.max(0, freres.indexOf(el.parentElement));
      if (el.classList.contains('card-ep') || el.matches('.timeline > li, .accordion-item, .list-group-item, footer.pied .row > *')) el.style.setProperty('--rd', (Math.min(rang, 5) * 0.09) + 's');
      io.observe(el);
    });
  }

  /* barre de navigation qui se resserre + barre de lecture + retour en haut */
  const nav = document.querySelector('.navbar-ep');
  const barre = document.createElement('div'); barre.className = 'progression-lecture'; document.body.appendChild(barre);
  let haut = null;
  if (!document.querySelector('.app, .auth')) {
    haut = document.createElement('button'); haut.className = 'haut'; haut.type = 'button'; haut.setAttribute('aria-label', 'Revenir en haut'); haut.innerHTML = '<i class="bi bi-arrow-up"></i>';
    haut.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' })); document.body.appendChild(haut);
  }
  let tic = false;
  const surDefilement = () => {
    const y = window.scrollY, h = document.documentElement.scrollHeight - window.innerHeight;
    nav?.classList.toggle('reduite', y > 30); barre.style.transform = `scaleX(${h > 0 ? y / h : 0})`; haut?.classList.toggle('visible', y > 700); tic = false;
  };
  window.addEventListener('scroll', () => { if (!tic) { tic = true; requestAnimationFrame(surDefilement); } }, { passive: true });
  surDefilement();

  /* onde au clic sur les boutons */
  document.addEventListener('pointerdown', (e) => {
    const b = e.target.closest('.btn'); if (!b || reduit) return;
    const r = b.getBoundingClientRect(), s = Math.max(r.width, r.height), o = document.createElement('span');
    o.className = 'onde'; o.style.cssText = `width:${s}px;height:${s}px;left:${e.clientX - r.left - s / 2}px;top:${e.clientY - r.top - s / 2}px`;
    b.appendChild(o); setTimeout(() => o.remove(), 650);
  });

  /* transition douce entre les pages du site */
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href]');
    if (!a || reduit || e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || a.target === '_blank' || a.hasAttribute('download') || a.hasAttribute('data-bs-toggle') || a.hasAttribute('data-sans-transition')) return;
    const cible = new URL(a.href, location.href);
    if (cible.origin !== location.origin || /\/(pdf|recu|documents)\b|export=|\.(pdf|csv|xml)$/.test(cible.pathname + cible.search)) return;
    if (cible.pathname === location.pathname && cible.search === location.search) return;
    e.preventDefault(); document.body.classList.add('quitte'); setTimeout(() => { location.href = a.href; }, 200);
  });
  window.addEventListener('pageshow', (e) => { if (e.persisted) document.body.classList.remove('quitte'); });

  /* compteurs */
  const ioC = new IntersectionObserver((en) => en.forEach((x) => { if (x.isIntersecting) { EP.compter(x.target, +x.target.dataset.count); ioC.unobserve(x.target); } }));
  document.querySelectorAll('[data-count]:not(.hs-slide [data-count])').forEach((el) => ioC.observe(el));
});
