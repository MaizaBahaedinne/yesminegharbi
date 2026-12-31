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
// Un groupe a des liens ; une entrée simple mène à une page. [chemin, libellé, segments d'URL, description]
$menu = [
  ['label' => lang('Site.nav.tools'), 'links' => [
    ['cv-ats', lang('Site.nav.cv'), ['cv-ats'], lang('Career.menu_cv')],
    ['profil-carriere', lang('Site.nav.career'), ['profil-carriere'], lang('Career.menu_career')],
    ['guides', lang('Site.nav.guides'), ['guides'], lang('Career.menu_guides')],
  ]],
  ['label' => lang('Site.nav.learn'), 'links' => [
    ['ressources', lang('Site.nav.resources'), ['ressources', 'ressources-gratuites', 'ressources-premium'], lang('Site.nav.about_resources')],
    ['formations', lang('Site.nav.training'), ['formations'], lang('Site.nav.about_training')],
    ['actualites', lang('Site.nav.news'), ['actualites'], lang('Site.nav.about_news')],
  ]],
  ['entreprises', lang('Site.nav.companies'), ['entreprises']],
  ['a-propos', lang('Site.nav.about'), ['a-propos']],
];
?>
<nav class="topbar" aria-label="Navigation principale">
  <a href="<?= site_url('/') ?>" class="nav-logo" aria-label="<?= esc($brandHomeLabel) ?>"><?= view('partials/logo-mark') ?><span class="nav-brand-name"><?= esc($isArabic ? 'ياسمين' : 'Yesmine') ?> <span><?= esc($isArabic ? 'الغربي' : 'Gharbi') ?></span></span></a>

  <ul class="topbar-links">
    <?php foreach ($menu as $item): ?>
    <?php if (isset($item['links'])): ?>
    <li><details class="topbar-drop topbar-tools" data-dropdown>
      <summary<?= in_array($seg, array_merge(...array_column($item['links'], 2)), true) ? ' class="active"' : '' ?>><?= esc($item['label']) ?> <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></summary>
      <ul class="topbar-panel">
        <?php foreach ($item['links'] as [$path, $label, $segments, $about]): ?>
        <li><a href="<?= site_url($path) ?>"<?= in_array($seg, $segments, true) ? ' aria-current="page"' : '' ?>><strong><?= esc($label) ?></strong><span><?= esc($about) ?></span></a></li>
        <?php endforeach; ?>
      </ul>
    </details></li>
    <?php else: [$path, $label, $segments] = $item; ?>
    <li><a href="<?= site_url($path) ?>"<?= in_array($seg, $segments, true) ? ' class="active" aria-current="page"' : '' ?>><?= esc($label) ?></a></li>
    <?php endif; ?>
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
      <a href="<?= site_url('/') ?>" class="nav-logo" aria-label="<?= esc($brandHomeLabel) ?>"><?= view('partials/logo-mark') ?><span class="nav-brand-name"><?= esc($isArabic ? 'ياسمين' : 'Yesmine') ?> <span><?= esc($isArabic ? 'الغربي' : 'Gharbi') ?></span></span></a>
      <button type="button" class="nav-mobile-close" data-close-mobile aria-label="<?= esc(lang('Site.nav.close')) ?>"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    </div>
    <form action="<?= site_url('recherche') ?>" method="get" class="nav-mobile-search" role="search">
      <label class="sr-only" for="mobile-search"><?= esc(lang('Site.nav.search_site')) ?></label>
      <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
      <input id="mobile-search" type="search" name="q" placeholder="<?= esc(lang('Site.nav.search')) ?>" minlength="2" maxlength="100" required>
      <button type="submit" aria-label="<?= esc(lang('Site.nav.search_action')) ?>"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
    </form>
    <?php foreach ($menu as $item): ?>
    <?php if (isset($item['links'])): ?><span class="nav-mobile-group"><?= esc($item['label']) ?></span><?php endif; ?>
    <?php foreach ($item['links'] ?? [$item] as $link): [$path, $label, $segments] = $link; ?>
    <a href="<?= site_url($path) ?>" class="<?= isset($item['links']) ? 'is-in-group' : '' ?><?= in_array($seg, $segments, true) ? ' active" aria-current="page' : '' ?>"><?= esc($label) ?></a>
    <?php endforeach; ?>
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
