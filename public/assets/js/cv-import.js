/* Import d'un CV PDF : le fichier est lu ici, dans le navigateur. Seul son texte est envoyé au serveur. */
const form = document.getElementById('cvImport');
const vendor = form.dataset.vendor;
const DATE = /(19|20)\d{2}|présent|present|aujourd|current/i;

function say(text, error) {
  const state = document.getElementById('cvImportState');
  state.textContent = text;
  state.style.color = error ? 'var(--rouge)' : '';
}

/** Regroupe les fragments d'une page en segments : { x0, x1, y, size, text }. */
function segments(items, width) {
  const rows = [];
  items.filter(function (i) { return i.str.trim() && Math.abs(i.transform[1]) < 0.1; }).forEach(function (i) {
    const size = Math.hypot(i.transform[2], i.transform[3]) || i.height;
    const part = { x0: i.transform[4], x1: i.transform[4] + i.width, y: i.transform[5], size: size, text: i.str, rtl: i.dir === 'rtl' };
    const row = rows.find(function (r) { return Math.abs(r.y - part.y) < Math.min(r.size, size) * 0.45; });
    if (row) row.parts.push(part);
    else rows.push({ y: part.y, size: size, parts: [part] });
  });

  const out = [];
  rows.sort(function (a, b) { return b.y - a.y; }).forEach(function (row) {
    row.parts.sort(function (a, b) { return a.x0 - b.x0; });
    let current = null;
    const line = [];
    row.parts.forEach(function (p) {
      const gap = current ? p.x0 - current.x1 : 0;
      if (!current || gap > Math.max(p.size, current.size) * 1.6) {
        current = { x0: p.x0, x1: p.x1, y: row.y, size: p.size, parts: [p] };
        line.push(current);
      } else {
        current.parts.push(p);
        current.x1 = Math.max(current.x1, p.x1);
        current.size = Math.max(current.size, p.size);
      }
    });
    line.forEach(function (s) {
      const rtl = s.parts.filter(function (p) { return p.rtl; }).length > s.parts.length / 2;
      const parts = rtl ? s.parts.slice().reverse() : s.parts;
      s.rtl = rtl;
      s.text = parts.reduce(function (text, p, n) {
        const before = parts[n - 1];
        const gap = before ? (rtl ? before.x0 - p.x1 : p.x0 - before.x1) : 0;
        return text + (gap > p.size * 0.18 && !/\s$/.test(text) && !/^\s/.test(p.text) ? ' ' : '') + p.text;
      }, '').replace(/\s+/g, ' ').trim();
      if (s.text) out.push(s);
    });
  });
  return out;
}

/** Cherche la gouttière d'une mise en page à deux colonnes. Une simple colonne de dates n'en est pas une. */
function gutter(segs, width) {
  let best = null;
  for (let x = width * 0.22; x < width * 0.78; x += 3) {
    const crossing = segs.filter(function (s) { return s.x0 < x - 3 && s.x1 > x + 3; }).length;
    if (crossing > segs.length * 0.15) continue;
    const left = segs.filter(function (s) { return s.x1 <= x + 3; });
    const right = segs.filter(function (s) { return s.x0 >= x - 3; });
    const real = function (side) {
      const dates = side.filter(function (s) { return DATE.test(s.text) && s.text.length < 32; }).length;
      return side.length >= 6 && dates < side.length * 0.45;
    };
    if (!real(left) || !real(right)) continue;
    // Les deux colonnes doivent commencer chacune sur un bord net.
    const start = Math.min.apply(null, right.map(function (s) { return s.x0; }));
    const aligned = right.filter(function (s) { return s.x0 - start < width * 0.06; }).length;
    if (aligned < right.length * 0.5) continue;
    if (!best || crossing < best.crossing) best = { x: x, crossing: crossing };
  }
  return best && best.x;
}

