<?php
/** Réseaux renseignés dans les réglages, avec leur nombre d'abonnés. Attend $settings. */
$networks = ['instagram' => 'Instagram', 'tiktok' => 'TikTok', 'linkedin' => 'LinkedIn', 'facebook' => 'Facebook'];
$icons    = ['linkedin' => 'linkedin-in', 'facebook' => 'facebook-f'];
?>
<ul class="p-social">
  <?php foreach ($networks as $key => $label): if (empty($settings[$key . '_url'])) continue; ?>
  <li><a href="<?= esc($settings[$key . '_url']) ?>" target="_blank" rel="noopener" aria-label="<?= esc(trim($label . ' ' . ($settings[$key . '_followers'] ?? ''))) ?>"><i class="fa-brands fa-<?= $icons[$key] ?? $key ?>" aria-hidden="true"></i><?php if (! empty($settings[$key . '_followers'])): ?> <strong dir="ltr"><?= esc($settings[$key . '_followers']) ?></strong><?php endif; ?></a></li>
  <?php endforeach; ?>
</ul>
