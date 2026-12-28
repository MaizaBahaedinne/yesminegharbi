<?php $new = admin_link(base_url('admin/testimonials/new'), 'Ajouter un témoignage', 'a-btn-main'); ?>
<?= admin_head('Témoignages', '', $new) ?>
<?php if (empty($testimonials)): ?>
<?= admin_empty('Aucun témoignage', 'La section Témoignages apparaît sur le site dès le premier avis affiché.', $new) ?>
<?php else: ?>
<table class="a-table">
  <thead><tr><th>Auteur</th><th>Texte</th><th class="num">Ordre</th><th>Visibilité</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($testimonials as $t): $url = base_url('admin/testimonials/' . $t['id']); ?>
    <tr>
      <td class="a-main-cell"><a href="<?= $url ?>/edit"><?= esc($t['author_name']) ?></a><small><?= esc($t['author_role']) ?></small></td>
      <td><?= esc(mb_strimwidth((string) $t['quote'], 0, 140, '…')) ?></td>
      <td data-label="Ordre" class="num"><?= (int) $t['sort_order'] ?></td>
      <td><?= $t['is_active'] ? admin_badge('Affiché', 'ok') : admin_badge('Masqué') ?></td>
      <td><div class="a-row-actions"><?= admin_link($url . '/edit', 'Modifier') ?><?= admin_post($url . '/delete', 'Supprimer', 'Supprimer le témoignage de ' . $t['author_name'] . ' ?') ?></div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
