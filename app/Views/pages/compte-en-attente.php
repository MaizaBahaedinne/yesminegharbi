<section class="p-head p-form-page">
  <div class="v-in p-form-grid">
    <div class="p-form-intro">
      <h1>Vérifiez <em>votre compte</em></h1>
      <p class="v-lead">Votre compte existe, il reste à confirmer votre adresse email pour accéder à votre espace.</p>
    </div>
    <div class="p-form-card">
      <?php if (! empty($email)): ?><p class="p-note">Adresse utilisée : <strong><?= esc($email) ?></strong></p><?php endif; ?>
      <ol class="p-list">
        <li>Ouvrez votre boîte mail et récupérez votre code à 6 chiffres.</li>
        <li>Entrez ce code sur la page de vérification.</li>
        <li>Créez votre mot de passe pour activer le compte.</li>
      </ol>
      <a href="<?= base_url('verification-compte?email=' . rawurlencode($email ?? '')) ?>" class="btn-primary p-wide">Saisir mon code</a>
      <p class="p-note"><a href="<?= base_url('connexion') ?>">Retour à la connexion</a></p>
    </div>
  </div>
</section>
