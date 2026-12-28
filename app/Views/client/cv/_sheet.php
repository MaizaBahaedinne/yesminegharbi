<?php
use App\Models\CvModel;

/** Contenu d'un CV, commun à l'aperçu en direct et à l'impression. Attend $cv[data, langue]. */
$d = $cv['data'];
$p = $d['personal'];
$lang = $cv['langue'];
$L = CvModel::LABELS[$lang] ?? CvModel::LABELS['fr'];
$contact = array_filter([$p['email'], $p['phone'], $p['city'], $p['linkedin'], $p['website']]);
?>
<div class="page" lang="<?= esc($lang) ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>">
    <h1><?= esc($p['full_name']) ?></h1>
    <?php if ($p['headline'] !== ''): ?><div class="headline"><?= esc($p['headline']) ?></div><?php endif; ?>
    <?php if ($contact): ?><div class="contact"><?= esc(implode(' | ', $contact)) ?></div><?php endif; ?>

    <?php if ($d['summary'] !== ''): ?>
      <h2><?= esc($L['summary']) ?></h2>
      <p><?= nl2br(esc($d['summary'])) ?></p>
    <?php endif; ?>

    <?php if ($d['experiences']): ?>
      <h2><?= esc($L['experience']) ?></h2>
      <?php foreach ($d['experiences'] as $e): ?>
        <div class="item">
          <div class="item-title"><?= esc(trim($e['title'] . ' — ' . $e['company'], ' —')) ?></div>
          <?php $meta = implode(' | ', array_filter([CvModel::period($e, $lang), $e['city']])); ?>
          <?php if ($meta !== ''): ?><div class="meta"><?= esc($meta) ?></div><?php endif; ?>
          <?php if ($e['bullets']): ?>
            <ul><?php foreach ($e['bullets'] as $b): ?><li><?= esc($b) ?></li><?php endforeach; ?></ul>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($d['education']): ?>
      <h2><?= esc($L['education']) ?></h2>
      <?php foreach ($d['education'] as $e): ?>
        <div class="item">
          <div class="item-title"><?= esc(trim($e['degree'] . ' — ' . $e['school'], ' —')) ?></div>
          <?php $meta = implode(' | ', array_filter([CvModel::period($e, $lang), $e['city']])); ?>
          <?php if ($meta !== ''): ?><div class="meta"><?= esc($meta) ?></div><?php endif; ?>
          <?php if ($e['details'] !== ''): ?><p><?= esc($e['details']) ?></p><?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($d['skills']): ?>
      <h2><?= esc($L['skills']) ?></h2>
      <p><?= esc(implode(', ', $d['skills'])) ?></p>
    <?php endif; ?>

    <?php if ($d['languages']): ?>
      <h2><?= esc($L['languages']) ?></h2>
      <?php foreach ($d['languages'] as $l): ?>
        <p><?= esc($l['name'] . ($l['level'] !== '' ? ' : ' . $l['level'] : '')) ?></p>
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($d['certifications']): ?>
      <h2><?= esc($L['certifications']) ?></h2>
      <?php foreach ($d['certifications'] as $c): ?>
        <p><?= esc(implode(' — ', array_filter([$c['name'], $c['org'], $c['year']]))) ?></p>
      <?php endforeach; ?>
    <?php endif; ?>
</div>
