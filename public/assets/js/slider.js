/* Slider du héros : défilement automatique, barres de progression, glisser au doigt, clavier, parallaxe. */
document.addEventListener('DOMContentLoaded', () => {
  const hero = document.getElementById('hero');
  if (!hero) return;
  const slides = [...hero.querySelectorAll('.hs-slide')];
  const dots = [...hero.querySelectorAll('.hs-dot')];
  const btnPause = hero.querySelector('[data-pause]');
  const reduit = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const DUREE = 7000;
  hero.style.setProperty('--duree', DUREE + 'ms');
  let i = 0, enPause = reduit, survol = false;

  function aller(k, sens = 1) {
    if (k === i) return;
    const old = slides[i];
    old.classList.add('is-leaving'); old.classList.remove('is-active'); old.setAttribute('aria-hidden', 'true');
    setTimeout(() => old.classList.remove('is-leaving'), 700);
    i = (k + slides.length) % slides.length;
    const s = slides[i];
    s.classList.add('is-active'); s.removeAttribute('aria-hidden');
    hero.dataset.theme = s.dataset.theme;
    dots.forEach((d, j) => {
      d.classList.toggle('is-done', j < i);
      d.classList.remove('is-active');
      void d.offsetWidth; // relance l'animation de la barre
      if (j === i) d.classList.add('is-active');
    });
    compter(s);
  }
  const suivant = () => aller(i + 1);
  const precedent = () => aller(i - 1, -1);

  // la barre de progression pilote l'enchaînement : fin d'animation = diapositive suivante
  dots.forEach((d, j) => {
    d.querySelector('.hs-bar i').addEventListener('animationend', () => { if (j === i && !enPause) suivant(); });
    d.addEventListener('click', () => aller(j));
  });
  hero.querySelector('[data-next]').addEventListener('click', suivant);
  hero.querySelector('[data-prev]').addEventListener('click', precedent);

  function majPause() {
    const p = enPause || survol;
    hero.classList.toggle('en-pause', p);
    btnPause.innerHTML = enPause ? '<i class="bi bi-play-fill"></i>' : '<i class="bi bi-pause-fill"></i>';
    btnPause.setAttribute('aria-label', enPause ? 'Reprendre le défilement' : 'Mettre en pause le défilement');
  }
  btnPause.addEventListener('click', () => { enPause = !enPause; majPause(); });
  const vp = hero.querySelector('.hs-viewport');
  vp.addEventListener('mouseenter', () => { survol = true; majPause(); });
  vp.addEventListener('mouseleave', () => { survol = false; majPause(); });
  hero.addEventListener('focusin', (e) => { if (e.target.matches(':focus-visible')) { survol = true; majPause(); } });
  hero.addEventListener('focusout', () => { survol = false; majPause(); });
  document.addEventListener('visibilitychange', () => { survol = document.hidden; majPause(); });

  // clavier
  hero.addEventListener('keydown', (e) => { if (e.key === 'ArrowRight') suivant(); if (e.key === 'ArrowLeft') precedent(); });

  // glisser (tactile et souris)
  let x0 = null, y0 = null;
  vp.addEventListener('pointerdown', (e) => { x0 = e.clientX; y0 = e.clientY; });
  vp.addEventListener('pointerup', (e) => {
    if (x0 === null) return;
    const dx = e.clientX - x0, dy = e.clientY - y0; x0 = null;
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) (dx < 0 ? suivant : precedent)();
  });

  // parallaxe légère du décor
  if (!reduit && window.matchMedia('(pointer:fine)').matches) {
    const deco = [...hero.querySelectorAll('[data-depth]')];
    let raf;
    hero.addEventListener('mousemove', (e) => {
      cancelAnimationFrame(raf);
      raf = requestAnimationFrame(() => {
        const r = hero.getBoundingClientRect(), nx = (e.clientX - r.left) / r.width - .5, ny = (e.clientY - r.top) / r.height - .5;
        deco.forEach((d) => { const k = +d.dataset.depth; d.style.transform = `translate(${nx * k}px, ${ny * k}px)`; });
        const v = slides[i].querySelector('.hs-visuel');
        if (v) v.style.translate = `${nx * -14}px ${ny * -10}px`;
      });
    });
  }

  // compteurs de la diapositive active
  function compter(s) { s.querySelectorAll('[data-count]').forEach((el) => EP.compter(el, +el.dataset.count, 1100)); }
  compter(slides[0]);
  majPause();
  if (reduit) dots.forEach((d) => d.querySelector('.hs-bar i').style.width = '0');
});
