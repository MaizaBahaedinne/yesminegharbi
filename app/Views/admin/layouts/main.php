<?php
$asset = static fn (string $path): string => base_url($path) . '?v=' . (is_file(FCPATH . $path) ? filemtime(FCPATH . $path) : 0);
$path  = trim(uri_string(), '/');
$groups = [
    ''         => [['admin', 'Tableau de bord', 'home']],
    'Contenu'  => [
        ['admin/formations', 'Formations', 'cap'],
        ['admin/ressources', 'Ressources', 'file'],
        ['admin/news', 'Actualités', 'book'],
        ['admin/partners', 'Partenaires', 'building'],
        ['admin/testimonials', 'Témoignages', 'quote'],
    ],
    'Audience' => [
        ['admin/messages', 'Messages', 'chat'],
        ['admin/newsletter', 'Newsletter', 'mail'],
        ['admin/users', 'Utilisateurs', 'users'],
    ],
    'Réglages' => [
        ['admin/parametres', 'Réseaux et contact', 'gear'],
        ['admin/socials', 'Clés d’API', 'link'],
    ],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title><?= esc($title ?? 'Admin') ?> — Admin Yesmine Gharbi</title>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $asset('assets/css/admin.css') ?>">
  <link rel="icon" href="<?= base_url('assets/images/favicon.svg') ?>" type="image/svg+xml">
  <script src="<?= $asset('assets/js/admin.js') ?>" defer></script>
</head>
<body>
<a class="a-skip" href="#contenu">Aller au contenu</a>

<div class="a-bar">
  <button type="button" id="menuToggle" aria-expanded="false" aria-controls="menu" aria-label="Menu"><?= admin_icon('menu') ?></button>
  <a href="<?= base_url('admin') ?>">Yesmine Gharbi</a>
</div>

<aside class="a-side" id="menu">
  <a class="a-logo" href="<?= base_url('admin') ?>">Yesmine Gharbi <span>Administration</span></a>
  <nav aria-label="Administration">
    <?php foreach ($groups as $label => $links): ?>
    <?php if ($label !== ''): ?><h2><?= $label ?></h2><?php endif; ?>
    <?php foreach ($links as [$url, $name, $icon]):
      $active = $path === $url || ($url !== 'admin' && str_starts_with($path, $url . '/'));
    ?>
    <a href="<?= base_url($url) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= admin_icon($icon) ?><span><?= $name ?></span><?php if ($url === 'admin/messages' && ! empty($unread)): ?><b aria-label="<?= (int) $unread ?> non lus"><?= (int) $unread ?></b><?php endif; ?></a>
    <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
  <div class="a-side-foot">
    <a href="<?= base_url('/') ?>" target="_blank" rel="noopener">Voir le site</a>
    <a href="<?= base_url('admin/logout') ?>">Se déconnecter</a>
    <small><?= esc(session()->get('admin_email') ?? '') ?></small>
  </div>
</aside>
<div class="a-veil" id="menuVeil" hidden></div>

<main class="a-main" id="contenu">
  <?php foreach (['success', 'error'] as $kind): if (session()->getFlashdata($kind)): ?>
  <div class="a-alert is-<?= $kind ?>" role="<?= $kind === 'error' ? 'alert' : 'status' ?>"><?= esc(session()->getFlashdata($kind)) ?></div>
  <?php endif; endforeach; ?>
  <?= $content ?>
</main>
</body>
</html>
