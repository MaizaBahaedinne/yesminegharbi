<?php
$asset = static fn (string $path): string => base_url($path) . '?v=' . (is_file(FCPATH . $path) ? filemtime(FCPATH . $path) : 0);
$path  = trim(uri_string(), '/');
$adminName = (string) env('admin.name', 'Yesmine Gharbi');
$initials  = mb_strtoupper(implode('', array_map(static fn ($w) => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', trim($adminName)), 0, 2))));
$badges = ['admin/messages' => (int) $unread, 'admin/validations' => (int) $toReview];
$news   = array_sum($badges);
$groups = [
    ''         => [['admin', 'Tableau de bord', 'home']],
    'Contenu'  => [
        ['admin/about', 'Page À propos', 'user'],
        ['admin/formations', 'Formations', 'cap'],
        ['admin/ressources', 'Ressources', 'file'],
        ['admin/guides', 'Guides', 'route'],
        ['admin/news', 'Actualités', 'book'],
        ['admin/partners', 'Partenaires', 'building'],
        ['admin/testimonials', 'Témoignages', 'quote'],
    ],
    'Audience' => [
        ['admin/validations', 'Validations', 'check'],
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
  <link rel="icon" href="<?= base_url('assets/brand/favicon.svg') ?>" type="image/svg+xml">
  <script>try { if (localStorage.getItem('adminMenu') === 'off') document.documentElement.classList.add('menu-off'); } catch (e) {}</script>
  <script src="<?= $asset('assets/js/admin.js') ?>" defer></script>
</head>
<body>
<a class="a-skip" href="#contenu">Aller au contenu</a>

<header class="a-bar">
  <button type="button" class="a-icon-btn" id="menuToggle" aria-expanded="true" aria-controls="menu" aria-label="Afficher ou masquer le menu"><?= admin_icon('menu') ?></button>
  <a class="a-bar-name" href="<?= base_url('admin') ?>">Yesmine Gharbi</a>

  <details class="a-drop">
    <summary class="a-icon-btn" aria-label="Notifications<?= $news ? ', ' . $news . ' à voir' : '' ?>"><?= admin_icon('bell') ?><?php if ($news): ?><b><?= $news > 99 ? '99+' : $news ?></b><?php endif; ?></summary>
    <div class="a-drop-panel is-wide">
      <h2>Notifications</h2>
      <?php if ($reviewNotes): ?>
      <ul class="a-feed">
        <?php foreach ($reviewNotes as $n): ?>
        <li><a href="<?= base_url('admin/validations/' . $n['id']) ?>"><strong><?= esc($n['name']) ?></strong><time><?= admin_date($n['updated_at'], 'd/m') ?></time><span><?= $n['kind'] === 'cv' ? 'CV adapté à valider' : 'Profil Carrière à valider' ?></span></a></li>
        <?php endforeach; ?>
      </ul>
      <a class="a-drop-all" href="<?= base_url('admin/validations') ?>">Voir toutes les validations</a>
      <?php endif; ?>
      <?php if (empty($notifications)): ?>
      <p class="a-none">Aucun nouveau message.</p>
      <?php else: ?>
      <ul class="a-feed">
        <?php foreach ($notifications as $n): ?>
        <li><a href="<?= base_url('admin/messages') ?>#message-<?= (int) $n['id'] ?>"><strong><?= esc($n['nom']) ?></strong><time><?= admin_date($n['created_at'], 'd/m') ?></time><span><?= esc(mb_strimwidth((string) $n['message'], 0, 80, '…')) ?></span></a></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <a class="a-drop-all" href="<?= base_url('admin/messages') ?>">Voir tous les messages</a>
    </div>
  </details>

  <details class="a-drop">
    <summary class="a-user"><span class="a-avatar" aria-hidden="true"><?= esc($initials) ?></span><span class="a-user-name"><?= esc($adminName) ?></span></summary>
    <div class="a-drop-panel">
      <p class="a-drop-id"><strong><?= esc($adminName) ?></strong><?= esc(session()->get('admin_email') ?? '') ?></p>
      <a href="<?= base_url('/') ?>" target="_blank" rel="noopener">Voir le site</a>
      <a href="<?= base_url('admin/parametres') ?>">Réseaux et contact</a>
      <a href="<?= base_url('admin/logout') ?>">Se déconnecter</a>
    </div>
  </details>
</header>

<aside class="a-side" id="menu">
  <a class="a-logo" href="<?= base_url('admin') ?>"><?= view('partials/logo-mark') ?><b>Yesmine Gharbi <span>Administration</span></b></a>
  <nav aria-label="Administration">
    <?php foreach ($groups as $label => $links): ?>
    <?php if ($label !== ''): ?><h2><?= $label ?></h2><?php endif; ?>
    <?php foreach ($links as [$url, $name, $icon]):
      $active = $path === $url || ($url !== 'admin' && str_starts_with($path, $url . '/'));
    ?>
    <a href="<?= base_url($url) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= admin_icon($icon) ?><span><?= $name ?></span><?php if (! empty($badges[$url])): ?><b aria-label="<?= $badges[$url] ?> à voir"><?= $badges[$url] ?></b><?php endif; ?></a>
    <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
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
