<section class="p-head p-form-page">
  <div class="v-in p-form-grid">
    <div class="p-form-intro">
      <h1>Confirmez le <em>téléchargement</em></h1>
      <p class="v-lead">Un code à 6 chiffres vient de vous être envoyé par email.</p>
    </div>
    <div class="p-form-card">
      <h2><?= esc($ressource['titre'] ?? '') ?></h2>
      <?= view('partials/flash') ?>
      <form action="<?= site_url('ressources/download/verification/' . ($ressource['slug'] ?? '')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="download_verify_code">Code de vérification</label>
          <input type="text" id="download_verify_code" name="code" class="form-input p-code" required inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="123456" value="<?= esc(old('code')) ?>">
        </div>
        <button type="submit" class="btn-primary p-wide">Valider et télécharger</button>
      </form>
      <a href="<?= site_url('ressources/download/request-code/' . ($ressource['slug'] ?? '')) ?>" class="btn-secondary p-wide">Renvoyer un code</a>
    </div>
  </div>
</section>
