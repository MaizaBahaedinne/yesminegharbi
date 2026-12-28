<section class="p-head p-form-page">
  <div class="v-in p-form-grid">
    <div class="p-form-intro">
      <h1>Votre <em>espace</em></h1>
      <p class="v-lead">Retrouvez vos ressources, vos commandes et vos CV.</p>
    </div>
    <div class="p-form-card">
      <?php
      $activeTab = ($activeTab ?? 'login') === 'register' ? 'register' : 'login';
      $situations = ['Etudiant(e)' => 'Étudiant(e)', 'Salarie' => 'Salarié(e)', "Chef d'entreprise" => 'Chef d’entreprise', 'Freelance' => 'Freelance', "A la recherche d'une nouvelle opportunite" => 'À la recherche d’une nouvelle opportunité', 'Recruteur' => 'Recruteur'];
      ?>
      <noscript><style>.v-panel[hidden]{display:block}</style></noscript>
      <div class="p-switch" role="tablist" aria-label="Connexion ou inscription">
        <button type="button" class="v-tab" role="tab" id="tab-login" aria-controls="panel-login" aria-selected="<?= $activeTab === 'login' ? 'true' : 'false' ?>">Connexion</button>
        <button type="button" class="v-tab" role="tab" id="tab-register" aria-controls="panel-register" aria-selected="<?= $activeTab === 'register' ? 'true' : 'false' ?>">Créer un compte</button>
      </div>
      <?= view('partials/flash') ?>

      <div class="v-panel" role="tabpanel" id="panel-login" aria-labelledby="tab-login"<?= $activeTab === 'login' ? '' : ' hidden' ?>>
        <form action="<?= base_url('connexion') ?>" method="post">
          <?= csrf_field() ?>
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-input" required autocomplete="email" placeholder="votre@email.com" value="<?= esc(old('email')) ?>">
          </div>
          <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" class="form-input" required autocomplete="current-password">
          </div>
          <button type="submit" class="btn-primary p-wide">Se connecter</button>
        </form>
        <a href="<?= base_url('auth/google') ?>" class="btn-secondary p-wide"><i class="fa-brands fa-google" aria-hidden="true"></i> Continuer avec Google</a>
        <p class="p-note"><a href="<?= base_url('mot-de-passe-oublie') ?>">Mot de passe oublié ?</a></p>
      </div>

      <div class="v-panel" role="tabpanel" id="panel-register" aria-labelledby="tab-register"<?= $activeTab === 'register' ? '' : ' hidden' ?>>
        <form action="<?= base_url('inscription') ?>" method="post">
          <?= csrf_field() ?>
          <div class="p-fields">
            <div class="form-group">
              <label for="prenom">Prénom</label>
              <input type="text" id="prenom" name="prenom" class="form-input" required autocomplete="given-name" value="<?= esc(old('prenom')) ?>">
            </div>
            <div class="form-group">
              <label for="nom">Nom</label>
              <input type="text" id="nom" name="nom" class="form-input" required autocomplete="family-name" value="<?= esc(old('nom')) ?>">
            </div>
          </div>
          <div class="form-group">
            <label for="date_naissance">Date de naissance</label>
            <input type="date" id="date_naissance" name="date_naissance" class="form-input" required autocomplete="bday" value="<?= esc(old('date_naissance')) ?>">
          </div>
          <div class="form-group">
            <label for="situation_actuelle">Situation actuelle</label>
            <select id="situation_actuelle" name="situation_actuelle" class="form-input" required>
              <option value="">Choisissez votre situation</option>
              <?php foreach ($situations as $value => $label): ?>
              <option value="<?= esc($value) ?>"<?= (string) old('situation_actuelle') === $value ? ' selected' : '' ?>><?= esc($label) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="register_email">Email</label>
            <input type="email" id="register_email" name="email" class="form-input" required autocomplete="email" placeholder="votre@email.com" value="<?= esc(old('email')) ?>">
          </div>
          <button type="submit" class="btn-primary p-wide">Recevoir mon code</button>
          <p class="p-note">Un code de vérification à 6 chiffres vous sera envoyé par email.</p>
        </form>
      </div>
    </div>
  </div>
</section>
