<?php
/** @var string $currentUri */
$seg = service('uri')->getSegment(1);
$user = $user ?? [];
$displayName = trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? ''));
$initials = '';
if ($displayName !== '') {
  $parts = preg_split('/\s+/', trim($displayName));
  $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
}
$initials = $initials ?: 'U';
$localeUrl = current_url();
$isArabic = ($siteLocale ?? 'fr') === 'ar';
$brandHomeLabel = $isArabic ? 'ياسمين الغربي، الصفحة الرئيسية' : 'Yesmine Gharbi, accueil';
$languages = ['fr' => 'Français', 'en' => 'English', 'ar' => 'العربية'];
$currentLocale = isset($languages[$siteLocale ?? '']) ? $siteLocale : 'fr';
$navLinks = [
  ['formations',  'training',  ['formations']],
  ['ressources',  'resources', ['ressources', 'ressources-gratuites', 'ressources-premium']],
  ['cv-ats',      'cv',        ['cv-ats'], 'tool'],
  ['profil-carriere', 'career', ['profil-carriere'], 'tool'],
  ['guides',      'guides',    ['guides'], 'tool'],
  ['entreprises', 'companies', ['entreprises']],
  ['actualites',  'news',      ['actualites']],
  ['a-propos',    'about',     ['a-propos']],
];
$tools = array_filter($navLinks, static fn (array $link): bool => isset($link[3]));
$onTool = in_array($seg, array_column($tools, 0), true);
?>
<nav class="topbar" aria-label="Navigation principale">
  <a href="<?= site_url('/') ?>" class="nav-logo" aria-label="<?= esc($brandHomeLabel) ?>"><span class="nav-brand-name"><?= esc($isArabic ? 'ياسمين' : 'Yesmine') ?> <span><?= esc($isArabic ? 'الغربي' : 'Gharbi') ?></span></span></a>

  <ul class="topbar-links">
    <?php foreach ($navLinks as $i => [$path, $label, $segments]): ?>
    <?php if (isset($navLinks[$i][3])): if ($i !== array_key_first($tools)) { continue; } ?>
    <li><details class="topbar-drop topbar-tools" data-dropdown>
      <summary<?= $onTool ? ' class="active"' : '' ?>><?= esc(lang('Site.nav.tools')) ?> <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></summary>
      <ul class="topbar-panel">
        <?php foreach ($tools as [$toolPath, $toolLabel]): ?>
        <li><a href="<?= site_url($toolPath) ?>"<?= $seg === $toolPath ? ' aria-current="page"' : '' ?>><strong><?= esc(lang('Site.nav.' . $toolLabel)) ?></strong><span><?= esc(lang('Career.menu_' . $toolLabel)) ?></span></a></li>
        <?php endforeach; ?>
      </ul>
    </details></li>
    <?php continue; endif; ?>
    <li><a href="<?= site_url($path) ?>"<?= in_array($seg, $segments, true) ? ' class="active" aria-current="page"' : '' ?>><?= esc(lang('Site.nav.' . $label)) ?></a></li>
    <?php endforeach; ?>
  </ul>

  <div class="topbar-actions">
    <details class="topbar-drop topbar-search" data-dropdown>
      <summary aria-label="<?= esc(lang('Site.nav.search_site')) ?>"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></summary>
      <form action="<?= site_url('recherche') ?>" method="get" class="topbar-panel" role="search">
        <input id="nav-search" type="search" name="q" placeholder="<?= esc(lang('Site.nav.search')) ?>" aria-label="<?= esc(lang('Site.nav.search_site')) ?>" minlength="2" maxlength="100" required>
        <button type="submit" aria-label="<?= esc(lang('Site.nav.search_action')) ?>"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
      </form>
    </details>

    <details class="topbar-drop topbar-lang" data-dropdown>
      <summary aria-label="<?= esc(lang('Site.nav.choose_language')) ?>"><i class="fa-solid fa-globe" aria-hidden="true"></i> <span><?= esc(strtoupper($currentLocale)) ?></span> <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></summary>
      <ul class="topbar-panel">
        <?php foreach ($languages as $code => $label): ?>
        <li><a href="<?= esc($localeUrl . '?lang=' . $code) ?>" lang="<?= $code ?>" hreflang="<?= $code ?>"<?= $currentLocale === $code ? ' aria-current="true"' : '' ?>><?= esc($label) ?><?php if ($currentLocale === $code): ?> <i class="fa-solid fa-check" aria-hidden="true"></i><?php endif; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </details>

    <?php if (!empty($isLoggedIn)): ?>
      <div class="nav-account">
        <button type="button" id="userMenuBtn" class="nav-account-trigger" aria-expanded="false" aria-controls="userMenuPanel" aria-label="<?= esc($displayName ?: lang('Site.nav.account')) ?>">
          <span class="nav-avatar"><?= esc($initials) ?></span>
          <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
        </button>
        <div id="userMenuPanel" class="nav-account-menu" hidden>
          <span class="nav-account-heading"><?= esc($displayName ?: lang('Site.nav.my_space')) ?></span>
          <a href="<?= site_url('mon-compte') ?>"><i class="fa-regular fa-user" aria-hidden="true"></i> <?= esc(lang('Site.nav.profile')) ?></a>
          <a href="<?= site_url('mon-compte/commandes') ?>"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> <?= esc(lang('Site.nav.orders')) ?></a>
          <a href="<?= site_url('mon-compte/cv') ?>"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> <?= esc(lang('Site.nav.my_cvs')) ?></a>
          <a href="<?= site_url('mon-compte/profil-carriere') ?>"><i class="fa-regular fa-star" aria-hidden="true"></i> <?= esc(lang('Career.title')) ?></a>
          <a href="<?= site_url('deconnexion') ?>" class="nav-account-logout"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> <?= esc(lang('Site.nav.logout')) ?></a>
        </div>
      </div>
    <?php else: ?>
      <a href="<?= site_url('connexion') ?>" class="topbar-login"><?= esc(lang('Site.nav.login')) ?></a>
    <?php endif; ?>
    <a href="<?= site_url('contact') ?>" class="nav-cta"><?= esc(lang('Site.nav.contact')) ?></a>

    <button type="button" class="nav-burger" id="navBurger" aria-label="<?= esc(lang('Site.nav.open_menu')) ?>" aria-expanded="false" aria-controls="navMobile">
      <i class="fa-solid fa-bars" aria-hidden="true"></i>
    </button>
  </div>
