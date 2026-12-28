<section class="p-head p-form-page">
  <div class="v-in p-form-grid">
    <div class="p-form-intro">
      <h1>Créez votre <em>mot de passe</em></h1>
      <p class="v-lead">Votre code est validé. Il ne reste que cette étape pour activer le compte.</p>
    </div>
    <div class="p-form-card">
      <?= view('partials/flash') ?>
      <?php if (! empty($email)): ?><p class="p-note">Compte : <strong><?= esc($email) ?></strong></p><?php endif; ?>
      <form action="<?= base_url('finaliser-compte') ?>" method="post">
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
        <button type="submit" class="btn-primary p-wide">Activer mon compte</button>
      </form>
    </div>
  </div>
</section>
