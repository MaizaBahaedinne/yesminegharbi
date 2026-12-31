<?php
/** Logo d'une entité du parcours. Attend $logo (nom de fichier sans extension) et $org. */
$file = glob(FCPATH . 'assets/img/entites/' . $logo . '.{svg,png,jpg,webp}', GLOB_BRACE)[0] ?? null;
?>
<span class="a-entity a-entity-<?= esc($logo) ?>" aria-hidden="true"><?php if ($logo === 'yg'): ?><?= view('partials/logo-mark') ?><?php elseif ($file): ?><img src="<?= base_url('assets/img/entites/' . basename($file)) ?>" alt="" loading="lazy"><?php elseif ($logo === 'dima-labess'): ?><?= view('partials/icon', ['name' => 'video']) ?><?php else: ?><b dir="ltr"><?= esc(mb_strtoupper(mb_substr($org, 0, 1)) . (preg_match('/\s(\p{L})/u', $org, $m) ? mb_strtoupper($m[1]) : '')) ?></b><?php endif; ?></span>
