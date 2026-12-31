<?php helper('url'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Page introuvable — Yesmine Gharbi</title>
  <link rel="icon" href="<?= base_url('assets/brand/favicon.svg') ?>" type="image/svg+xml">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/vitrine.css') ?>">
</head>
<body>
<main class="p-head p-form-page p-404">
  <div class="v-in">
    <a href="<?= site_url('/') ?>" class="nav-logo"><?= view('partials/logo-mark') ?>Yesmine Gharbi</a>
    <h1>Cette page <em>n’existe pas</em></h1>
    <p class="v-lead">Le lien est peut-être ancien, ou l’adresse contient une erreur.</p>
    <?php if (ENVIRONMENT !== 'production'): ?><p class="p-note"><?= nl2br(esc($message)) ?></p><?php endif; ?>
    <div class="p-buttons">
      <a href="<?= site_url('/') ?>" class="btn-primary">Retour à l’accueil</a>
      <a href="<?= site_url('ressources') ?>" class="btn-secondary">Voir les ressources</a>
      <a href="<?= site_url('recherche') ?>" class="btn-secondary">Rechercher</a>
    </div>
  </div>
</main>
</body>
</html>
