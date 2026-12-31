<?php
$columns = [
    [lang('Site.nav.tools'), ['cv-ats' => lang('Site.nav.cv'), 'profil-carriere' => lang('Career.name'), 'guides' => lang('Site.nav.guides')]],
    [lang('Site.nav.learn'), ['ressources' => lang('Site.nav.resources'), 'formations' => lang('Site.nav.training'), 'actualites' => lang('Site.nav.news')]],
    [lang('Site.nav.explore'), ['entreprises' => lang('Site.nav.companies'), 'a-propos' => lang('Site.nav.about'), 'contact' => lang('Site.nav.contact')]],
];
$footerEmail    = trim((string) ($settings['email'] ?? '')) ?: 'yesminegharbipro@gmail.com';
$footerNetworks = array_filter(
    ['instagram' => ['Instagram', 'instagram'], 'tiktok' => ['TikTok', 'tiktok'], 'linkedin' => ['LinkedIn', 'linkedin-in'], 'facebook' => ['Facebook', 'facebook-f']],
    static fn (string $key): bool => ! empty($settings[$key . '_url']),
    ARRAY_FILTER_USE_KEY
);
?>
<footer class="site-footer">
  <div class="v-in">
    <div class="footer-main">
      <div class="footer-brand">
        <a href="<?= site_url('/') ?>" class="footer-name"><?= view('partials/logo-mark') ?><?= esc(lang('Site.home.about_title')) ?></a>
        <p><?= esc(lang('Site.home.about_role')) ?></p>
        <a href="mailto:<?= esc($footerEmail) ?>" class="footer-email" dir="ltr"><?= esc($footerEmail) ?></a>
        <?php if ($footerNetworks): ?>
        <ul class="footer-social">
          <?php foreach ($footerNetworks as $key => [$label, $icon]): ?>
          <li><a href="<?= esc($settings[$key . '_url']) ?>" target="_blank" rel="noopener" aria-label="<?= $label ?>"><i class="fa-brands fa-<?= $icon ?>" aria-hidden="true"></i></a></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </div>
      <?php foreach ($columns as $n => [$title, $links]): ?>
      <nav class="footer-col" aria-labelledby="footer-<?= $n ?>">
        <h2 id="footer-<?= $n ?>"><?= esc($title) ?></h2>
        <ul>
          <?php foreach ($links as $path => $label): ?>
          <li><a href="<?= site_url($path) ?>"><?= esc($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <?php endforeach; ?>
    </div>
    <div class="footer-end">
      <span>© <?= date('Y') ?> <?= esc(lang('Site.home.about_title')) ?></span>
      <a href="<?= site_url('mentions-legales') ?>"><?= esc(lang('Site.footer.legal')) ?></a>
      <a href="<?= site_url('confidentialite') ?>"><?= esc(lang('Site.footer.privacy')) ?></a>
      <span class="footer-credit" dir="ltr">Made with love by <a href="https://persomy.com" target="_blank" rel="noopener">Persomy.com</a></span>
    </div>
  </div>
</footer>

<!-- Modal téléchargement ressource gratuite -->
<div class="modal-overlay" id="downloadModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="downloadModalTitle">
  <div class="modal-box">
    <button class="modal-close" id="closeDownloadModal" aria-label="Fermer"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    <div class="modal-icon"><i class="fa-solid fa-download" aria-hidden="true"></i></div>
    <h3 id="downloadModalTitle">Télécharger gratuitement</h3>
    <p id="downloadModalDesc">Avez-vous déjà un compte ?</p>

    <div id="downloadChoiceStep">
      <div style="display:grid;gap:.7rem;margin-top:1rem">
        <button type="button" id="showLoginStep" class="btn-secondary" style="width:100%;justify-content:center">J'ai déjà un compte</button>
        <a href="<?= base_url('auth/google') ?>" class="btn-secondary" style="width:100%;justify-content:center;display:flex;text-decoration:none;border-color:#d8d8d8;color:#222;background:#fff">
          Continuer avec Google
        </a>
        <button type="button" id="showRegisterStep" class="btn-primary" style="width:100%;justify-content:center">Je crée mon compte</button>
      </div>
    </div>

    <form id="downloadLoginForm" action="<?= base_url('connexion') ?>" method="post" style="display:none;margin-top:1rem">
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="dl_login_email">Email</label>
        <input type="email" id="dl_login_email" name="email" class="form-input" placeholder="votre@email.com" required>
      </div>
      <div class="form-group">
        <label for="dl_login_password">Mot de passe</label>
        <input type="password" id="dl_login_password" name="password" class="form-input" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn-primary" style="width:100%;justify-content:center">Se connecter</button>
      <a href="<?= base_url('auth/google') ?>" class="btn-secondary" style="width:100%;justify-content:center;display:flex;margin-top:.6rem;text-decoration:none;border-color:#d8d8d8;color:#222;background:#fff">
        Continuer avec Google
      </a>
      <button type="button" id="backToChoiceFromLogin" class="btn-secondary" style="width:100%;justify-content:center;margin-top:.6rem">Retour</button>
      <p style="text-align:center;margin-top:.75rem;font-size:.85rem">
        <a href="<?= base_url('mot-de-passe-oublie') ?>" style="color:var(--rouge);font-weight:600">Mot de passe oublié ?</a>
      </p>
    </form>

    <form id="downloadForm" style="display:none;margin-top:1rem">
      <?= csrf_field() ?>
      <input type="hidden" name="resource_id" id="downloadResourceId">
      <div class="form-group">
        <label for="dl_prenom">Prénom</label>
        <input type="text" id="dl_prenom" name="prenom" class="form-input" placeholder="Votre prénom" required>
      </div>
      <div class="form-group">
        <label for="dl_nom">Nom</label>
        <input type="text" id="dl_nom" name="nom" class="form-input" placeholder="Votre nom" required>
      </div>
      <div class="form-group">
        <label for="dl_email">Email</label>
        <input type="email" id="dl_email" name="email" class="form-input" placeholder="votre@email.com" required>
      </div>
      <label style="display:flex;gap:10px;align-items:flex-start;margin-bottom:14px;font-size:15px"><input type="checkbox" name="newsletter" value="1" style="margin-top:4px"> <span>Recevoir aussi les conseils de Yesmine par email (facultatif)</span></label>
      <div id="downloadMsg"></div>
      <button type="submit" class="btn-primary" style="width:100%;justify-content:center">Créer mon accès</button>
      <button type="button" id="backToChoiceFromRegister" class="btn-secondary" style="width:100%;justify-content:center;margin-top:.6rem">Retour</button>
      <p style="font-size:12px;color:var(--gris);margin-top:10px;text-align:center">Un code de vérification vous sera envoyé par email. <a href="<?= site_url('confidentialite') ?>" style="text-decoration:underline"><?= esc(lang('Site.footer.privacy')) ?></a></p>
    </form>
  </div>
</div>
