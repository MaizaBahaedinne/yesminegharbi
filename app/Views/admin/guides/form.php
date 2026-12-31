<?php
$g = $guide ?? [];
$isEdit = ! empty($g['id']);
$url = base_url('admin/guides' . ($isEdit ? '/' . $g['id'] : ''));
$v = static fn (string $key, $default = '') => old($key, $g[$key] ?? $default, false);
$dir = ($g['langue'] ?? '') === 'ar' ? 'rtl' : 'auto';
$parcours = [];
foreach (array_keys(\App\Models\GuideModel::PARCOURS) as $key) {
    $parcours[$key] = lang('Guides.' . $key, [], 'fr');
}
$legend = [
    '## Titre'                => 'Titre de partie, repris dans le sommaire',
    '### Sous-titre'          => 'Titre plus petit',
    '**mot**'                 => 'Texte en gras',
    '- élément'               => 'Liste à puces',
    '1. étape'                => 'Liste numérotée',
    '> phrase'                => 'Encadré : conseil, exemple',
    '[texte](https://…)'      => 'Lien. Seul sur sa ligne, il devient un bouton',
    '```'                     => 'Une ligne avant et une ligne après un prompt : ajoute le bouton « Copier »',
    '? Question'              => 'Question à déplier, suivie de sa réponse',
    '- [ ] texte (5)'         => 'Case à cocher qui vaut 5 points',
    '! 8 texte'               => 'Après des cases : priorité affichée sous 8 points',
    '= 0-50 | titre | texte'  => 'Résultat affiché pour un score de 0 à 50',
];
?>
<?= admin_head($isEdit ? $g['titre'] : 'Nouveau guide', '', $isEdit ? admin_post($url . '/delete', 'Supprimer cette version', 'Supprimer la version « ' . \App\Models\GuideModel::LANGUES[$g['langue']] . ' » de ce guide ?')
    . admin_link(site_url('guides/' . $g['slug']) . '?lang=' . $g['langue'], $g['statut'] === 'publie' ? 'Voir sur le site' : 'Aperçu', '', true) : '', [base_url('admin/guides'), 'Guides']) ?>
<?php if ($isEdit): ?>
<nav class="a-langs" aria-label="Langues du guide">
  <?php foreach (\App\Models\GuideModel::LANGUES as $code => $label): ?>
  <?php if (isset($versions[$code])): ?>
  <a class="a-btn<?= $code === $g['langue'] ? ' a-btn-on' : '' ?>" href="<?= base_url('admin/guides/' . $versions[$code]['id'] . '/edit') ?>"<?= $code === $g['langue'] ? ' aria-current="page"' : '' ?>><?= esc($label) ?><?= $versions[$code]['statut'] === 'publie' ? '' : ' (brouillon)' ?></a>
  <?php else: ?>
  <?= admin_post($url . '/langue/' . $code, '+ ' . $label) ?>
  <?php endif; ?>
  <?php endforeach; ?>
</nav>
<?php endif; ?>
<form class="a-form" action="<?= $url . ($isEdit ? '/update' : '/store') ?>" method="post">
  <?= csrf_field() ?>
  <div class="a-stack">
    <section class="a-panel a-fields">
      <?= admin_field('titre', 'Titre', $v('titre'), ['required' => true, 'maxlength' => 220, 'dir' => $dir]) ?>
      <?= admin_field('resume', 'Résumé', $v('resume'), ['rows' => 2, 'maxlength' => 500, 'dir' => $dir, 'help' => 'Une phrase, affichée dans la liste et en haut du guide.']) ?>
      <?= admin_field('contenu', 'Contenu', $v('contenu'), ['rows' => 30, 'required' => true, 'maxlength' => 100000, 'dir' => $dir]) ?>
    </section>
  </div>
  <div class="a-stack">
    <section class="a-panel a-fields">
      <?= admin_select('statut', 'Publication', ['brouillon' => 'Brouillon', 'publie' => 'Publié'], $v('statut', 'brouillon')) ?>
      <?= admin_select('parcours', 'Thème', $parcours, $v('parcours')) ?>
      <?php if (! $isEdit): ?><?= admin_select('langue', 'Langue du guide', \App\Models\GuideModel::LANGUES, $v('langue', 'fr')) ?><?php endif; ?>
      <?= admin_field('ordre', 'Position', $v('ordre', 100), ['type' => 'number', 'min' => 0, 'max' => 9999, 'help' => 'Le plus petit nombre s’affiche en premier. Thème et position valent pour toutes les langues.']) ?>
    </section>
    <section class="a-panel">
      <h2>Mise en forme</h2>
      <dl class="a-legend">
        <?php foreach ($legend as $code => $text): ?><dt><code><?= esc($code) ?></code></dt><dd><?= esc($text) ?></dd><?php endforeach; ?>
      </dl>
    </section>
  </div>
  <div class="a-save"><button type="submit" class="a-btn a-btn-main">Enregistrer</button><?= admin_link(base_url('admin/guides'), 'Annuler', 'a-btn-quiet') ?></div>
</form>
