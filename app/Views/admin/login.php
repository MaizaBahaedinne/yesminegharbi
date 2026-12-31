<?php $css = 'assets/css/admin.css'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>Administration — Yesmine Gharbi</title>
  <link rel="icon" href="<?= base_url('assets/brand/favicon.svg') ?>" type="image/svg+xml">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url($css) . '?v=' . (is_file(FCPATH . $css) ? filemtime(FCPATH . $css) : 0) ?>">
</head>
<body class="a-login">
<main>
  <a class="a-logo" href="<?= base_url('/') ?>"><?= view('partials/logo-mark') ?><b>Yesmine Gharbi <span>Administration</span></b></a>
  <h1>Connexion</h1>
  <?php if (session()->getFlashdata('error')): ?>
  <div class="a-alert is-error" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif; ?>
  <form action="<?= base_url('admin/login') ?>" method="post">
    <?= csrf_field() ?>
    <?= admin_field('email', 'Email', old('email', '', false), ['type' => 'email', 'required' => true, 'autocomplete' => 'username']) ?>
    <?= admin_field('password', 'Mot de passe', '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
    <button type="submit" class="a-btn a-btn-main">Se connecter</button>
  </form>
</main>
</body>
</html>
