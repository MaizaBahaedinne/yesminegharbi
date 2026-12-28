<?php
$t = $testimonial ?? [];
$isEdit = ! empty($t['id']);
$url = base_url('admin/testimonials' . ($isEdit ? '/' . $t['id'] : ''));
$notes = [];
for ($i = 5; $i >= 1; $i--) {
    $notes[$i] = $i . ' étoile' . ($i > 1 ? 's' : '');
}
?>
<?= admin_head($isEdit ? 'Témoignage de ' . $t['author_name'] : 'Nouveau témoignage', '', '', [base_url('admin/testimonials'), 'Témoignages']) ?>
<form class="a-form is-single" action="<?= $url . ($isEdit ? '/update' : '/store') ?>" method="post">
  <?= csrf_field() ?>
  <input type="hidden" name="avatar_initials" value="<?= esc($t['avatar_initials'] ?? '') ?>">
  <input type="hidden" name="avatar_color" value="<?= esc($t['avatar_color'] ?? '') ?>">
  <section class="a-panel a-fields">
    <?= admin_field('quote', 'Texte', $t['quote'] ?? '', ['rows' => 6, 'required' => true]) ?>
    <div class="a-cols">
      <?= admin_field('author_name', 'Nom', $t['author_name'] ?? '', ['required' => true]) ?>
      <?= admin_field('author_role', 'Fonction ou ville', $t['author_role'] ?? '') ?>
      <?= admin_select('rating', 'Note', $notes, $t['rating'] ?? 5) ?>
      <?= admin_field('sort_order', 'Ordre d’affichage', $t['sort_order'] ?? 0, ['type' => 'number', 'min' => 0]) ?>
    </div>
    <?= admin_check('is_active', 'Afficher sur le site', (bool) ($t['is_active'] ?? true)) ?>
  </section>
  <div class="a-save"><button type="submit" class="a-btn a-btn-main">Enregistrer</button><?= admin_link(base_url('admin/testimonials'), 'Annuler', 'a-btn-quiet') ?></div>
</form>
