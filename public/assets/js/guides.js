/* Pages de guides : bouton Copier et diagnostic à points. */
(function () {
  document.querySelectorAll('[data-copy]').forEach((button) => {
    const label = button.textContent;
    const pre = button.closest('figure').querySelector('pre');
    button.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(pre.textContent);
      } catch (error) {
        // Presse-papiers refusé : le texte reste sélectionné, prêt pour Ctrl+C.
        getSelection().selectAllChildren(pre);
        if (!document.execCommand('copy')) return;
      }
      button.textContent = button.dataset.done;
      setTimeout(() => { button.textContent = label; }, 2500);
    });
  });

  const bar = document.querySelector('.g-score');
  if (!bar) return;
  const result = document.querySelector('.g-result');
  const groups = [...document.querySelectorAll('.g-checks')];
  const ranges = JSON.parse(result.dataset.results);
  const points = (group) => [...group.querySelectorAll('input:checked')].reduce((sum, box) => sum + Number(box.value), 0);

  function update() {
    const total = groups.reduce((sum, group) => sum + points(group), 0);
    bar.querySelector('output').textContent = total;
    const range = ranges.find(([from, to]) => total >= from && total <= to);
    result.querySelector('h2').textContent = range ? range[2] : '';
    result.querySelector('p').textContent = range ? range[3] : '';
    const weak = groups.filter((group) => group.dataset.min && points(group) < Number(group.dataset.min));
    result.querySelector('ul').replaceChildren(...weak.map((group) => {
      const item = document.createElement('li');
      const title = document.createElement('strong');
      title.textContent = group.dataset.title;
      item.append(title, (result.closest('[lang]').lang === 'fr' ? '\u00a0: ' : ': ') + group.dataset.warning);
      return item;
    }));
    result.querySelector('div').hidden = weak.length === 0;
  }

  groups.forEach((group) => group.addEventListener('change', update));
  bar.querySelector('button').addEventListener('click', () => {
    result.hidden = false;
    result.focus({ preventScroll: true });
    result.scrollIntoView({ block: 'center' });
  });
  bar.hidden = false;
  update(); // le navigateur peut avoir gardé des cases cochées
})();
