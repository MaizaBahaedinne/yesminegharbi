<section class="p-head p-form-page">
  <div class="v-in p-form-grid">
    <div class="p-form-intro">
      <h1>Nouveau <em>mot de passe</em></h1>
      <p class="v-lead">Choisissez un nouveau mot de passe pour votre compte.</p>
    </div>
    <div class="p-form-card">
      <?= view('partials/flash') ?>
      <form action="<?= base_url('reinitialiser-mot-de-passe/' . (int) ($userId ?? 0) . '/' . esc($token ?? '', 'url')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="password">Mot de passe</label>
          <input type="password" id="password" name="password" class="form-input" required minlength="8" autocomplete="new-password" aria-describedby="password_help">
          <small id="password_help">Au moins 8 caractères</small>
        </div>
        <div class="form-group">
          <label for="password_confirm">Confirmer le mot de passe</label>
          <input type="password" id="password_confirm" name="password_confirm" class="form-input" required minlength="8" autocomplete="new-password">
        </div>
        <button type="submit" class="btn-primary p-wide">Enregistrer le mot de passe</button>
      </form>
      <p class="p-note"><a href="<?= base_url('connexion') ?>">Retour à la connexion</a></p>
    </div>
  </div>
</section>
