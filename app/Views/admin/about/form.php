<?php
use App\Libraries\AboutPage;

$url  = base_url('admin/about/' . $locale);
$dir  = $locale === 'ar' ? 'rtl' : 'ltr';
$f    = static fn (string $key, string $label, array $more = []): string => admin_field($key, $label, $about[$key], $more + ['dir' => $dir, 'maxlength' => 300]);
$area = static fn (string $key, string $label, array $lines, string $glue, int $rows, string $help): string => admin_field($key, $label, implode($glue, $lines), ['rows' => $rows, 'dir' => $dir, 'help' => $help]);
$rows = static function (string $group, string $add) use ($about, $logos, $dir): string {
    $html = '<div class="a-repeat" data-repeat><div data-items>';
    foreach (array_values($about[$group]) as $i => $row) {
        $html .= view('admin/about/row', compact('group', 'i', 'row', 'logos', 'dir'), ['saveData' => false]);
    }

    return $html . '</div><template>' . view('admin/about/row', ['group' => $group, 'i' => '__i__', 'row' => [], 'logos' => $logos, 'dir' => $dir], ['saveData' => false])
        . '</template><button type="button" class="a-btn" data-add>' . esc($add) . '</button></div>';
};
$accent = 'Le texte entre *étoiles* s’affiche en orange.';
$ownPhoto = AboutPage::upload('photo') !== null;
?>
<?= admin_head('Page À propos', 'Textes, parcours, logos et photo de la page.', ($locale !== 'fr' && $canTranslate ? admin_post($url . '/translate', 'Traduire depuis le français', 'Remplir ce formulaire avec la traduction du français ? Rien n’est publié avant l’enregistrement.', '') : '')
    . admin_link(site_url('a-propos') . '?lang=' . $locale, 'Voir sur le site', '', true)) ?>
<?php if ($formError !== ''): ?><div class="a-alert is-error" role="alert"><?= esc($formError) ?></div><?php endif; ?>
<?php if ($notice !== ''): ?><div class="a-alert" role="status"><?= esc($notice) ?></div><?php endif; ?>
<nav class="a-langs" aria-label="Langue de la page">
  <?php foreach (AboutPage::LANGUES as $code => $label): ?>
  <a class="a-btn<?= $code === $locale ? ' a-btn-on' : '' ?>" href="<?= base_url('admin/about/' . $code) ?>"<?= $code === $locale ? ' aria-current="page"' : '' ?>><?= esc($label) ?></a>
  <?php endforeach; ?>
