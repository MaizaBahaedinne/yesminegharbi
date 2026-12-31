<?php $new = admin_link(base_url('admin/guides/new'), 'Nouveau guide', 'a-btn-main'); ?>
<?= admin_head('Guides', 'Ils s’affichent sur la page Guides pratiques, dans le menu Outils du site.', ($guides ? admin_search('Rechercher un guide') : '') . $new) ?>
<?php if (empty($guides)): ?>
<?= admin_empty('Aucun guide', 'Un guide peut rester en brouillon jusqu’à ce que vous le publiiez.', $new) ?>
<?php else: ?>
<table class="a-table">
  <thead><tr><th>Guide</th><th>Thème</th><th>Langue</th><th>Statut</th><th></th></tr></thead>
  <tbody data-rows>
  <?php foreach ($guides as $g): $url = base_url('admin/guides/' . $g['id']); $online = $g['statut'] === 'publie'; ?>
    <tr>
      <td class="a-main-cell"><a href="<?= $url ?>/edit" dir="auto"><?= esc($g['titre']) ?></a></td>
      <td data-label="Thème"><?= esc(lang('Guides.' . $g['parcours'], [], 'fr')) ?></td>
      <td data-label="Langue"><?= esc(\App\Models\GuideModel::LANGUES[$g['langue']] ?? $g['langue']) ?></td>
      <td><?= $online ? admin_badge('Publié', 'ok') : admin_badge('Brouillon') ?></td>
      <td><div class="a-row-actions">
        <?= admin_link(site_url('guides/' . $g['slug']), $online ? 'Voir' : 'Aperçu', 'a-btn-quiet', true) ?>
        <?= admin_link($url . '/edit', 'Modifier') ?>
        <?= admin_post($url . '/delete', 'Supprimer', 'Supprimer le guide « ' . $g['titre'] . ' » ?') ?>
      </div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
