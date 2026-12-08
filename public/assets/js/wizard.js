/* Assistant multi-étapes : validation Bootstrap par panneau, envoi final asynchrone. */
function Wizard(form, { steps, prev, next, onEnter = () => {}, onValidate = () => true, onFinish = async () => true, finishLabel = 'Envoyer' }) {
  const panels = [...form.querySelectorAll('.wizard-panel')];
  const marks = [...steps.querySelectorAll('.ws')];
  const nbEtapes = marks.length;
  let i = 0;
  const nextLabel = next.innerHTML;

  function show(k) {
    panels.forEach((p, j) => p.classList.toggle('active', j === k));
    marks.forEach((m, j) => { m.classList.toggle('active', j === k); m.classList.toggle('done', j < k); });
    prev.disabled = k === 0;
    next.innerHTML = k === nbEtapes - 1 ? `${finishLabel}<i class="bi bi-send ms-1"></i>` : nextLabel;
    if (k >= nbEtapes) { prev.closest('div').classList.add('d-none'); marks.forEach((m) => m.classList.add('done')); }
    onEnter(k);
    const top = steps.getBoundingClientRect().top + window.scrollY - 110;
    if (window.scrollY > top) window.scrollTo({ top, behavior: 'smooth' });
  }
  function valide(k) {
    const p = panels[k];
    let ok = [...p.querySelectorAll('input,select,textarea')].every((c) => c.checkValidity());
    p.classList.add('was-validated');
    if (ok) ok = onValidate(k) !== false;
    if (!ok) p.querySelector(':invalid')?.focus();
    return ok;
  }
  /** Va à l'étape qui contient le champ donné (erreur renvoyée par le serveur). */
  function allerAuChamp(champ) {
    const k = panels.findIndex((p) => p.contains(champ));
    if (k >= 0) { i = k; show(k); setTimeout(() => champ.focus(), 350); }
  }
  next.addEventListener('click', async () => {
    if (!valide(i)) return;
    if (i === nbEtapes - 1) {
      EP.occupe(next, true); prev.disabled = true;
      let ok = false;
      try { ok = await onFinish(); } finally { EP.occupe(next, false); prev.disabled = false; }
      if (ok) { i = nbEtapes; show(i); }
      return;
    }
    i++; show(i);
  });
  prev.addEventListener('click', () => { if (i > 0) { i--; show(i); } });
  show(0);
  return { go: (k) => { i = k; show(k); }, allerAuChamp, get index() { return i; } };
}
