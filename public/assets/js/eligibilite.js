/* Test d'éligibilité (aucune donnée enregistrée). */
document.addEventListener('DOMContentLoaded', () => {
  const f = document.getElementById('test-eligibilite');
  if (!f) return;
  const total = f.querySelectorAll('.q').length;
  const res = document.getElementById('test-resultat');
  const bar = document.getElementById('test-prog'), txt = document.getElementById('test-prog-txt');
  const motifs = ['avoir au moins 18 ans', 'être parent ou tuteur légal', 'avoir une pièce d’identité valide', 'résider au Burkina Faso',
    'avoir un enfant inscrit ou en cours d’inscription', 'disposer de revenus réguliers et d’un numéro mobile money'];
  document.getElementById('test-recommencer')?.addEventListener('click', () => { f.reset(); f.dispatchEvent(new Event('change')); f.querySelector('.q')?.scrollIntoView({ behavior: 'smooth', block: 'center' }); });
  f.addEventListener('change', () => {
    const rep = [...Array(total).keys()].map((i) => f.querySelector(`input[name=q${i}]:checked`)?.value);
    const n = rep.filter((v) => v !== undefined).length;
    bar.style.width = (n / total * 100) + '%'; txt.textContent = `${n} / ${total}`;
    // état de chaque question, indépendamment des autres
    f.querySelectorAll('.q').forEach((q, i) => {
      q.classList.toggle('repondue-oui', rep[i] === '1'); q.classList.toggle('repondue-non', rep[i] === '0');
      const etat = q.querySelector('.etat-reponse');
      if (etat) { etat.className = 'small fw-bold mt-2 etat-reponse ' + (rep[i] === undefined ? 'text-gris' : 'text-vert'); etat.innerHTML = rep[i] === undefined ? 'Choisissez une réponse.' : '<i class="bi bi-check2-circle me-1"></i>Réponse enregistrée : ' + (rep[i] === '1' ? 'Oui' : 'Non') + '. Vous pouvez la modifier.'; }
    });
    document.getElementById('test-recommencer')?.classList.toggle('d-none', n === 0);
    // passe à la question suivante sans réponse
    const suivante = f.querySelectorAll('.q')[rep.findIndex((v) => v === undefined)];
    if (suivante && n < total && window.innerWidth < 992) suivante.scrollIntoView({ behavior: 'smooth', block: 'center' });
    if (n < total) { res.innerHTML = ''; return; }
    const manque = rep.map((v, i) => v === '0' ? motifs[i] : null).filter(Boolean);
    if (!manque.length) {
      res.innerHTML = `<div class="card-ep" style="background:var(--ep-vert-10);border-color:#B9DCAB"><div class="d-flex gap-3"><i class="bi bi-check-circle-fill fs-1 text-vert"></i><div>
        <h3 class="h4 mb-1">Bonne nouvelle, vous semblez éligible !</h3><p class="mb-3">Préparez vos documents puis créez votre compte pour faire votre demande.</p>
        <a class="btn btn-success me-2 mb-2" href="${f.dataset.inscription}">Créer mon compte</a><a class="btn btn-outline-primary mb-2" href="#documents">Voir les documents</a></div></div></div>`;
    } else {
      res.innerHTML = `<div class="card-ep" style="background:#FFF6E5;border-color:#F0D9A8"><div class="d-flex gap-3"><i class="bi bi-info-circle-fill fs-1" style="color:#B7791F"></i><div>
        <h3 class="h4 mb-1">Votre situation demande un échange</h3><p class="mb-2">Pour bénéficier d’un plan, il faut notamment :</p><ul>${manque.map((m) => `<li>${m}</li>`).join('')}</ul>
        <p class="mb-3">Pas d’inquiétude : contactez-nous, nous étudierons votre situation.</p><a class="btn btn-primary" href="${f.dataset.contact}">Parler à un conseiller</a></div></div></div>`;
    }
    res.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  });
});
