<?php
$a = $article ?? [];
$isEdit = ! empty($a['id']);
$url = base_url('admin/news' . ($isEdit ? '/' . $a['id'] : ''));
$v = static fn (string $key, $default = '') => old($key, $a[$key] ?? $default, false);
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css">
<?= admin_head($isEdit ? $a['titre'] : 'Nouvel article', '', '', [base_url('admin/news'), 'Actualités']) ?>
<form class="a-form" id="newsForm" action="<?= $url . ($isEdit ? '/update' : '/store') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="a-stack">
    <section class="a-panel a-fields">
      <?= admin_field('titre', 'Titre', $v('titre'), ['required' => true, 'maxlength' => 220]) ?>
      <?= admin_field('extrait', 'Résumé', $v('extrait'), ['rows' => 3, 'maxlength' => 1000, 'help' => 'Facultatif. Affiché dans la liste des articles.']) ?>
      <div>
        <span class="a-label" id="editorLabel">Article</span>
        <div class="a-editor">
          <textarea id="news-content" name="contenu" hidden><?= esc($v('contenu')) ?></textarea>
          <div id="news-editor"></div>
        </div>
      </div>
    </section>
  </div>
  <div class="a-stack">
    <section class="a-panel a-fields">
      <?= admin_select('statut', 'Publication', ['brouillon' => 'Brouillon', 'publie' => 'Publié'], $v('statut', 'brouillon')) ?>
      <div>
        <img class="a-picture" id="thumbPreview" alt="Miniature"<?= ! empty($a['thumbnail']) ? ' src="' . base_url(esc($a['thumbnail'])) . '"' : ' hidden' ?>>
        <?= admin_field('thumbnail', empty($a['thumbnail']) ? 'Miniature' : 'Remplacer la miniature', '', ['type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp', 'required' => empty($a['thumbnail']), 'data-preview' => 'thumbPreview', 'help' => 'JPG, PNG ou WebP, 5 Mo maximum. Format conseillé : paysage 16:9.']) ?>
      </div>
    </section>
    <section class="a-panel">
      <?= admin_field('video_urls', 'Vidéos Facebook', $v('video_urls'), ['rows' => 4, 'placeholder' => 'https://www.facebook.com/…/videos/…', 'help' => 'Une adresse par ligne. Seules les vidéos publiques s’affichent sur le site.']) ?>
    </section>
  </div>
  <div class="a-save"><button type="submit" class="a-btn a-btn-main">Enregistrer</button><?= admin_link(base_url('admin/news'), 'Annuler', 'a-btn-quiet') ?></div>
</form>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
(function () {
  const field = document.getElementById('news-content');
  // Sans l'éditeur (CDN indisponible), le texte reste modifiable.
  if (!window.Quill) { field.hidden = false; field.rows = 16; return; }
  const quill = new Quill('#news-editor', {
    theme: 'snow',
    placeholder: 'Rédigez votre article ici…',
    modules: {
      toolbar: {
        container: [
          [{ header: [2, 3, false] }],
          ['bold', 'italic', 'underline', 'strike'],
          [{ list: 'ordered' }, { list: 'bullet' }],
          [{ indent: '-1' }, { indent: '+1' }],
          ['blockquote', 'link'],
          ['clean'],
          ['undo', 'redo']
        ],
        handlers: {
          undo: function () { this.quill.history.undo(); },
          redo: function () { this.quill.history.redo(); }
        }
      },
      history: { delay: 800, maxStack: 100, userOnly: true }
    }
  });
  quill.root.setAttribute('aria-labelledby', 'editorLabel');
  [['undo', 'Annuler', 'M9 7L4 12l5 5M4 12h10a5 5 0 0 1 0 10'], ['redo', 'Rétablir', 'M15 7l5 5-5 5M20 12H10a5 5 0 0 0 0 10']].forEach(function (item) {
    const button = document.querySelector('.ql-' + item[0]);
    button.title = item[1];
    button.setAttribute('aria-label', item[1]);
    button.innerHTML = '<svg viewBox="0 0 24 24"><path class="ql-stroke" d="' + item[2] + '"/></svg>';
  });
  quill.setContents(quill.clipboard.convert({ html: field.value || '' }), 'silent');
  document.getElementById('newsForm').addEventListener('submit', function (event) {
    field.value = quill.root.innerHTML.trim();
    if (!quill.getText().trim()) {
      event.preventDefault();
      quill.focus();
      window.alert('Rédigez le contenu de l’article avant de l’enregistrer.');
    }
  });
})();
</script>
