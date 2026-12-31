<?= admin_head('Réseaux et contact', 'Liens et nombres d’abonnés affichés sur le site. Les nombres sont à mettre à jour à la main.') ?>
<form class="a-form is-single" action="<?= base_url('admin/parametres/update') ?>" method="post">
  <?= csrf_field() ?>
  <section class="a-panel a-fields">
    <?php foreach (['tiktok' => 'TikTok', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'facebook' => 'Facebook'] as $key => $label): ?>
    <div class="a-cols">
      <?= admin_field($key . '_url', $label, $settings[$key . '_url'] ?? '', ['type' => 'url', 'placeholder' => 'https://']) ?>
      <?= admin_field($key . '_followers', 'Abonnés ' . $label, $settings[$key . '_followers'] ?? '', ['placeholder' => '30K']) ?>
    </div>
    <?php endforeach; ?>
  </section>
  <section class="a-panel a-fields">
    <?= admin_field('email', 'Email de contact', $settings['email'] ?? '', ['type' => 'email']) ?>
  </section>
  <section class="a-panel a-fields">
    <h2>Mentions légales</h2>
    <p>Ces informations s’affichent sur la page Mentions légales. Un champ vide n’y apparaît pas.</p>
    <?php foreach (\App\Models\SettingsModel::LEGAL as $key => $label): ?>
    <?= admin_field('legal_' . $key, $label, $settings['legal_' . $key] ?? '', ['maxlength' => 250]) ?>
    <?php endforeach; ?>
  </section>
  <div class="a-save"><button type="submit" class="a-btn a-btn-main">Enregistrer</button></div>
</form>
