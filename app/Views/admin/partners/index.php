<?php $new = admin_link(base_url('admin/partners/new'), 'Ajouter un partenaire', 'a-btn-main'); ?>
<?= admin_head('Partenaires', '', $new) ?>
<?php if (empty($partners)): ?>
<?= admin_empty('Aucun partenaire', 'La section Partenaires apparaît sur le site dès le premier logo ajouté.', $new) ?>
<?php else: ?>
<table class="a-table">
  <thead><tr><th>Partenaire</th><th>Reel Instagram</th><th class="num">Ordre</th><th>Visibilité</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($partners as $p): $url = base_url('admin/partners/' . $p['id']); ?>
    <tr>
      <td class="a-main-cell"><div class="a-media"><img class="is-logo" src="<?= base_url(esc($p['logo'])) ?>" alt="" loading="lazy"><a href="<?= $url ?>/edit"><?= esc($p['nom']) ?></a></div></td>
      <td data-label="Reel"><?php if (! empty($p['instagram_url'])): ?><a href="<?= esc($p['instagram_url']) ?>" target="_blank" rel="noopener noreferrer">Voir le Reel</a><?php else: ?>—<?php endif; ?></td>
      <td data-label="Ordre" class="num"><?= (int) $p['position'] ?></td>
      <td><?= $p['is_active'] ? admin_badge('Affiché', 'ok') : admin_badge('Masqué') ?></td>
      <td><div class="a-row-actions"><?= admin_link($url . '/edit', 'Modifier') ?><?= admin_post($url . '/delete', 'Supprimer', 'Supprimer le partenaire « ' . $p['nom'] . ' » ?') ?></div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
