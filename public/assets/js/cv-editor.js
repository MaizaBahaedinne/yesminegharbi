/* Éditeur de CV : enregistrement automatique, aperçu en direct, changement de langue sans rechargement. */
(function () {
  'use strict';

  const SHEET_WIDTH = 794; // A4 à 96 dpi
  let timer = null;
  let dirty = false;
  let running = null;
  let rowId = Date.now();

  const app = function () { return document.getElementById('cvApp'); };
  const form = function () { return document.getElementById('cvForm'); };

  function setState(text, error) {
    const state = document.getElementById('cvState');
    state.textContent = text;
    state.classList.toggle('is-error', !!error);
  }

  // ── Aperçu : isolé dans un shadow DOM, les styles du site ne le touchent pas ──
  const resizer = new ResizeObserver(fit);
  function fit() {
    const host = document.getElementById('cvSheet');
    const page = host && host.shadowRoot && host.shadowRoot.querySelector('.page');
    if (page && host.clientWidth) page.style.zoom = host.clientWidth / SHEET_WIDTH;
  }
  function mount() {
    const host = document.getElementById('cvSheet');
    const root = host.attachShadow({ mode: 'open' });
    root.append(document.getElementById('cvSheetSource').content.cloneNode(true));
    const style = document.createElement('style');
    style.textContent = '.page{width:' + SHEET_WIDTH + 'px;max-width:none}';
    root.append(style);
    resizer.disconnect();
    resizer.observe(host);
    fit();
  }
  function updateSheet(html) {
    const box = document.createElement('template');
    box.innerHTML = html;
    document.getElementById('cvSheet').shadowRoot.querySelector('.page').replaceWith(box.content.querySelector('.page'));
    fit();
  }

  // ── Envoi ──
  async function post(next) {
    const data = new FormData(form());
    data.set('next', next);
    const send = function () {
      return fetch(form().action, { method: 'POST', body: data, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    };
    let response = await send();
    if (response.status === 403) {
      // Jeton de sécurité expiré : on en reprend un et on réessaie une fois, sans perdre la saisie.
      const page = new DOMParser().parseFromString(await (await fetch(form().action)).text(), 'text/html');
      const fresh = page.querySelector('#cvForm input[type=hidden]');
      if (!fresh) throw new Error('session');
      form().elements[fresh.name].value = fresh.value;
      data.set(fresh.name, fresh.value);
      response = await send();
    }
    if (!response.ok) throw new Error('http ' + response.status);
    return response;
  }

  function markDirty() {
    dirty = true;
    setState('Modification…');
    clearTimeout(timer);
    timer = setTimeout(save, 600);
  }

  // Un seul envoi à la fois ; renvoie true quand tout est enregistré.
  async function save() {
    clearTimeout(timer);
    if (running) {
      await running;
      return dirty ? save() : true;
    }
    if (!dirty) return true;
    dirty = false;
    setState('Enregistrement…');
    running = (async function () {
      try {
        const response = await post('autosave');
        if (!(response.headers.get('content-type') || '').includes('json')) throw new Error('session');
        updateSheet((await response.json()).sheet);
        if (!dirty) setState('Enregistré');
        return true;
      } catch (error) {
        dirty = true;
        setState(error.message === 'session' ? 'Session expirée : reconnectez-vous dans un autre onglet' : 'Non enregistré : vérifiez votre connexion', true);
        return false;
      }
    })();
    const ok = await running;
    running = null;
    return ok;
  }

  // Changement de langue ou traduction : le serveur renvoie l'éditeur à jour, on le remplace sur place.
  async function reload(next) {
    const translating = next.startsWith('translate:');
    if (next === 'lang:' + form().elements.cv_lang.value || app().classList.contains('is-switching')) return;
    app().classList.add('is-switching');
    if (!(await save())) { app().classList.remove('is-switching'); return; }
    if (translating) setState('Traduction en cours…');
    try {
      const view = app().dataset.view;
      const page = new DOMParser().parseFromString(await (await post(next)).text(), 'text/html');
      const fresh = page.getElementById('cvApp');
      if (!fresh) throw new Error('session');
      app().replaceWith(document.adoptNode(fresh));
      mount();
      show(view);
      dirty = false;
      document.querySelector('.cv-langs [aria-pressed="true"]').focus({ preventScroll: true });
      const notice = document.querySelector('.cv-editor :is(.alert, .cv-offer)');
      if (notice) notice.scrollIntoView({ block: 'center' });
    } catch (error) {
      app().classList.remove('is-switching');
      setState(translating ? 'Traduction impossible, réessayez' : 'Changement de langue impossible, réessayez', true);
    }
  }

  function show(view) {
    app().dataset.view = view;
    document.querySelectorAll('.cv-tabs button').forEach(function (button) {
      button.setAttribute('aria-pressed', String(button.dataset.show === view));
    });
    fit();
  }

  // ── Évènements, délégués : ils survivent au changement de langue ──
  document.addEventListener('input', function (event) {
    if (event.target.closest('#cvForm')) markDirty();
  });
  document.addEventListener('change', function (event) {
    if (!event.target.name || !event.target.name.endsWith('[current]')) return;
    event.target.closest('.cv-row').querySelector('[name$="[end]"]').disabled = event.target.checked;
  });
  document.addEventListener('submit', function (event) {
    if (event.target.id !== 'cvForm') return;
    event.preventDefault();
    const next = event.submitter ? event.submitter.value : 'stay';
    if (next !== 'stay') reload(next);
    else save();
  });
  document.addEventListener('click', async function (event) {
    const target = event.target;
    const add = target.closest('[data-add]');
    if (add) {
      const box = document.createElement('template');
      box.innerHTML = document.getElementById(add.dataset.add).innerHTML.replace(/__i__/g, String(rowId++));
      const row = box.content.firstElementChild;
      add.previousElementSibling.append(row);
      row.querySelector('input').focus();
      return;
    }
    if (target.closest('.cv-remove')) {
      const row = target.closest('.cv-row');
      const button = row.closest('.cv-block').querySelector('.cv-add');
      row.remove();
      button.focus();
      markDirty();
      return;
    }
    const tab = target.closest('.cv-tabs button');
    if (tab) { show(tab.dataset.show); return; }
    // Exports et test : ils doivent partir de la dernière saisie.
    const link = target.closest('.cv-actions a');
    if (link && (dirty || running)) {
      event.preventDefault();
      if (await save()) window.location.href = link.href;
    }
  });
  window.addEventListener('beforeunload', function (event) {
    if (dirty || running) event.preventDefault();
  });

  mount();
})();
