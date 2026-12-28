<?php
$r = $ressource ?? [];
$isEdit = ! empty($r['id']);
$url = base_url('admin/ressources' . ($isEdit ? '/' . $r['id'] : ''));
// Après une erreur, on réaffiche ce qui vient d'être saisi.
$retry = old('titre', null, false) !== null;
$v = static fn (string $key, $default = '') => $retry ? old($key, '', false) : ($r[$key] ?? $default);
$types = \App\Models\RessourceModel::TYPES;
if (! empty($r['type']) && ! isset($types[$r['type']])) {
    $types[$r['type']] = ucfirst($r['type']);
}
$secondaires = $retry ? (array) old('thematiques_secondaires', [], false) : explode(',', (string) ($r['thematiques_secondaires'] ?? ''));
?>
<?= admin_head($isEdit ? $r['titre'] : 'Nouvelle ressource', '', $isEdit ? admin_link(site_url('ressources/' . $r['slug']), 'Voir sur le site', '', true) : '', [base_url('admin/ressources'), 'Ressources']) ?>
<form class="a-form" action="<?= $url . ($isEdit ? '/update' : '/store') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="a-stack">
    <section class="a-panel a-fields">
      <?= admin_field('titre', 'Titre', $v('titre'), ['required' => true]) ?>
      <?= admin_field('description_courte', 'Description courte', $v('description_courte'), ['rows' => 3]) ?>
      <?= admin_field('description_longue', 'Description longue', $v('description_longue'), ['rows' => 7]) ?>
    </section>
    <section class="a-panel a-fields">
      <?= admin_field('fichier', ! empty($r['fichier_path']) ? 'Remplacer le fichier' : 'Fichier', '', ['type' => 'file', 'accept' => '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.png,.jpg,.jpeg,.mp3,.mp4', 'help' => 'PDF, Word, Excel, PowerPoint, ZIP, image, MP3 ou MP4, 200 Mo maximum. Seuls les utilisateurs ayant accès peuvent le télécharger.']) ?>
      <?php if (! empty($r['fichier_path'])): ?>
      <?= admin_check('remove_file', 'Retirer le fichier actuel', $retry && old('remove_file'), basename($r['fichier_path'])) ?>
      <?php endif; ?>
      <?= admin_field('video_url', 'Vidéo YouTube', $v('video_url'), ['type' => 'url', 'placeholder' => 'https://www.youtube.com/watch?v=…', 'help' => 'Réglez la vidéo sur « Non répertoriée » : une vidéo « Privée » ne peut pas être lue sur le site.']) ?>
    </section>
  </div>
  <div class="a-stack">
    <section class="a-panel a-fields">
      <?= admin_check('is_premium', 'Ressource premium', (bool) $v('is_premium', 0), 'Payante ; sinon, elle est gratuite.') ?>
      <?= admin_field('prix', 'Prix si premium (TND)', $v('prix', 0), ['type' => 'number', 'min' => 0, 'step' => 'any']) ?>
      <?= admin_select('type', 'Type', $types, $v('type')) ?>
      <?= admin_select('profil', 'Profil', ['junior' => 'Junior', 'experimente' => 'Expérimenté', 'recruteur' => 'Recruteur', 'tous' => 'Tous les profils'], $v('profil', 'tous')) ?>
      <?= admin_select('thematique', 'Thématique principale', ['' => 'Aucune'] + \App\Models\RessourceModel::THEMATIQUES, $v('thematique')) ?>
    </section>
    <section class="a-panel a-fields" role="group" aria-labelledby="secondaires">
      <h2 id="secondaires">Autres thématiques</h2>
      <?php foreach (\App\Models\RessourceModel::THEMATIQUES as $key => $label): ?>
      <?= admin_check('thematiques_secondaires[]', $label, in_array($key, $secondaires, true), '', $key) ?>
      <?php endforeach; ?>
    </section>
  </div>
  <div class="a-save"><button type="submit" class="a-btn a-btn-main">Enregistrer</button><?= admin_link(base_url('admin/ressources'), 'Annuler', 'a-btn-quiet') ?></div>
</form>
