<?php
$types   = ['video' => 'Vidéo', 'quiz' => 'Quiz', 'document' => 'Document', 'texte' => 'Texte'];
$plural  = static fn (int $n, string $word): string => $n . ' ' . $word . ($n > 1 ? 's' : '');
$lessons = array_merge([], ...array_column($modules, 'lecons'));
$minutes = array_sum(array_map(static fn ($l) => (int) ($l['duree'] ?? 0), $lessons));
$summary = $plural(count($modules), 'chapitre') . ', ' . $plural(count($lessons), 'leçon')
    . ($minutes ? ', ' . (intdiv($minutes, 60) ? intdiv($minutes, 60) . ' h ' : '') . ($minutes % 60 ? $minutes % 60 . ' min' : '') : '');
$base = base_url('admin/formations/' . $formation['id']);

$lessonForm = static function (string $action, string $submit, array $l = []) use ($types): string {
    return '<form method="post" action="' . $action . '">' . csrf_field() . '<div class="a-lesson-fields">'
        . admin_field('titre', 'Titre', $l['titre'] ?? '', ['required' => true])
        . admin_select('type', 'Type', $types, $l['type'] ?? 'video')
        . admin_field('duree', 'Durée (min)', (int) ($l['duree'] ?? 5), ['type' => 'number', 'min' => 0, 'max' => 999])
        . admin_field('video_url', 'Adresse de la vidéo', $l['video_url'] ?? '', ['type' => 'url', 'placeholder' => 'https://'])
        . '</div>' . admin_check('is_free', 'Accessible gratuitement, en aperçu', ! empty($l['is_free']))
        . '<button type="submit" class="a-btn a-btn-main">' . $submit . '</button></form>';
};
?>
<?= admin_head('Programme', $formation['titre'] . ' : ' . trim($summary), admin_link($base . '/edit', 'Modifier la fiche') . admin_link(site_url('formations/' . $formation['slug']), 'Voir sur le site', '', true), [base_url('admin/formations'), 'Formations']) ?>

<div id="modules">
  <?php foreach ($modules as $mi => $module): $url = base_url('admin/modules/' . $module['id']); ?>
  <section class="a-module" id="module-<?= (int) $module['id'] ?>">
    <div class="a-module-head">
      <h2><span><?= $mi + 1 ?>.</span> <?= esc($module['titre']) ?></h2>
      <?= admin_post($url . '/delete', 'Supprimer le chapitre', 'Supprimer le chapitre « ' . $module['titre'] . ' » et ses leçons ?') ?>
    </div>
    <?php if ($module['lecons']): ?>
    <ul class="a-lessons">
      <?php foreach ($module['lecons'] as $li => $lecon): $lUrl = base_url('admin/lecons/' . $lecon['id']); ?>
      <li>
        <div class="a-lesson">
          <span><?= ($mi + 1) . '.' . ($li + 1) ?> <?= esc($lecon['titre']) ?></span>
          <?= $lecon['is_free'] ? admin_badge('Aperçu gratuit', 'ok') : '' ?>
          <small><?= esc($types[$lecon['type']] ?? $lecon['type']) ?><?= $lecon['duree'] > 0 ? ', ' . (int) $lecon['duree'] . ' min' : '' ?></small>
          <?= admin_post($lUrl . '/delete', 'Supprimer', 'Supprimer la leçon « ' . $lecon['titre'] . ' » ?') ?>
        </div>
        <details><summary>Modifier la leçon</summary><?= $lessonForm($lUrl . '/update', 'Enregistrer', $lecon) ?></details>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <p class="a-none">Ce chapitre n’a pas encore de leçon.</p>
    <?php endif; ?>
    <details><summary>Ajouter une leçon</summary><?= $lessonForm($url . '/lecons/store', 'Ajouter la leçon') ?></details>
    <details><summary>Renommer le chapitre</summary>
      <form method="post" action="<?= $url ?>/update"><?= csrf_field() ?><?= admin_field('titre', 'Titre du chapitre', $module['titre'], ['required' => true]) ?><button type="submit" class="a-btn a-btn-main">Enregistrer</button></form>
    </details>
  </section>
  <?php endforeach; ?>

  <section class="a-panel">
    <form class="a-stack" method="post" action="<?= $base ?>/modules/store">
      <?= csrf_field() ?>
      <?= admin_field('titre', $modules ? 'Ajouter un chapitre' : 'Premier chapitre', '', ['required' => true, 'placeholder' => 'Les bases du CV']) ?>
      <div><button type="submit" class="a-btn a-btn-main">Ajouter le chapitre</button></div>
    </form>
  </section>
</div>
