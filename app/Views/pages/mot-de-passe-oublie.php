<section class="p-head p-form-page">
  <div class="v-in p-form-grid">
    <div class="p-form-intro">
      <h1>Mot de passe <em>oublié ?</em></h1>
      <p class="v-lead">Entrez votre email, vous recevrez un lien pour en choisir un nouveau.</p>
    </div>
    <div class="p-form-card">
      <?= view('partials/flash') ?>
      <?php if (session()->getFlashdata('debug_reset_url')): ?>
      <div class="alert alert-success">Lien de test (dev) : <a href="<?= esc(session()->getFlashdata('debug_reset_url')) ?>">Ouvrir le lien</a></div>
      <?php endif; ?>
      <form action="<?= base_url('mot-de-passe-oublie') ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" class="form-input" required autocomplete="email" placeholder="votre@email.com" value="<?= esc(old('email')) ?>">
        </div>
        <button type="submit" class="btn-primary p-wide">Envoyer le lien</button>
      </form>
      <p class="p-note"><a href="<?= base_url('connexion') ?>">Retour à la connexion</a></p>
    </div>
  </div>
</section>
