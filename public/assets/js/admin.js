(function () {
  'use strict';

  // Menu : tiroir sur mobile, masquable sur grand écran (choix mémorisé)
  const root = document.documentElement;
  const menu = document.getElementById('menu');
  const toggle = document.getElementById('menuToggle');
  const veil = document.getElementById('menuVeil');
  const small = window.matchMedia('(max-width:900px)');
  function sync() {
    const open = small.matches ? menu.classList.contains('is-open') : !root.classList.contains('menu-off');
    toggle.setAttribute('aria-expanded', String(open));
    veil.hidden = !(small.matches && open);
  }
  function closeDrawer() { menu.classList.remove('is-open'); sync(); }
  toggle.addEventListener('click', function () {
    if (small.matches) {
      menu.classList.toggle('is-open');
      sync();
      if (menu.classList.contains('is-open')) menu.querySelector('a').focus();
      return;
    }
    const off = root.classList.toggle('menu-off');
    try { localStorage.setItem('adminMenu', off ? 'off' : 'on'); } catch (e) { /* stockage bloqué */ }
    sync();
  });
  veil.addEventListener('click', closeDrawer);
  small.addEventListener('change', closeDrawer);
  sync();

  // Notifications et menu utilisateur
  const drops = document.querySelectorAll('.a-drop');
  document.addEventListener('click', function (event) {
    drops.forEach(function (drop) {
      if (!drop.contains(event.target) || event.target.closest('.a-drop-panel a')) drop.open = false;
    });
  });
  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    drops.forEach(function (drop) {
      if (drop.open) { drop.open = false; drop.querySelector('summary').focus(); }
    });
    if (menu.classList.contains('is-open')) { closeDrawer(); toggle.focus(); }
  });

  // Confirmation avant suppression
  document.addEventListener('submit', function (event) {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
  });

  // Filtre des listes, sans tenir compte des accents
  const plain = function (text) { return text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase(); };
  document.querySelectorAll('.a-search').forEach(function (input) {
    input.addEventListener('input', function () {
      const query = plain(input.value.trim());
      document.querySelectorAll('[data-rows] > *').forEach(function (row) {
        row.hidden = !plain(row.textContent).includes(query);
      });
    });
  });

  // Aperçu de l'image choisie
  document.querySelectorAll('input[data-preview]').forEach(function (input) {
    const image = document.getElementById(input.dataset.preview);
    const initial = image.getAttribute('src');
    input.addEventListener('change', function () {
      const file = input.files[0];
      if (file) image.src = URL.createObjectURL(file);
      else if (initial) image.src = initial;
      else image.removeAttribute('src');
      image.hidden = !image.getAttribute('src');
    });
  });
})();
