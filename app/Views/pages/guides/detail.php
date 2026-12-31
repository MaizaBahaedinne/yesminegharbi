<?php $attributes = 'lang="' . esc($guide['langue']) . '" dir="' . ($guide['langue'] === 'ar' ? 'rtl' : 'ltr') . '"'; ?>
<article>
  <header class="p-head">
    <div class="v-in">
      <nav class="p-crumbs"><a href="<?= site_url('guides') ?>"><?= esc(lang('Guides.name')) ?></a> / <a href="<?= site_url('guides') . '#' . esc($guide['parcours']) ?>"><?= esc(lang('Guides.' . $guide['parcours'])) ?></a></nav>
      <?php if ($guide['statut'] !== 'publie'): ?><p class="g-draft">Brouillon : seule l’équipe connectée à l’admin voit cette page.</p><?php endif; ?>
      <div <?= $attributes ?>>
        <h1><?= preg_replace('/(?<=«) | (?=[:;?!»])/u', "\u{A0}", esc($guide['titre'])) ?></h1>
        <?php if ($guide['resume']): ?><p class="v-lead"><?= esc($guide['resume']) ?></p><?php endif; ?>
      </div>
    </div>
  </header>

  <div class="g-index">
    <div class="v-in g-page" <?= $attributes ?>>
      <?php if (count($toc) > 1): ?>
      <nav class="g-toc" aria-labelledby="g-toc-title">
        <strong id="g-toc-title" lang="<?= esc($siteLocale) ?>"><?= esc(lang('Guides.contents')) ?></strong>
        <ul>
          <?php foreach ($toc as $id => $title): ?><li><a href="#<?= $id ?>"><?= esc($title) ?></a></li><?php endforeach; ?>
        </ul>
      </nav>
      <?php endif; ?>
      <div class="p-prose g-prose"><?= $html ?></div>
    </div>
  </div>
</article>

<?php if ($others !== []): ?>
<section class="v-section v-tint g-more">
  <div class="v-in">
    <h2><?= esc(lang('Guides.more')) ?></h2>
    <?= view('partials/guide-list', ['guides' => $others]) ?>
    <a href="<?= site_url('guides') ?>" class="btn-secondary"><?= esc(lang('Guides.all')) ?></a>
  </div>
</section>
<?php endif; ?>
<script src="<?= base_url('assets/js/guides.js?v=' . @filemtime(FCPATH . 'assets/js/guides.js')) ?>" defer></script>
