<?php
$total  = array_sum(array_map('count', $results));
$groups = [
    'formations' => ['Formations', static fn (array $i): string => site_url('formations/' . $i['slug']), 'description_courte'],
    'guides'     => ['Guides pratiques', static fn (array $i): string => site_url('guides/' . $i['slug']), 'resume'],
    'ressources' => ['Ressources', static fn (array $i): string => site_url('ressources/' . $i['slug']), 'description_courte'],
    'articles'   => ['Actualités', static fn (array $i): string => site_url('actualites/' . \App\Models\NewsArticleModel::routeSlug($i['slug'])), 'extrait'],
];
?>
<section class="p-head">
  <div class="v-in">
    <h1>Que <em>cherchez-vous ?</em></h1>
    <form action="<?= site_url('recherche') ?>" method="get" class="v-form p-search" role="search">
      <input type="search" name="q" value="<?= esc($query) ?>" placeholder="CV, recrutement, LinkedIn…" aria-label="Votre recherche" minlength="2" maxlength="100" required<?= $hasSearched ? '' : ' autofocus' ?>>
      <button type="submit" class="btn-primary">Rechercher</button>
    </form>
  </div>
</section>

<section class="v-section">
  <div class="v-in">
    <?php if (! $hasSearched || mb_strlen($query) < 2): ?>
    <p>Saisissez au moins deux caractères pour trouver une formation, un guide, une ressource ou un article.</p>
    <?php elseif ($total === 0): ?>
    <div class="p-empty">
      <h2>Aucun résultat pour « <?= esc($query) ?> »</h2>
      <p>Essayez un autre mot-clé, par exemple « CV », « carrière » ou « recrutement ».</p>
    </div>
    <?php else: ?>
    <p role="status"><?= $total ?> résultat<?= $total > 1 ? 's' : '' ?> pour « <?= esc($query) ?> »</p>
    <?php foreach ($groups as $key => [$label, $url, $field]): if (empty($results[$key])) continue; ?>
    <div class="p-results">
      <h2><?= esc($label) ?></h2>
      <ul>
        <?php foreach ($results[$key] as $item): $copy = trim(strip_tags((string) ($item[$field] ?? ''))); ?>
        <li><a href="<?= esc($url($item)) ?>">
          <strong><?= esc($item['titre']) ?></strong>
          <?php if ($copy !== ''): ?><span><?= esc(mb_strlen($copy) > 190 ? mb_substr($copy, 0, 190) . '…' : $copy) ?></span><?php endif; ?>
        </a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>
