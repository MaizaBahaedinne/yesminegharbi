<?php $new = admin_link(base_url('admin/news/new'), 'Nouvel article', 'a-btn-main'); ?>
<?= admin_head('Actualités', '', ($articles ? admin_search('Rechercher un article') : '') . $new) ?>
<?php if (empty($articles)): ?>
<?= admin_empty('Aucun article', 'Un article peut rester en brouillon jusqu’à ce que vous le publiiez.', $new) ?>
<?php else: ?>
<table class="a-table">
  <thead><tr><th>Article</th><th>Statut</th><th>Publié le</th><th class="num">Vidéos</th><th></th></tr></thead>
  <tbody data-rows>
  <?php foreach ($articles as $a):
    $url    = base_url('admin/news/' . $a['id']);
    $slug   = \App\Models\NewsArticleModel::routeSlug($a['slug']);
    $online = $a['statut'] === 'publie';
  ?>
    <tr>
      <td class="a-main-cell"><div class="a-media">
        <img src="<?= base_url(esc($a['thumbnail'] ?: 'assets/img/yesmine-hero.png')) ?>" alt="" loading="lazy">
        <div><a href="<?= $url ?>/edit"><?= esc($a['titre']) ?></a></div>
      </div></td>
      <td><?= $online ? admin_badge('Publié', 'ok') : admin_badge('Brouillon') ?></td>
      <td data-label="Publié le"><?= admin_date($a['published_at'] ?? null) ?></td>
      <td data-label="Vidéos" class="num"><?= count(\App\Models\NewsArticleModel::videoUrlsFromStored($a['video_urls'] ?? '')) ?></td>
      <td><div class="a-row-actions">
        <?= $online && strtotime((string) $a['published_at']) <= time() ? admin_link(site_url('actualites/' . $slug), 'Voir', 'a-btn-quiet', true) : '' ?>
        <?= admin_link($url . '/edit', 'Modifier') ?>
        <?= admin_post($url . '/delete', 'Supprimer', 'Supprimer l’article « ' . $a['titre'] . ' » ?') ?>
      </div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