/** Vrai si la ligne n'est que la suite de la précédente : son premier mot ne tenait plus au bout de celle-ci. */
function wraps(prev, line, left, right) {
  if (!prev || prev.segs.length > 1 || line.segs.length > 1) return false;
  const a = prev.segs[0];
  const b = line.segs[0];
  if (a.rtl !== b.rtl || Math.abs(a.size - b.size) > b.size * 0.06 || a.y - b.y > b.size * 2.2) return false;
  if (/^[•▪●○■*–-]/.test(b.text)) return false;
  const word = (b.x1 - b.x0) * (b.text.split(' ')[0].length + 1) / b.text.length;
  return b.rtl ? a.x0 - word < left : a.x1 + word > right;
}

function join(segs) {
  const lines = [];
  segs.forEach(function (s) {
    const last = lines[lines.length - 1];
    if (last && last.y === s.y) last.segs.push(s);
    else lines.push({ y: s.y, segs: [s] });
  });
  const left = Math.min.apply(null, segs.map(function (s) { return s.x0; }));
  const right = Math.max.apply(null, segs.map(function (s) { return s.x1; }));
  return lines.map(function (line, n) {
    const rtl = line.segs.filter(function (s) { return s.rtl; }).length * 2 > line.segs.length;
    return (wraps(lines[n - 1], line, left, right) ? '\u21A9' : '') + (rtl ? line.segs.slice().reverse() : line.segs).map(function (s) { return s.text; }).join('\t');
  });
}

function pageLines(segs, width) {
  const x = gutter(segs, width);
  if (!x) return join(segs);
  let lines = [];
  let left = [];
  let right = [];
  const flush = function () { lines = lines.concat(join(left), join(right)); left = []; right = []; };
  segs.forEach(function (s) {
    if (s.x0 < x - 3 && s.x1 > x + 3) { flush(); lines.push(s.text); }
    else if (s.x1 <= x + 3) left.push(s);
    else right.push(s);
  });
  flush();
  return lines;
}

async function read(file) {
  const pdfjs = await import(vendor + '/pdf.min.js');
  pdfjs.GlobalWorkerOptions.workerSrc = vendor + '/pdf.worker.min.js';
  const pdf = await pdfjs.getDocument({ data: await file.arrayBuffer(), isEvalSupported: false }).promise;
  let lines = [];
  let title = '';
  for (let n = 1; n <= Math.min(pdf.numPages, 8); n++) {
    const page = await pdf.getPage(n);
    const width = page.getViewport({ scale: 1 }).width;
    const segs = segments((await page.getTextContent()).items, width);
    if (n === 1) {
      const top = Math.max.apply(null, segs.map(function (s) { return s.size; }));
      title = segs.filter(function (s) { return s.size > top * 0.95; }).slice(0, 3).map(function (s) { return s.text; }).join(' ');
    }
    lines = lines.concat(pageLines(segs, width));
  }
  return { text: lines.join('\n'), title: title };
}

form.addEventListener('submit', async function (event) {
  event.preventDefault();
  const file = form.querySelector('input[type=file]').files[0];
  const button = form.querySelector('button');
  if (!file) return;
  button.disabled = true;
  say('Lecture du PDF…');
  try {
    const result = await read(file);
    if (result.text.replace(/\s/g, '').length < 80) {
      say('Ce PDF ne contient pas de texte : c’est sans doute un scan ou une image. Exportez votre CV en PDF depuis Word ou un éditeur, puis réessayez.', true);
      button.disabled = false;
      return;
    }
    form.elements.texte.value = result.text;
    form.elements.nom_detecte.value = result.title;
    form.elements.titre.value = file.name.replace(/\.pdf$/i, '').replace(/[_-]+/g, ' ');
    say('Classement des rubriques…');
    form.submit();
  } catch (error) {
    say(error.name === 'PasswordException' ? 'Ce PDF est protégé par un mot de passe.' : 'Ce fichier n’a pas pu être lu. Vérifiez qu’il s’agit bien d’un PDF.', true);
    button.disabled = false;
  }
});
