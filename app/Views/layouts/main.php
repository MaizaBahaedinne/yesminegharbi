<!DOCTYPE html>
<html lang="<?= esc($siteLocale ?? 'fr') ?>" dir="<?= ($siteLocale ?? 'fr') === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
  <?php
    $cssPath = FCPATH . 'assets/css/app.css';
    $jsPath  = FCPATH . 'assets/js/app.js';
    $vitrinePath = FCPATH . 'assets/css/vitrine.css';
    $vitrineVer  = is_file($vitrinePath) ? filemtime($vitrinePath) : time();
    $cssVer  = is_file($cssPath) ? filemtime($cssPath) : time();
    $jsVer   = is_file($jsPath) ? filemtime($jsPath) : time();
    $motionCss = 'assets/css/motion.css?v=' . @filemtime(FCPATH . 'assets/css/motion.css');
    $motionJs  = 'assets/js/motion.js?v=' . @filemtime(FCPATH . 'assets/js/motion.js');
    // L'espace client (éditeur de CV, questionnaire) reste calme.
    $siteMotion = service('uri')->getSegment(1) !== 'mon-compte';
  ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= esc($page_description ?? '') ?>">
  <?= csrf_meta('csrfMeta') ?>

  <meta name="robots" content="index, follow">
  <meta property="og:title"       content="<?= esc($page_title ?? 'Yesmine Gharbi') ?>">
  <meta property="og:description" content="<?= esc($page_description ?? '') ?>">
  <meta property="og:type"        content="website">
  <meta property="og:image"       content="<?= esc($og_image ?? base_url('assets/img/yesmine-hero.png')) ?>">
  <title><?= esc($page_title ?? 'Yesmine Gharbi') ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <?php if (($siteLocale ?? 'fr') === 'ar' || ! empty($arabicFont)): ?>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
  <?php endif; ?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css?v=' . $cssVer) ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/vitrine.css?v=' . $vitrineVer) ?>">
  <link rel="stylesheet" href="<?= base_url($motionCss) ?>">
  <link rel="icon" href="<?= base_url('assets/brand/favicon.svg') ?>" type="image/svg+xml">
  <link rel="apple-touch-icon" href="<?= base_url('assets/brand/apple-touch-icon.png') ?>">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body<?= $siteMotion ? ' class="site-motion"' : '' ?>>

<?= $this->include('partials/navbar') ?>

<main id="main">
  <?= $content ?>
</main>

<?= $this->include('partials/footer') ?>

<script>const BASE_URL = '<?= site_url('/') ?>';</script>
<script src="<?= base_url('assets/js/app.js?v=' . $jsVer) ?>" defer></script>
<?php if ($siteMotion): ?><script src="<?= base_url($motionJs) ?>" defer></script><?php endif; ?>

</body>
</html>
