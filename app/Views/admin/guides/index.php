<?php $new = admin_link(base_url('admin/guides/new'), 'Nouveau guide', 'a-btn-main'); ?>
<?= admin_head('Guides', 'Ils s’affichent sur la page Guides pratiques, dans le menu Outils du site.', ($groups ? admin_search('Rechercher un guide') : '') . $new) ?>
<?php if (empty($groups)): ?>
<?= admin_empty('Aucun guide', 'Un guide peut rester en brouillon jusqu’à ce que vous le publiiez.', $new) ?>
<?php else: ?>
<table class="a-table">
  <thead><tr><th>Guide</th><th>Thème</th><th>Langues</th><th></th></tr></thead>
  <tbody data-rows>
  <?php foreach ($groups as $slug => $versions): $g = \App\Models\GuideModel::pick($versions, 'fr'); $url = base_url('admin/guides/' . $g['id'] . '/edit'); ?>
    <tr>
      <td class="a-main-cell"><a href="<?= $url ?>" dir="auto"><?= esc($g['titre']) ?></a></td>
      <td data-label="Thème"><?= esc(lang('Guides.' . $g['parcours'], [], 'fr')) ?></td>
      <td data-label="Langues"><div class="a-cell-langs">
        <?php foreach (\App\Models\GuideModel::LANGUES as $code => $label): if (! isset($versions[$code])) continue; $online = $versions[$code]['statut'] === 'publie'; ?>
        <?= admin_badge($label . ($online ? '' : ' (brouillon)'), $online ? 'ok' : '') ?>
        <?php endforeach; ?>
      </div></td>
      <td><div class="a-row-actions">
        <?= admin_link(site_url('guides/' . $slug), $g['statut'] === 'publie' ? 'Voir' : 'Aperçu', 'a-btn-quiet', true) ?>
        <?= admin_link($url, 'Modifier') ?>
      </div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
