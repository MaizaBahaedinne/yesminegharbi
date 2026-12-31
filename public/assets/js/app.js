/* =============================================
   yesminegharbi.com — app.js
   ============================================= */

document.addEventListener('DOMContentLoaded', () => {

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  /* ─── Tabs (home profiles, login / sign-up) ───────────────────── */
  const profileTabs = Array.from(document.querySelectorAll('.v-tab'));
  if (profileTabs.length) {
    const selectTab = (tab, focus) => {
      profileTabs.forEach((item) => {
        const active = item === tab;
        item.setAttribute('aria-selected', String(active));
        item.tabIndex = active ? 0 : -1;
        document.getElementById(item.getAttribute('aria-controls')).hidden = !active;
      });
      if (focus) tab.focus();
    };
    profileTabs.forEach((tab, index) => {
      tab.addEventListener('click', () => selectTab(tab, false));
      tab.addEventListener('keydown', (event) => {
        const rtl = document.documentElement.dir === 'rtl' ? -1 : 1;
        const step = { ArrowRight: rtl, ArrowLeft: -rtl }[event.key];
        if (!step) return;
        event.preventDefault();
        selectTab(profileTabs[(index + step + profileTabs.length) % profileTabs.length], true);
      });
    });
    selectTab(profileTabs.find((tab) => tab.getAttribute('aria-selected') === 'true') || profileTabs[0], false);
  }

  // Une seule vidéo à la fois. Instagram ne permet pas de mettre en pause depuis notre page :
  // on repère le lecteur touché (il prend le focus) et on recharge le précédent, ce qui l'arrête.
  const reelTrack = document.querySelector('.partners-reel-track');
  if (reelTrack) {
    let playing = null;
    setInterval(() => {
      const active = document.activeElement;
      if (active === playing || active?.tagName !== 'IFRAME' || !reelTrack.contains(active)) return;
      // Un nouvel élément plutôt qu'un changement de src : le bouton Retour du navigateur reste intact.
      if (playing) playing.replaceWith(playing.cloneNode());
      playing = active;
    }, 200);
  }

  document.querySelectorAll('[data-carousel]').forEach((track) => {
    const section = track.closest('.partners-section');
    if (!section) return;

    // Avance d'un nombre entier de cartes, mesuré sur la page (largeur + espace). En arabe, la suite est à gauche.
    const rtl = getComputedStyle(track).direction === 'rtl';
    const scrollCards = (direction) => {
      const [first, second] = track.children;
      const step = second ? Math.abs(second.offsetLeft - first.offsetLeft) : track.clientWidth;
      const count = Math.max(1, Math.floor(track.clientWidth / step));
      track.scrollBy({ left: direction * step * count, behavior: reduceMotion ? 'auto' : 'smooth' });
    };

    section.querySelectorAll('.partner-scroll').forEach((button) => {
      button.addEventListener('click', () => scrollCards((button.dataset.scroll === 'next') === rtl ? -1 : 1));
    });

    track.addEventListener('keydown', (event) => {
      if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
      event.preventDefault();
      scrollCards(event.key === 'ArrowRight' ? 1 : -1);
    });

    if (track.dataset.autoplay !== 'true' || reduceMotion || !('IntersectionObserver' in window)) return;
    const originalItems = Array.from(track.children);
    if (originalItems.length < 2) return;

    const appendLoop = () => originalItems.forEach((item) => {
      const clone = item.cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      clone.inert = true;
      track.appendChild(clone);
    });
    appendLoop();
    const loopPoint = track.children[originalItems.length].getBoundingClientRect().left - track.getBoundingClientRect().left + track.scrollLeft;
    while (track.scrollWidth < loopPoint + track.clientWidth) appendLoop();

    let paused = false;
    let isVisible = false;
    let lastFrame = 0;
    const speed = 28;
    track.addEventListener('mouseenter', () => { paused = true; });
    track.addEventListener('mouseleave', () => { paused = false; });
    track.addEventListener('focusin', () => { paused = true; });
    track.addEventListener('focusout', (event) => {
      if (!track.contains(event.relatedTarget)) paused = false;
    });

    const visibilityObserver = new IntersectionObserver(([entry]) => {
      isVisible = entry.isIntersecting;
    });
    visibilityObserver.observe(track);

    const animate = (timestamp) => {
      if (lastFrame && !paused && isVisible && !document.hidden) {
        track.scrollLeft += speed * Math.min((timestamp - lastFrame) / 1000, 0.05);
        while (track.scrollLeft >= loopPoint) track.scrollLeft -= loopPoint;
        while (track.scrollLeft < 0) track.scrollLeft += loopPoint;
      }
      lastFrame = timestamp;
      window.requestAnimationFrame(animate);
    };
    window.requestAnimationFrame(animate);
  });

  /* ─── Burger menu ──────────────────────────── */
  const burger    = document.getElementById('navBurger');
  const mobileNav = document.getElementById('navMobile');
  const mobilePanel = mobileNav?.querySelector('.nav-mobile-panel');
  const userMenuBtn = document.getElementById('userMenuBtn');
  const userMenuPanel = document.getElementById('userMenuPanel');

  document.querySelectorAll('[data-dropdown]').forEach((details) => {
    const summary = details.querySelector('summary');
    document.addEventListener('click', (event) => {
      if (details.open && !details.contains(event.target)) details.open = false;
    });
    details.addEventListener('toggle', () => {
      if (details.open) details.querySelector('input')?.focus();
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && details.open) {
        details.open = false;
        summary?.focus();
      }
    });
  });

  if (burger && mobileNav) {
    function setMobileMenu(open) {
      mobileNav.classList.toggle('open', open);
      burger.setAttribute('aria-expanded', String(open));
      burger.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
      mobileNav.setAttribute('aria-hidden', String(!open));
      mobileNav.inert = !open;
      document.body.classList.toggle('nav-drawer-open', open);
      if (open) {
        mobileNav.querySelector('.nav-mobile-close')?.focus();
      } else {
        burger.focus();
      }
    }

    burger.addEventListener('click', () => {
      setMobileMenu(!mobileNav.classList.contains('open'));
    });

    mobileNav.querySelectorAll('[data-close-mobile]').forEach((button) => {
      button.addEventListener('click', () => setMobileMenu(false));
    });
    mobilePanel?.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => setMobileMenu(false));
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && mobileNav.classList.contains('open')) {
        setMobileMenu(false);
      }
    });
  }

  if (userMenuBtn && userMenuPanel) {
    userMenuBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = userMenuBtn.getAttribute('aria-expanded') === 'true';
      userMenuPanel.hidden = isOpen;
      userMenuBtn.setAttribute('aria-expanded', String(!isOpen));
    });

    document.addEventListener('click', (e) => {
      if (!userMenuBtn.contains(e.target) && !userMenuPanel.contains(e.target)) {
        userMenuPanel.hidden = true;
        userMenuBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* ─── Download modal (ressources gratuites) ── */
  const modal        = document.getElementById('downloadModal');
  const closeModal   = document.getElementById('closeDownloadModal');
  const resourceIdIn = document.getElementById('downloadResourceId');
  const modalDesc    = document.getElementById('downloadModalDesc');
  const choiceStep   = document.getElementById('downloadChoiceStep');
  const registerForm = document.getElementById('downloadForm');
  const loginForm    = document.getElementById('downloadLoginForm');
  const showLoginBtn = document.getElementById('showLoginStep');
  const showRegBtn   = document.getElementById('showRegisterStep');
  const backFromLoginBtn = document.getElementById('backToChoiceFromLogin');
  const backFromRegBtn   = document.getElementById('backToChoiceFromRegister');

  function setDownloadStep(step, title) {
    const resourceTitle = title || '';

    if (step === 'choice') {
      if (modalDesc) {
        modalDesc.textContent = resourceTitle
          ? ('Avez-vous déjà un compte pour recevoir « ' + resourceTitle + ' » ?')
          : 'Avez-vous déjà un compte ?';
      }
      if (choiceStep) choiceStep.style.display = 'block';
      if (loginForm) loginForm.style.display = 'none';
      if (registerForm) registerForm.style.display = 'none';
      return;
    }

    if (step === 'login') {
      if (modalDesc) {
        modalDesc.textContent = resourceTitle
          ? ('Connectez-vous pour continuer et recevoir « ' + resourceTitle + ' ».')
          : 'Connectez-vous pour continuer.';
      }
      if (choiceStep) choiceStep.style.display = 'none';
      if (loginForm) loginForm.style.display = 'block';
      if (registerForm) registerForm.style.display = 'none';
      return;
    }

    if (modalDesc) {
      modalDesc.textContent = resourceTitle
        ? ('Créez votre compte pour recevoir « ' + resourceTitle + ' ».')
        : 'Créez votre compte pour recevoir la ressource.';
    }
    if (choiceStep) choiceStep.style.display = 'none';
    if (loginForm) loginForm.style.display = 'none';
    if (registerForm) registerForm.style.display = 'block';
  }

  document.querySelectorAll('.open-download').forEach(btn => {
    btn.addEventListener('click', () => {
      const resourceTitle = btn.dataset.titre || '';
      if (resourceIdIn) resourceIdIn.value = btn.dataset.id;
      if (modal) modal.dataset.resourceTitle = resourceTitle;
      setDownloadStep('choice', resourceTitle);
      if (modal) {
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
      }
    });
  });

  if (showLoginBtn) {
    showLoginBtn.addEventListener('click', () => {
      const title = modal ? (modal.dataset.resourceTitle || '') : '';
      setDownloadStep('login', title);
    });
  }

  if (showRegBtn) {
    showRegBtn.addEventListener('click', () => {
      const title = modal ? (modal.dataset.resourceTitle || '') : '';
      setDownloadStep('register', title);
    });
  }

  if (backFromLoginBtn) {
    backFromLoginBtn.addEventListener('click', () => {
      const title = modal ? (modal.dataset.resourceTitle || '') : '';
      setDownloadStep('choice', title);
    });
  }

  if (backFromRegBtn) {
    backFromRegBtn.addEventListener('click', () => {
      const title = modal ? (modal.dataset.resourceTitle || '') : '';
      setDownloadStep('choice', title);
    });
  }

  if (closeModal) {
    closeModal.addEventListener('click', closeDownloadModal);
  }
  if (modal) {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeDownloadModal();
    });
  }

  function closeDownloadModal() {
    if (modal) {
      modal.classList.remove('open');
      modal.setAttribute('aria-hidden', 'true');
      setDownloadStep('choice', '');
      delete modal.dataset.resourceTitle;
    }
  }

  /* CSRF header for requests that do not send a full form */
  function csrfHeaders() {
    const meta = document.getElementById('csrfMeta');
    return meta ? { [meta.name]: meta.content } : {};
  }

  document.querySelectorAll('.resource-claim-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
      const originalText = btn.textContent;
      btn.disabled = true;
      btn.textContent = 'Vérification…';

      try {
        const fd = new FormData();
        fd.append('resource_id', btn.dataset.id);
        fd.append('slug', btn.dataset.slug || '');

        const res = await fetch(BASE_URL + 'api/ressource-access', { method: 'POST', body: fd, headers: csrfHeaders() });
        const json = await res.json();

        if (json.success && json.downloadUrl) {
          window.location.href = json.downloadUrl;
        } else if (json.message && json.message.toLowerCase().includes('activer')) {
          const result = await Swal.fire({
            title: 'Compte non activé',
            text: 'Il faut activer votre compte avant de poursuivre. Vérifiez votre email et vous pouvez demander un nouveau code de vérification.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Renvoyer le code',
            cancelButtonText: 'Fermer'
          });

          if (result.isConfirmed) {
            const resendRes = await fetch(BASE_URL + 'api/account/resend-activation', { method: 'POST', headers: csrfHeaders() });
            const resendJson = await resendRes.json();
            Swal.fire({
              title: resendJson.success ? 'Code envoyé' : 'Erreur',
              text: resendJson.message || 'Impossible d’envoyer le code.',
              icon: resendJson.success ? 'success' : 'error'
            });
          }
        } else {
          Swal.fire({ title: 'Impossible', text: json.message || 'Impossible de continuer.', icon: 'error' });
        }
      } catch {
        Swal.fire({ title: 'Erreur', text: 'Une erreur est survenue.', icon: 'error' });
      } finally {
        btn.disabled = false;
        btn.textContent = originalText;
      }
    });
  });

  /* ─── Download form submit ─────────────────── */
  if (registerForm) {
    registerForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const msgEl  = document.getElementById('downloadMsg');
      const btn    = registerForm.querySelector('button[type="submit"]');
      const data   = new FormData(registerForm);

      btn.disabled = true;
      btn.textContent = 'Envoi en cours…';

      try {
        const res  = await fetch(BASE_URL + 'api/ressource-download', { method: 'POST', body: data });
        const json = await res.json();

        if (json.success) {
          msgEl.className = 'alert alert-success';
          msgEl.textContent = json.debug_code
            ? (json.message + ' Code: ' + json.debug_code)
            : json.message;
          registerForm.reset();
          if (json.verifyUrl) {
            setTimeout(() => { window.location.href = json.verifyUrl; }, 800);
          } else if (json.activationUrl) {
            setTimeout(() => { window.location.href = json.activationUrl; }, 800);
          } else if (json.downloadUrl) {
            setTimeout(() => { window.location.href = json.downloadUrl; }, 1000);
          }
        } else {
          msgEl.className = 'alert alert-error';
          msgEl.textContent = Object.values(json.errors || {}).join(' ') || json.message;
          if (json.redirectUrl) {
            setTimeout(() => { window.location.href = json.redirectUrl; }, 1200);
          }
        }
      } catch {
        msgEl.className = 'alert alert-error';
        msgEl.textContent = 'Une erreur est survenue. Réessayez.';
      } finally {
        btn.disabled = false;
        btn.textContent = 'Créer mon accès';
      }
    });
  }

  /* ─── Newsletter form(s) ───────────────────── */
  document.querySelectorAll('#newsletterForm').forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const msgEl = form.querySelector('#newsletterMsg') || form.nextElementSibling;
      const btn   = form.querySelector('button[type="submit"]');
      const data  = new FormData(form);
      const label = btn ? btn.textContent : '';

      if (btn) { btn.disabled = true; btn.textContent = '…'; }

      try {
        const res  = await fetch(BASE_URL + 'api/newsletter', { method: 'POST', body: data });
        const json = await res.json();

        if (msgEl) {
          msgEl.className   = 'alert ' + (json.success ? 'alert-success' : 'alert-error');
          msgEl.textContent = json.message;
        }
        if (json.success) form.reset();
      } catch {
        if (msgEl) { msgEl.className = 'alert alert-error'; msgEl.textContent = 'Erreur réseau.'; }
      } finally {
        if (btn) { btn.disabled = false; btn.textContent = label; }
      }
    });
  });

  /* ─── Contact form ─────────────────────────── */
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const msgEl = document.getElementById('contactMsg');
      const btn   = contactForm.querySelector('button[type="submit"]');
      const data  = new FormData(contactForm);

      btn.disabled = true;
      btn.textContent = 'Envoi en cours…';

      try {
        const res  = await fetch(BASE_URL + 'api/contact', { method: 'POST', body: data });
        const json = await res.json();

        msgEl.className   = 'alert ' + (json.success ? 'alert-success' : 'alert-error');
        msgEl.textContent = json.success
          ? json.message
          : Object.values(json.errors || {}).join(' ') || json.message;

        if (json.success) contactForm.reset();
      } catch {
        msgEl.className   = 'alert alert-error';
        msgEl.textContent = 'Erreur réseau. Réessayez.';
      } finally {
        btn.disabled    = false;
        btn.textContent = 'Envoyer le message';
      }
    });
  }

});
