<section class="p-head p-form-page">
  <div class="v-in p-form-grid">
    <div class="p-form-intro">
      <h1>Validez <em>votre compte</em></h1>
      <p class="v-lead">Entrez le code à 6 chiffres reçu par email.</p>
    </div>
    <div class="p-form-card">
      <?= view('partials/flash') ?>
      <form action="<?= base_url('verification-compte') ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="verify_email">Email</label>
          <input type="email" id="verify_email" name="email" class="form-input" required autocomplete="email" placeholder="votre@email.com" value="<?= esc(old('email') ?: ($email ?? '')) ?>">
        </div>
        <div class="form-group">
          <label for="verify_code">Code de vérification</label>
          <input type="text" id="verify_code" name="code" class="form-input p-code" required inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="123456" value="<?= esc(old('code')) ?>">
        </div>
        <button type="submit" class="btn-primary p-wide">Valider le code</button>
      </form>
      <p class="p-note"><a href="<?= base_url('connexion') ?>">Retour à la connexion</a></p>
    </div>
  </div>
</section>
