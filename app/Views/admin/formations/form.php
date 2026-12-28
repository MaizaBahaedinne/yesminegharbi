<?php
$f = $formation ?? [];
$isEdit = ! empty($f['id']);
$url = base_url('admin/formations' . ($isEdit ? '/' . $f['id'] : ''));
$cover = ! empty($f['cover_image']) ? base_url('assets/covers/' . $f['cover_image']) : '';
?>
<?= admin_head($isEdit ? $f['titre'] : 'Nouvelle formation', '', $isEdit ? admin_link($url, 'Programme') . admin_link(site_url('formations/' . $f['slug']), 'Voir sur le site', '', true) : '', [base_url('admin/formations'), 'Formations']) ?>
<form class="a-form" action="<?= $url . ($isEdit ? '/update' : '/store') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="a-stack">
    <section class="a-panel a-fields">
      <?= admin_field('titre', 'Titre', $f['titre'] ?? '', ['required' => true]) ?>
      <?= admin_field('description_courte', 'Description courte', $f['description_courte'] ?? '', ['rows' => 3, 'help' => 'Affichée sur la carte de la formation.']) ?>
      <?= admin_field('description_longue', 'Description longue', $f['description_longue'] ?? '', ['rows' => 8]) ?>
    </section>
    <section class="a-panel a-fields">
      <?= admin_field('objectifs', 'Objectifs', $f['objectifs'] ?? '', ['rows' => 5, 'help' => 'Un objectif par ligne.']) ?>
      <?= admin_field('prerequis', 'Prérequis', $f['prerequis'] ?? '', ['rows' => 4, 'help' => 'Un prérequis par ligne.']) ?>
    </section>
  </div>
  <div class="a-stack">
    <section class="a-panel a-fields">
      <?= admin_select('statut', 'Statut', ['disponible' => 'Disponible', 'bientot' => 'Bientôt disponible', 'archive' => 'Archivée'], $f['statut'] ?? 'bientot') ?>
      <?= admin_field('prix', 'Prix (TND)', $f['prix'] ?? 0, ['type' => 'number', 'min' => 0, 'step' => 'any', 'help' => '0 = gratuit']) ?>
      <?= admin_field('heures', 'Durée', $f['heures'] ?? '', ['placeholder' => '6h']) ?>
      <?= admin_select('niveau', 'Niveau', \App\Models\FormationModel::NIVEAUX, $f['niveau'] ?? '') ?>
      <?= admin_select('theme', 'Thème', \App\Models\FormationModel::THEMES, $f['theme'] ?? '') ?>
      <?= admin_check('has_quiz', 'Quiz inclus', ! empty($f['has_quiz'])) ?>
      <?= admin_check('has_certificate', 'Certificat de réussite', ! empty($f['has_certificate'])) ?>
    </section>
    <section class="a-panel">
      <img class="a-picture" id="coverPreview" alt="Couverture"<?= $cover ? ' src="' . esc($cover) . '"' : ' hidden' ?>>
      <?= admin_field('cover_image', 'Photo de couverture', '', ['type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp', 'data-preview' => 'coverPreview', 'help' => 'JPG, PNG ou WebP, 2 Mo maximum. Format conseillé : 800 × 450 px.']) ?>
    </section>
  </div>
  <div class="a-save"><button type="submit" class="a-btn a-btn-main">Enregistrer</button><?= admin_link(base_url('admin/formations'), 'Annuler', 'a-btn-quiet') ?></div>
</form>
