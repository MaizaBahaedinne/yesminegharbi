<?php
$p = $partner ?? [];
$isEdit = ! empty($p['id']);
$url = base_url('admin/partners' . ($isEdit ? '/' . $p['id'] : ''));
$v = static fn (string $key, $default = '') => old($key, $p[$key] ?? $default, false);
?>
<?= admin_head($isEdit ? $p['nom'] : 'Nouveau partenaire', '', '', [base_url('admin/partners'), 'Partenaires']) ?>
<form class="a-form is-single" action="<?= $url . ($isEdit ? '/update' : '/store') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <section class="a-panel a-fields">
    <?= admin_field('nom', 'Nom', $v('nom'), ['required' => true, 'maxlength' => 160]) ?>
    <div>
      <img class="a-picture is-logo" id="logoPreview" alt="Logo"<?= ! empty($p['logo']) ? ' src="' . base_url(esc($p['logo'])) . '"' : ' hidden' ?>>
      <?= admin_field('logo', $isEdit ? 'Remplacer le logo' : 'Logo', '', ['type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp', 'required' => empty($p['logo']), 'data-preview' => 'logoPreview', 'help' => 'PNG (fond transparent de préférence), JPG ou WebP, 4 Mo maximum.']) ?>
    </div>
    <?= admin_field('instagram_url', 'Reel Instagram', $v('instagram_url'), ['type' => 'url', 'placeholder' => 'https://www.instagram.com/reel/…', 'help' => 'Affiché sous le logo. Le Reel doit être public et autoriser l’intégration.']) ?>
    <div class="a-cols">
      <?= admin_field('position', 'Ordre d’affichage', $v('position', 0), ['type' => 'number', 'min' => 0, 'step' => 1]) ?>
      <?= admin_select('is_active', 'Visibilité', ['1' => 'Affiché', '0' => 'Masqué'], $v('is_active', 1)) ?>
    </div>
  </section>
  <div class="a-save"><button type="submit" class="a-btn a-btn-main">Enregistrer</button><?= admin_link(base_url('admin/partners'), 'Annuler', 'a-btn-quiet') ?></div>
</form>
