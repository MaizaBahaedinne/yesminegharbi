<?php
$contactEmail = ($settings['email'] ?? '') ?: 'yesminegharbipro@gmail.com';
$loggedUser   = ! empty($isLoggedIn) ? ($user ?? []) : [];
$autoEmail    = (string) ($loggedUser['email'] ?? '');
$autoNom      = trim(($loggedUser['prenom'] ?? '') . ' ' . ($loggedUser['nom'] ?? '')) ?: $autoEmail;
$sujetChoisi  = (string) service('request')->getGet('sujet');
$sujets = [
    ''                         => 'Choisissez un sujet',
    'formation'                => 'Question sur une formation',
    'ressource'                => 'Question sur une ressource',
    'collaboration-entreprise' => 'Collaboration / Entreprise',
    'partenariat'              => 'Partenariat',
    'autre'                    => 'Autre',
];
?>
<section class="p-head p-form-page">
  <div class="v-in p-form-grid">
    <div class="p-form-intro">
      <h1>Prenons <em>contact</em></h1>
      <p class="v-lead">Une question, une collaboration ou un projet ? Écrivez-moi.</p>
      <a href="mailto:<?= esc($contactEmail) ?>" class="p-mail"><?= esc($contactEmail) ?></a>
      <?= view('partials/social-links', ['settings' => $settings]) ?>
    </div>

    <form id="contactForm" class="p-form-card" novalidate>
      <?= csrf_field() ?>
      <?php if ($autoEmail !== ''): ?>
      <p class="p-note">Vous écrivez en tant que <strong><?= esc($autoNom) ?></strong> (<?= esc($autoEmail) ?>).</p>
      <input type="hidden" name="nom" value="<?= esc($autoNom) ?>">
      <input type="hidden" name="email" value="<?= esc($autoEmail) ?>">
      <?php else: ?>
      <div class="p-fields">
        <div class="form-group">
          <label for="c_nom">Nom complet</label>
          <input type="text" id="c_nom" name="nom" class="form-input" autocomplete="name" required>
        </div>
        <div class="form-group">
          <label for="c_email">Email</label>
          <input type="email" id="c_email" name="email" class="form-input" placeholder="votre@email.com" autocomplete="email" required>
        </div>
      </div>
      <?php endif; ?>
      <div class="form-group">
        <label for="c_sujet">Sujet</label>
        <select id="c_sujet" name="sujet" class="form-input" required>
          <?php foreach ($sujets as $val => $label): ?>
          <option value="<?= esc($val) ?>"<?= $sujetChoisi === $val ? ' selected' : '' ?>><?= esc($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="c_message">Message</label>
        <textarea id="c_message" name="message" class="form-input" placeholder="Décrivez votre projet ou votre question" required></textarea>
      </div>
      <div id="contactMsg" role="status"></div>
      <button type="submit" class="btn-primary p-wide">Envoyer le message</button>
      <p class="p-note"><a href="<?= site_url('confidentialite') ?>"><?= esc(lang('Site.footer.privacy')) ?></a></p>
    </form>
  </div>
</section>