</nav>

<div class="nav-mobile" id="navMobile" aria-hidden="true" inert>
  <button type="button" class="nav-mobile-backdrop" data-close-mobile aria-label="Fermer le menu"></button>
  <div class="nav-mobile-panel" role="dialog" aria-modal="true" aria-label="Navigation principale">
    <div class="nav-mobile-head">
      <a href="<?= site_url('/') ?>" class="nav-logo" aria-label="<?= esc($brandHomeLabel) ?>"><span class="nav-brand-name"><?= esc($isArabic ? 'ياسمين' : 'Yesmine') ?> <span><?= esc($isArabic ? 'الغربي' : 'Gharbi') ?></span></span></a>
      <button type="button" class="nav-mobile-close" data-close-mobile aria-label="<?= esc(lang('Site.nav.close')) ?>"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    </div>
    <span class="nav-mobile-label"><?= esc(lang('Site.nav.explore')) ?></span>
    <form action="<?= site_url('recherche') ?>" method="get" class="nav-mobile-search" role="search">
      <label class="sr-only" for="mobile-search"><?= esc(lang('Site.nav.search_site')) ?></label>
      <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
      <input id="mobile-search" type="search" name="q" placeholder="<?= esc(lang('Site.nav.search')) ?>" minlength="2" maxlength="100" required>
      <button type="submit" aria-label="<?= esc(lang('Site.nav.search_action')) ?>"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
    </form>
    <?php foreach ($navLinks as [$path, $label, $segments]): ?>
    <a href="<?= site_url($path) ?>"<?= in_array($seg, $segments, true) ? ' class="active" aria-current="page"' : '' ?>><?= esc(lang('Site.nav.' . $label)) ?></a>
    <?php endforeach; ?>
    <div class="nav-mobile-actions">
      <a href="<?= site_url('contact') ?>" class="nav-cta"><i class="fa-regular fa-paper-plane" aria-hidden="true"></i> <?= esc(lang('Site.nav.contact')) ?></a>
      <?php if (!empty($isLoggedIn)): ?>
        <a href="<?= site_url('mon-compte') ?>" class="nav-mobile-account"><span class="nav-avatar"><?= esc($initials) ?></span><?= esc($displayName ?: lang('Site.nav.account')) ?></a>
        <a href="<?= site_url('mon-compte/commandes') ?>" class="nav-mobile-sub"><?= esc(lang('Site.nav.orders')) ?></a>
        <a href="<?= site_url('mon-compte/cv') ?>" class="nav-mobile-sub"><?= esc(lang('Site.nav.my_cvs')) ?></a>
        <a href="<?= site_url('mon-compte/profil-carriere') ?>" class="nav-mobile-sub"><?= esc(lang('Career.title')) ?></a>
        <a href="<?= site_url('deconnexion') ?>" class="nav-mobile-sub nav-account-logout"><?= esc(lang('Site.nav.logout')) ?></a>
      <?php else: ?>
        <a href="<?= site_url('connexion') ?>" class="nav-login"><?= esc(lang('Site.nav.login_register')) ?></a>
      <?php endif; ?>
    </div>
  </div>
</div>
