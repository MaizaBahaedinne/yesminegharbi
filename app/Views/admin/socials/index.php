<?php
$networks = [
    'Facebook et Instagram' => ['facebook_app_id' => 'App ID', 'facebook_page_id' => 'Page ID', 'facebook_app_secret' => 'App Secret', 'facebook_access_token' => 'Access Token Facebook', 'instagram_access_token' => 'Access Token Instagram'],
    'LinkedIn' => ['linkedin_client_id' => 'Client ID', 'linkedin_client_secret' => 'Client Secret', 'linkedin_access_token' => 'Access Token'],
    'TikTok'   => ['tiktok_client_key' => 'Client Key', 'tiktok_client_secret' => 'Client Secret', 'tiktok_access_token' => 'Access Token'],
];
?>
<?= admin_head('Clés d’API', 'Clés des réseaux sociaux. Le site ne s’en sert pas encore : ces champs sont facultatifs.') ?>
<form class="a-form is-thirds" action="<?= base_url('admin/socials/update') ?>" method="post" autocomplete="off">
  <?= csrf_field() ?>
  <?php foreach ($networks as $network => $fields): ?>
  <section class="a-panel a-fields">
    <h2><?= $network ?></h2>
    <?php foreach ($fields as $key => $label):
      $saved = ($settings[$key] ?? '') !== '';
      if (! preg_match('/_(secret|token)$/', $key)) {
          echo admin_field($key, $label, $settings[$key] ?? '');
          continue;
      }
      echo admin_field($key, $label, '', ['type' => 'password', 'autocomplete' => 'new-password', 'help' => $saved ? 'Déjà enregistré. Laissez vide pour le conserver.' : '']);
      echo $saved ? admin_check('clear[]', 'Effacer : ' . $label, false, '', $key) : '';
    endforeach; ?>
  </section>
  <?php endforeach; ?>
  <div class="a-save"><button type="submit" class="a-btn a-btn-main">Enregistrer</button></div>
</form>
