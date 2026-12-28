/* Questionnaire du Profil Carrière : écoute des questions, réponse vocale et passage à la question suivante sans recharger. */
(function () {
  const root = document.querySelector('[data-interview]');
  if (!root) return;
  const canRecord = !!(window.MediaRecorder && navigator.mediaDevices && navigator.mediaDevices.getUserMedia);
  const LIMIT = 90;
  let player = null;
  let recording = null;

  const remember = function (value) {
    try {
      if (value === undefined) return localStorage.getItem('ckRead') === '1';
      localStorage.setItem('ckRead', value ? '1' : '0');
    } catch (e) { /* stockage refusé */ }
    return value;
  };

  /* ─── Écoute ─── */
  function voice(lang) {
    if (!window.speechSynthesis) return null;
    const list = speechSynthesis.getVoices().filter(function (v) { return v.lang.toLowerCase().startsWith(lang); });
    return list.find(function (v) { return v.localService; }) || list[0] || null;
  }

  function silence() {
    if (player) { player.pause(); player = null; }
    if (window.speechSynthesis) speechSynthesis.cancel();
    root.querySelectorAll('[data-listen]').forEach(function (b) { b.setAttribute('aria-pressed', 'false'); });
  }

  /** Enregistrement de Yesmine s'il existe, sinon voix de l'appareil. */
  function read(button) {
    silence();
    const done = function () { button.setAttribute('aria-pressed', 'false'); };
    button.setAttribute('aria-pressed', 'true');
    if (button.dataset.audio) {
      player = new Audio(button.dataset.audio);
      player.onended = done;
      player.play().catch(done);
      return;
    }
    const speech = new SpeechSynthesisUtterance(button.dataset.listen);
    speech.lang = root.dataset.lang;
    speech.voice = voice(root.dataset.lang);
    speech.rate = 0.95;
    speech.onend = speech.onerror = done;
    speechSynthesis.speak(speech);
  }

  function showListen() {
    const spoken = !!voice(root.dataset.lang);
    root.querySelectorAll('[data-listen]').forEach(function (b) { b.hidden = !(b.dataset.audio || spoken); });
    const auto = root.querySelector('[data-auto]');
    if (auto) auto.hidden = !root.querySelector('[data-listen]:not([hidden])');
  }

  /* ─── Réponse vocale ─── */
  function record(box) {
    const button = box.querySelector('button');
    const state = box.querySelector('[role=status]');
    const label = button.querySelector('span');
    const field = document.getElementById(box.dataset.record);
    const say = function (key) { state.textContent = key ? root.dataset[key] : ''; };

    if (recording) { recording.stop(); return; }
    silence();
    navigator.mediaDevices.getUserMedia({ audio: { channelCount: 1, noiseSuppression: true } }).then(function (stream) {
      const type = ['audio/webm;codecs=opus', 'audio/mp4', 'audio/ogg;codecs=opus'].find(function (t) { return MediaRecorder.isTypeSupported(t); });
      const recorder = new MediaRecorder(stream, Object.assign({ audioBitsPerSecond: 32000 }, type ? { mimeType: type } : {}));
      const chunks = [];
      const started = Date.now();
      const clock = function () {
        const s = Math.floor((Date.now() - started) / 1000);
        state.textContent = Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0') + ' / 1:30';
        if (s >= LIMIT) recorder.stop();
      };
      const timer = setInterval(clock, 500);
      recording = recorder;
      box.classList.add('is-recording');
      label.textContent = root.dataset.stop;
      clock();

      recorder.ondataavailable = function (e) { if (e.data.size) chunks.push(e.data); };
      recorder.onstop = function () {
        clearInterval(timer);
        stream.getTracks().forEach(function (t) { t.stop(); });
        recording = null;
        box.classList.remove('is-recording');
        label.textContent = root.dataset.speak;
        if (!root.contains(box)) return;
        send(new Blob(chunks, { type: recorder.mimeType }));
      };
      recorder.start();
    }).catch(function () { say('denied'); });

    function send(blob) {
      const form = box.closest('form');
      const buttons = form.querySelectorAll('button');
      const body = new FormData();
      const token = form.querySelector('input[type=hidden]');
      body.append(token.name, token.value);
      body.append('audio', blob, 'vocal');
      buttons.forEach(function (b) { b.disabled = true; });
      say('working');
      fetch(root.dataset.transcribe, { method: 'POST', body: body, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { return r.json(); })
        .then(function (json) {
          if (json.text) {
            const text = (field.value.trim() + ' ' + json.text).trim();
            field.value = field.maxLength > 0 ? text.slice(0, field.maxLength) : text;
            say('review');
            field.focus();
          } else {
            state.textContent = json.error || root.dataset.failed;
          }
        })
        .catch(function () { say('failed'); })
        .finally(function () { buttons.forEach(function (b) { b.disabled = false; }); });
    }
  }

  /* ─── Question suivante sans recharger : la lecture automatique reste autorisée par le navigateur ─── */
  function go(form, submitter) {
    const body = new FormData(form);
    if (submitter && submitter.name) body.set(submitter.name, submitter.value);
    silence();
    root.setAttribute('aria-busy', 'true');
    fetch(form.action, { method: 'POST', body: body }).then(function (response) {
      return response.text().then(function (html) {
        const next = new DOMParser().parseFromString(html, 'text/html');
        const fresh = next.querySelector('[data-interview]');
        if (!response.ok || !fresh) { location.assign(response.ok ? response.url : form.action); return; }
        root.innerHTML = fresh.innerHTML;
        document.title = next.title;
        history.pushState(null, '', response.url);
        document.querySelectorAll('.topbar-lang a[hreflang]').forEach(function (a) { a.href = location.pathname + '?lang=' + a.hreflang; });
        setup();
        window.scrollTo(0, 0);
      });
    }).catch(function () { form.submit(); }).finally(function () { root.removeAttribute('aria-busy'); });
  }

  function setup() {
    showListen();
    root.querySelectorAll('[data-record]').forEach(function (box) { box.hidden = !canRecord; });
    const auto = root.querySelector('[data-auto] input');
    if (auto) auto.checked = remember();
    const focus = root.querySelector('[autofocus]');
    if (focus) focus.focus({ preventScroll: true });
    const button = [].slice.call(root.querySelectorAll('[data-listen]:not([hidden])')).pop();
    if (auto && auto.checked && button) read(button);
  }

  root.addEventListener('click', function (event) {
    const listen = event.target.closest('[data-listen]');
    const mic = event.target.closest('[data-record] button');
    if (listen) { if (listen.getAttribute('aria-pressed') === 'true') silence(); else read(listen); }
    if (mic) record(mic.closest('[data-record]'));
  });
  root.addEventListener('change', function (event) {
    if (!event.target.closest('[data-auto]')) return;
    remember(event.target.checked);
    if (event.target.checked) { const b = root.querySelector('[data-listen]:not([hidden])'); if (b) read(b); } else silence();
  });
  root.addEventListener('submit', function (event) { event.preventDefault(); if (!recording && !root.hasAttribute('aria-busy')) go(event.target, event.submitter); });
  window.addEventListener('popstate', function () { location.reload(); });
  window.addEventListener('pagehide', silence);
  if (window.speechSynthesis) speechSynthesis.addEventListener('voiceschanged', showListen);
  setup();
})();
