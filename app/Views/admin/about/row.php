<?php
/** Une ligne de liste. Attend $group, $i, $row, $logos, $dir. */
$n    = static fn (string $field): string => $group . '[' . $i . '][' . $field . ']';
$f    = static fn (string $field, string $label, array $more = []): string => admin_field($n($field), $label, $row[$field] ?? '', $more + ['dir' => $dir, 'maxlength' => 160]);
$file = \App\Libraries\AboutPage::logo((string) ($row['logo'] ?? ''));
?>
<fieldset class="a-row">
  <legend class="a-row-name"><?= esc(($row['title'] ?? $row['value'] ?? '') ?: 'Nouvelle ligne') ?></legend>
  <div class="a-row-tools">
    <button type="button" class="a-btn a-btn-quiet" data-move="-1">Monter</button>
    <button type="button" class="a-btn a-btn-quiet" data-move="1">Descendre</button>
    <button type="button" class="a-btn a-btn-quiet" data-remove>Supprimer</button>
  </div>
  <?php if ($group === 'numbers'): ?>
  <div class="a-cols"><?= $f('value', 'Chiffre', ['dir' => 'ltr']) ?><?= $f('label', 'Texte sous le chiffre') ?></div>
  <?php else: ?>
  <div class="a-cols"><?= $f('title', $group === 'media' ? 'Type (campagne, podcast…)' : 'Titre') ?><?= $f('org', $group === 'media' ? 'Nom' : 'Entreprise ou organisme') ?></div>
  <?php if ($group !== 'media'): ?>
  <?= $f('dates', 'Dates') ?>
  <?= $f('text', 'Description', ['maxlength' => 600, 'rows' => 2]) ?>
  <?php endif; ?>
  <div class="a-cols">
    <?= admin_select($n('logo'), 'Logo', $logos, $row['logo'] ?? '') ?>
    <div class="a-logo-file"><?php if ($file): ?><img src="<?= base_url($file) ?>" alt="Logo actuel"<?= str_contains($file, 'assist-digital.svg') ? ' class="is-dark"' : '' ?>><?php endif; ?><?= admin_field($group . '_logo[' . $i . ']', $file ? 'Remplacer ce logo' : 'Envoyer un logo', '', ['type' => 'file', 'accept' => 'image/png,image/jpeg,image/webp']) ?></div>
  </div>
  <?php endif; ?>
</fieldset>
