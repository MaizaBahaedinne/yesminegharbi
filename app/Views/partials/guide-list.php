<?php /** Liste de guides. Attend $guides ; la langue est signalée quand elle diffère de celle du site. */ ?>
<ul class="g-list">
  <?php foreach ($guides as $g): ?>
  <li><a href="<?= site_url('guides/' . $g['slug']) ?>" lang="<?= esc($g['langue']) ?>" dir="<?= $g['langue'] === 'ar' ? 'rtl' : 'ltr' ?>">
    <strong><?= esc($g['titre']) ?></strong>
    <?php if ($g['resume']): ?><span><?= esc($g['resume']) ?></span><?php endif; ?>
    <?php if ($g['langue'] !== service('request')->getLocale()): ?><small lang="<?= esc(service('request')->getLocale()) ?>"><?= esc(lang('Guides.in_' . $g['langue'])) ?></small><?php endif; ?>
  </a></li>
  <?php endforeach; ?>
</ul>