</nav>
<form class="a-form" action="<?= $url ?>/update" method="post" enctype="multipart/form-data" data-unsaved<?= $notice !== '' ? '="1"' : '' ?>>
  <?= csrf_field() ?>
  <div class="a-stack">
    <section class="a-panel a-fields" id="accueil">
      <h2>Haut de page</h2>
      <?= $f('h1', 'Grand titre', ['required' => true, 'help' => $accent]) ?>
      <?= $f('role', 'Ligne sous le titre') ?>
      <?= $f('hook', 'Phrase forte', ['rows' => 2]) ?>
      <?= $f('contact', 'Bouton contact', ['maxlength' => 60]) ?>
    </section>
    <section class="a-panel a-fields" id="histoire">
      <h2>Mon histoire</h2>
      <?= $f('story_title', 'Titre', ['help' => $accent]) ?>
      <?= $area('story', 'Texte', $about['story'], "\n\n", 11, 'Laissez une ligne vide entre deux paragraphes. Le premier s’affiche en plus grand. Conseil : 120 mots maximum.') ?>
    </section>
    <section class="a-panel a-fields" id="chiffres">
      <h2>Chiffres clés</h2>
      <?= $f('numbers_title', 'Titre (lu par les lecteurs d’écran, non affiché)') ?>
      <p class="a-none">Pour reprendre un nombre d’abonnés saisi dans Réseaux et contact, écrivez {instagram}, {tiktok}, {linkedin} ou {facebook}.</p>
      <?= $rows('numbers', 'Ajouter un chiffre') ?>
    </section>
    <section class="a-panel a-fields" id="offre">
      <h2>Ce que je fais</h2>
      <?= $f('do_title', 'Titre', ['help' => $accent]) ?>
      <div class="a-cols">
        <?php foreach (['companies' => 'Bloc entreprises', 'talents' => 'Bloc candidats'] as $key => $label): ?>
        <div class="a-fields-in" role="group" aria-label="<?= $label ?>">
          <?= admin_field($key . '[title]', $label . ' : titre', $about[$key]['title'], ['dir' => $dir]) ?>
          <?= admin_field($key . '[lead]', 'Phrase', $about[$key]['lead'], ['dir' => $dir, 'rows' => 2]) ?>
          <?= admin_field($key . '[items]', 'Points', implode("\n", $about[$key]['items']), ['dir' => $dir, 'rows' => 5, 'help' => 'Un point par ligne.']) ?>
          <?= admin_field($key . '[cta]', 'Bouton', $about[$key]['cta'], ['dir' => $dir, 'maxlength' => 60]) ?>
        </div>
        <?php endforeach; ?>
      </div>
    </section>
    <section class="a-panel a-fields" id="parcours">
      <h2>Parcours</h2>
      <?= $f('path_title', 'Titre', ['help' => $accent]) ?>
      <?= $rows('path', 'Ajouter une étape') ?>
    </section>
    <section class="a-panel a-fields" id="realisations">
      <h2>Réalisations et médias</h2>
      <?= $f('media_title', 'Titre', ['help' => $accent]) ?>
      <?= $rows('media', 'Ajouter une réalisation') ?>
    </section>
    <section class="a-panel a-fields" id="competences">
      <h2>Compétences</h2>
      <?= $f('skills_title', 'Titre') ?>
      <?= $area('skills', 'Liste', $about['skills'], "\n", 8, 'Une compétence par ligne.') ?>
    </section>
    <section class="a-panel a-fields" id="formation">
      <h2>Formation</h2>
      <?= $f('edu_title', 'Titre') ?>
      <?= $rows('edu', 'Ajouter une formation') ?>
    </section>
    <section class="a-panel a-fields" id="engagement">
      <h2>Engagement</h2>
      <?= $f('eng_title', 'Titre') ?>
      <?= $rows('eng', 'Ajouter un engagement') ?>
    </section>
    <section class="a-panel a-fields" id="fin">
      <h2>Fin de page</h2>
      <?= $f('final_title', 'Titre') ?>
      <?= $f('final_text', 'Phrase', ['rows' => 2]) ?>
      <?= $f('linkedin', 'Bouton LinkedIn', ['maxlength' => 60]) ?>
    </section>
  </div>
  <div class="a-stack">
    <nav class="a-panel a-jump" aria-label="Parties de la page">
      <h2>Aller à</h2>
      <?php foreach (['accueil' => 'Haut de page', 'histoire' => 'Mon histoire', 'chiffres' => 'Chiffres clés', 'offre' => 'Ce que je fais', 'parcours' => 'Parcours', 'realisations' => 'Réalisations et médias', 'competences' => 'Compétences', 'formation' => 'Formation', 'engagement' => 'Engagement', 'fin' => 'Fin de page'] as $id => $label): ?>
      <a href="#<?= $id ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
    <section class="a-panel a-fields">
      <h2>Photo</h2>
      <img class="a-cutout" id="photoPreview" src="<?= base_url(AboutPage::photo()) ?>" alt="Photo actuelle">
      <?= admin_field('photo', 'Changer la photo', '', ['type' => 'file', 'accept' => 'image/png,image/webp', 'data-preview' => 'photoPreview', 'help' => 'PNG ou WebP vertical à fond transparent, 6 Mo maximum. Vaut pour les 3 langues.']) ?>
      <?php if ($ownPhoto): ?><?= admin_check('reset_photo', 'Remettre la photo d’origine', false) ?><?php endif; ?>
    </section>
    <section class="a-panel a-fields">
      <h2>Google</h2>
      <?= $f('seo_title', 'Titre', ['required' => true, 'maxlength' => 70, 'help' => '60 caractères environ.']) ?>
      <?= $f('seo_description', 'Description', ['rows' => 4, 'maxlength' => 200, 'help' => '150 caractères environ.']) ?>
    </section>
  </div>
  <div class="a-save"><button type="submit" class="a-btn a-btn-main">Enregistrer</button></div>
</form>
<?php if ($isEdited): ?>
<div class="a-reset"><?= admin_post($url . '/reset', 'Rétablir les textes d’origine', 'Effacer vos modifications de texte dans cette langue et revenir aux textes d’origine ?') ?></div>
<?php endif; ?>
