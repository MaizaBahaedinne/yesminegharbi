/* motion.js — apparition des sections, compteurs et effets de souris de la vitrine. */
(() => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;

  /* ─── Apparition au défilement ─────────────── */
  const targets = [
    '.v-head', '.v-split > :not(.v-numbers, .v-demo, .p-facts, .p-checks)', '.p-story > *', '.v-numbers li', '.v-demo > div',
    '.v-training', '.v-card', '.p-resource', '.p-news article', '.v-logos li', '.v-quotes figure', '.p-steps li',
    '.p-offer > *', '.p-reveal > li', '.p-checks li', '.partners-reel-track', '.d-main > *', '.d-extras > div',
  ].join(',');

  const reveal = new IntersectionObserver((entries) => entries.forEach(({ isIntersecting, target }) => {
    if (!isIntersecting) return;
    reveal.unobserve(target);
    target.classList.add('in');
    target.addEventListener('animationend', (event) => {
      if (event.target === target) target.classList.remove('rv', 'in');
    });
  }), { rootMargin: '0px 0px -8% 0px' });

  const ranks = new Map();
  document.querySelectorAll(targets).forEach((element) => {
    // Le haut de page a sa propre entrée ; ce qui est déjà à l'écran ne doit pas clignoter.
    if (element.closest('.v-hero, .p-head, .d-hero') || element.parentElement.closest('.rv')) return;
    if (element.getBoundingClientRect().top < innerHeight) return;
    const rank = ranks.get(element.parentElement) || 0;
    ranks.set(element.parentElement, rank + 1);
    element.style.setProperty('--rv-delay', (rank % 6) * 0.08 + 's');
    element.classList.add('rv');
    reveal.observe(element);
  });

  /* ─── Superposition des sections ───────────── */
  const main = document.getElementById('main');
  const bands = [...main.children].filter((element) => element.matches('.v-hero, .p-head:not(.p-head-over), .v-about, .v-section, .v-newsletter'));
  const pairs = [];
  bands.forEach((band) => {
    const next = band.nextElementSibling;
    // Sans marge haute, la section prolonge la précédente : elles restent d'un seul tenant.
    if (!bands.includes(next) || parseFloat(getComputedStyle(next).paddingTop) < 36) return;
    band.classList.add('is-pinned');
    next.classList.add('is-sheet');
    pairs.push([band, next]);
  });
  if (pairs.length) {
    const nav = document.querySelector('nav.topbar');
    let queued = false;
    const cover = () => {
      queued = false;
      pairs.forEach(([band, next]) => {
        const box = band.getBoundingClientRect();
        const hidden = box.bottom - next.getBoundingClientRect().top;
        const visible = Math.min(box.height, innerHeight - nav.offsetHeight);
        band.style.setProperty('--cover', Math.min(Math.max(hidden / visible, 0), 1).toFixed(3));
      });
    };
    const queue = () => { if (!queued) { queued = true; requestAnimationFrame(cover); } };
    const measure = () => {
      main.style.setProperty('--nav-top', nav.offsetHeight + 'px');
      pairs.forEach(([band]) => band.style.setProperty('--h', band.offsetHeight));
      queue();
    };
    const sizes = new ResizeObserver(measure);
    pairs.forEach(([band]) => sizes.observe(band));
    addEventListener('resize', measure);
    addEventListener('scroll', queue, { passive: true });
    measure();

    // Au clavier ou par un lien d'ancre, une section recouverte doit redevenir visible.
    const uncover = (element) => {
      const band = element?.closest('#main > .is-pinned');
      if (!band || Number(band.style.getPropertyValue('--cover')) < 0.02) return;
      const inside = element.getBoundingClientRect().top - band.getBoundingClientRect().top;
      band.style.position = 'relative';
      const start = band.getBoundingClientRect().top + scrollY;
      band.style.position = '';
      scrollTo({ top: start + Math.max(inside - innerHeight / 2, 0) - nav.offsetHeight, behavior: 'instant' });
    };
    main.addEventListener('focusin', (event) => { if (event.target.matches(':focus-visible')) uncover(event.target); });
    document.addEventListener('click', (event) => {
      const link = event.target.closest('a[href*="#"]');
      if (link && link.pathname === location.pathname && link.hash.length > 1) requestAnimationFrame(() => uncover(document.getElementById(link.hash.slice(1))));
    });
  }

  /* ─── Compteurs : le texte d'origine est toujours rétabli ─── */
  const countUp = (element) => {
    const text = element.textContent;
    const parts = text.match(/^(\D*)(\d[\d\s.,]*\d|\d)(\D*)$/);
    if (!parts || element.children.length) return;
    const grouped = /^\d{1,3}([\s.,]\d{3})+$/.test(parts[2]);
    if (!grouped && /\s/.test(parts[2])) return;
    const separator = (parts[2].match(/[\s.,]/) || [''])[0];
    const decimals = grouped || !separator ? 0 : parts[2].split(separator)[1].length;
    const goal = Number(grouped ? parts[2].replace(/\D/g, '') : parts[2].replace(',', '.'));
    if (!Number.isFinite(goal)) return;
    const start = performance.now();
    const step = (now) => {
      const progress = Math.min(Math.max((now - start) / 1300, 0), 1);
      if (progress === 1) { element.textContent = text; return; }
      const value = (goal * (1 - (1 - progress) ** 3)).toFixed(decimals);
      element.textContent = parts[1] + (grouped ? value.replace(/\B(?=(\d{3})+$)/g, separator) : value.replace('.', separator || '.')) + parts[3];
      requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };
  const counters = new IntersectionObserver((entries) => entries.forEach(({ isIntersecting, target }) => {
    if (!isIntersecting) return;
    counters.unobserve(target);
    countUp(target);
  }), { threshold: 0.6 });
  document.querySelectorAll('.v-numbers strong, .p-facts strong, .p-cv-score strong').forEach((element) => counters.observe(element));

  /* ─── Onglets : le contenu glisse au changement ─── */
  document.querySelectorAll('.v-tab').forEach((tab) => tab.addEventListener('click', () => {
    const panel = document.getElementById(tab.getAttribute('aria-controls'));
    panel.classList.remove('is-switched');
    void panel.offsetWidth;
    panel.classList.add('is-switched');
  }));

  /* ─── La couverture choisie grandit vers la fiche ─── */
  document.addEventListener('click', (event) => {
    const card = event.target.closest('.v-training');
    if (!card) return;
    document.querySelectorAll('.v-training > :first-child').forEach((cover) => { cover.style.viewTransitionName = ''; });
    card.firstElementChild.style.viewTransitionName = 'cover';
  });

  /* ─── Souris (jamais sur écran tactile) ─────── */
  if (!matchMedia('(hover: hover) and (pointer: fine)').matches) return;

  document.querySelectorAll('.btn-primary, .btn-secondary, .nav-cta').forEach((button) => {
    let box;
    const origin = (event) => {
      box = button.getBoundingClientRect();
      button.style.setProperty('--bx', event.clientX - box.left + 'px');
      button.style.setProperty('--by', event.clientY - box.top + 'px');
    };
    button.addEventListener('pointerenter', origin);
    button.addEventListener('pointermove', (event) => {
      const x = (event.clientX - box.left) / box.width - 0.5;
      const y = (event.clientY - box.top) / box.height - 0.5;
      button.style.translate = `${x * 10}px ${y * 8}px`;
    });
    button.addEventListener('pointerleave', (event) => { origin(event); button.style.translate = ''; });
  });

  document.querySelectorAll('.v-hero, .p-head, .d-hero, .v-about').forEach((band) => {
    band.classList.add('has-glow');
    const portrait = band.querySelector('.v-portrait img');
    band.addEventListener('pointermove', (event) => {
      const box = band.getBoundingClientRect();
      const x = event.clientX - box.left;
      const y = event.clientY - box.top;
      band.style.setProperty('--gx', x + 'px');
      band.style.setProperty('--gy', y + 'px');
      band.classList.add('is-lit');
      portrait?.style.setProperty('--px', (0.5 - x / box.width) * 18 + 'px');
      portrait?.style.setProperty('--py', (1 - y / box.height) * 8 + 'px');
    });
    band.addEventListener('pointerleave', () => band.classList.remove('is-lit'));
  });

  const cursor = document.createElement('div');
  cursor.className = 'm-cursor';
  cursor.setAttribute('aria-hidden', 'true');
  cursor.innerHTML = '<i><svg viewBox="0 0 24 14"><path d="M1 7h21M16.500 1.500L22 7l-5.500 5.500"/></svg></i>';
  document.body.append(cursor);

  const cards = '.v-training, .v-card, .p-resource, .p-news a';
  const quiet = 'input, textarea, select, iframe, video, .btn-primary, .btn-secondary, .nav-cta, .p-action, .swal2-container, .modal-overlay';
  let goalX = 0, goalY = 0, x = 0, y = 0, frame = 0;
  const follow = () => {
    x += (goalX - x) * 0.2;
    y += (goalY - y) * 0.2;
    cursor.style.transform = `translate(${x}px, ${y}px)`;
    frame = Math.abs(goalX - x) + Math.abs(goalY - y) > 0.2 ? requestAnimationFrame(follow) : 0;
  };
  document.addEventListener('pointermove', (event) => {
    if (event.pointerType !== 'mouse') return;
    const onCard = Boolean(event.target.closest(cards));
    // Toujours décalé : le pointeur et le texte visé restent lisibles.
    goalX = event.clientX + (onCard ? 34 : 14);
    goalY = event.clientY + (onCard ? 34 : 16);
    if (!cursor.classList.contains('is-on')) { x = goalX; y = goalY; }
    cursor.classList.toggle('is-on', !event.target.closest(quiet));
    cursor.classList.toggle('is-card', onCard);
    if (!frame) frame = requestAnimationFrame(follow);
  }, { passive: true });
  document.documentElement.addEventListener('pointerleave', () => cursor.classList.remove('is-on'));
})();
