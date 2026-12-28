(function () {
  'use strict';

  // Menu mobile
  const menu = document.getElementById('menu');
  const toggle = document.getElementById('menuToggle');
  const veil = document.getElementById('menuVeil');
  function setMenu(open) {
    menu.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    veil.hidden = !open;
  }
  if (menu && toggle && veil) {
    toggle.addEventListener('click', function () {
      const open = !menu.classList.contains('is-open');
      setMenu(open);
      if (open) menu.querySelector('a').focus();
    });
    veil.addEventListener('click', function () { setMenu(false); });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && menu.classList.contains('is-open')) { setMenu(false); toggle.focus(); }
    });
  }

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
