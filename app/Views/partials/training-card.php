<?php
/** Carte formation (accueil et catalogue). Attend $f, et $tags (facultatif). */
$price = (float) $f['prix'] > 0 ? number_format((float) $f['prix'], 0, ',', ' ') . ' TND' : lang('Site.home.free');
?>
<a href="<?= site_url('formations/' . $f['slug']) ?>" class="v-training">
  <?= view('partials/training-cover', ['f' => $f]) ?>
  <div class="v-training-body">
    <?php if (! empty($tags)): ?><span class="p-kind"><?= esc(implode(' · ', $tags)) ?></span><?php endif; ?>
    <h3><?= esc($f['titre']) ?></h3>
    <p><?= esc($f['description_courte']) ?></p>
    <div class="v-meta">
      <span><?= (int) $f['modules_count'] > 1 ? (int) $f['modules_count'] . ' ' . esc(lang('Site.vitrine.modules')) : esc($f['heures']) ?></span>
      <strong><?= esc($f['statut'] === 'disponible' ? $price : lang('Site.home.coming_soon')) ?></strong>
    </div>
  </div>
</a>
