<?php
$new    = admin_link(base_url('admin/formations/new'), 'Nouvelle formation', 'a-btn-main');
$status = ['disponible' => ['Disponible', 'ok'], 'bientot' => ['Bientôt', 'hot'], 'archive' => ['Archivée', '']];
?>
<?= admin_head('Formations', '', ($formations ? admin_search('Rechercher une formation') : '') . $new) ?>
<?php if (empty($formations)): ?>
<?= admin_empty('Aucune formation', 'Créez la fiche, puis ajoutez ses chapitres et ses leçons.', $new) ?>
<?php else: ?>
<table class="a-table">
  <thead><tr><th>Formation</th><th>Niveau</th><th>Thème</th><th class="num">Prix</th><th>Statut</th><th></th></tr></thead>
  <tbody data-rows>
  <?php foreach ($formations as $f): $url = base_url('admin/formations/' . $f['id']); [$label, $tone] = $status[$f['statut'] ?? 'bientot'] ?? [$f['statut'], '']; ?>
    <tr>
      <td class="a-main-cell"><a href="<?= $url ?>/edit"><?= esc($f['titre']) ?></a></td>
      <td data-label="Niveau"><?= esc(\App\Models\FormationModel::NIVEAUX[$f['niveau'] ?? ''] ?? ($f['niveau'] ?: '—')) ?></td>
      <td data-label="Thème"><?= esc(\App\Models\FormationModel::THEMES[$f['theme'] ?? ''] ?? ($f['theme'] ?: '—')) ?></td>
      <td data-label="Prix" class="num"><?= admin_price($f['prix'] ?? 0) ?></td>
      <td><?= admin_badge($label, $tone) ?></td>
      <td><div class="a-row-actions"><?= admin_link($url, 'Programme') ?><?= admin_post($url . '/delete', 'Supprimer', 'Supprimer la formation « ' . $f['titre'] . ' » ?') ?></div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
