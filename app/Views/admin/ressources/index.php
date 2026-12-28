<?php $new = admin_link(base_url('admin/ressources/new'), 'Nouvelle ressource', 'a-btn-main'); ?>
<?= admin_head('Ressources', count($ressources) . ' au total, ' . (int) ($totalCommandes ?? 0) . ' obtenues par les utilisateurs', ($ressources ? admin_search('Rechercher une ressource') : '') . $new) ?>
<?php if (empty($ressources)): ?>
<?= admin_empty('Aucune ressource', 'Ajoutez un guide, un modèle ou une vidéo, gratuit ou premium.', $new) ?>
<?php else: ?>
<table class="a-table">
  <thead><tr><th>Ressource</th><th>Type</th><th>Prix</th><th class="num">Vues</th><th class="num">Téléch.</th><th class="num">Obtenues</th><th></th></tr></thead>
  <tbody data-rows>
  <?php foreach ($ressources as $r): $url = base_url('admin/ressources/' . $r['id']); $premium = ! empty($r['is_premium']); ?>
    <tr>
      <td class="a-main-cell"><a href="<?= $url ?>/edit"><?= esc($r['titre']) ?></a><?php if (empty($r['fichier_path']) && empty($r['video_url'])): ?><small>Ni fichier ni vidéo</small><?php endif; ?></td>
      <td data-label="Type"><?= esc(\App\Models\RessourceModel::TYPES[$r['type'] ?? ''] ?? ucfirst($r['type'] ?: '—')) ?></td>
      <td><?= $premium ? admin_badge('Premium, ' . admin_price($r['prix'], 'prix absent'), 'hot') : admin_badge('Gratuite', 'ok') ?></td>
      <td data-label="Vues" class="num"><?= (int) ($r['view_count'] ?? 0) ?></td>
      <td data-label="Téléchargements" class="num"><?= (int) ($r['download_count'] ?? 0) ?></td>
      <td data-label="Obtenues" class="num"><?= (int) ($r['commandes_count'] ?? 0) ?></td>
      <td><div class="a-row-actions"><?= admin_link($url . '/edit', 'Modifier') ?><?= admin_post($url . '/delete', 'Supprimer', 'Supprimer la ressource « ' . $r['titre'] . ' » ?') ?></div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
