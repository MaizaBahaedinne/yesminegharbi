<?php
/** Logo d'une entité du parcours. Attend $logo (clé du logo, vide pour les initiales) et $org. */
$file  = \App\Libraries\AboutPage::logo($logo);
$style = $file !== null && str_starts_with($file, 'uploads/') ? '' : ' a-entity-' . $logo;
?>
<span class="a-entity<?= esc($style) ?>" aria-hidden="true"><?php if ($logo === 'yg'): ?><?= view('partials/logo-mark') ?><?php elseif ($file): ?><img src="<?= base_url($file) ?>" alt="" loading="lazy"><?php elseif ($logo === 'dima-labess'): ?><?= view('partials/icon', ['name' => 'video']) ?><?php else: ?><b dir="ltr"><?= esc(mb_strtoupper(mb_substr($org, 0, 1)) . (preg_match('/\s(\p{L})/u', $org, $m) ? mb_strtoupper($m[1]) : '')) ?></b><?php endif; ?></span>
