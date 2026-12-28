<?php
use App\Models\CvModel;

$d    = $cv['data'];
$p    = $d['personal'];
$lang = $cv['langue'];
$rtl  = $lang === 'ar' ? ' dir="rtl"' : '';
$url  = site_url('mon-compte/cv/' . $cv['id']);
$v    = static fn (string $file): string => base_url($file) . '?v=' . (is_file(FCPATH . $file) ? filemtime(FCPATH . $file) : 0);

$input = static fn (string $name, $value, string $label, string $type = 'text', string $ph = '', string $extra = ''): string =>
    '<label class="cv-field"><span>' . esc($label) . '</span><input type="' . $type . '" name="' . $name . '" value="' . esc((string) $value) . '" class="form-input" placeholder="' . esc($ph) . '"' . ($type === 'text' && ! str_contains($extra, 'dir=') ? $rtl : '') . ' ' . $extra . '></label>';
$area = static fn (string $name, string $value, string $label, int $rows, string $ph = '', string $extra = ''): string =>
    '<label class="cv-field cv-full"><span>' . esc($label) . '</span><textarea name="' . $name . '" class="form-input" rows="' . $rows . '" placeholder="' . esc($ph) . '"' . $rtl . ' ' . $extra . '>' . esc($value) . '</textarea></label>';
$remove = static fn (string $what): string => '<button type="button" class="cv-remove">Retirer ' . $what . '</button>';

$rows = [
    'experiences' => static fn ($i, array $e): string => '<div class="cv-row">'
        . $input("experiences[$i][title]", $e['title'] ?? '', 'Poste', 'text', 'Chargée de recrutement')
        . $input("experiences[$i][company]", $e['company'] ?? '', 'Entreprise', 'text', 'Vermeg')
        . $input("experiences[$i][start]", $e['start'] ?? '', 'Début', 'month')
        . $input("experiences[$i][end]", $e['end'] ?? '', 'Fin', 'month', '', ! empty($e['current']) ? 'disabled' : '')
        . $input("experiences[$i][city]", $e['city'] ?? '', 'Ville', 'text', 'Tunis')
        . '<label class="cv-check"><input type="checkbox" name="experiences[' . $i . '][current]" value="1"' . (! empty($e['current']) ? ' checked' : '') . '> Poste actuel</label>'
        . $area("experiences[$i][bullets]", implode("\n", $e['bullets'] ?? []), 'Réalisations, une par ligne', 4, "Recruté 25 profils IT en 6 mois\nRéduit le délai de recrutement de 30 %")
        . $remove('cette expérience') . '</div>',
    'education' => static fn ($i, array $e): string => '<div class="cv-row">'
        . $input("education[$i][degree]", $e['degree'] ?? '', 'Diplôme', 'text', 'Master en GRH')
        . $input("education[$i][school]", $e['school'] ?? '', 'Établissement', 'text', 'ISG Tunis')
        . $input("education[$i][start]", $e['start'] ?? '', 'Début', 'month')
        . $input("education[$i][end]", $e['end'] ?? '', 'Fin', 'month')
        . $input("education[$i][city]", $e['city'] ?? '', 'Ville')
        . $input("education[$i][details]", $e['details'] ?? '', 'Mention, projet ou spécialité')
        . $remove('cette formation') . '</div>',
    'languages' => static fn ($i, array $l): string => '<div class="cv-row">'
        . $input("languages[$i][name]", $l['name'] ?? '', 'Langue', 'text', 'Anglais')
        . $input("languages[$i][level]", $l['level'] ?? '', 'Niveau', 'text', 'Courant (C1)')
        . $remove('cette langue') . '</div>',
    'certifications' => static fn ($i, array $c): string => '<div class="cv-row">'
        . $input("certifications[$i][name]", $c['name'] ?? '', 'Certification', 'text', 'SHRM-CP')
        . $input("certifications[$i][org]", $c['org'] ?? '', 'Organisme')
        . $input("certifications[$i][year]", $c['year'] ?? '', 'Année', 'text', '2026', 'maxlength="4" inputmode="numeric"')
        . $remove('cette certification') . '</div>',
];

// Section répétable ; si elle est vide, une première ligne est proposée.
$repeat = static function (string $key, string $title, string $hint, string $add) use ($rows, $d): string {
    $html = '';
    foreach ($d[$key] ?: [[]] as $i => $row) {
        $html .= $rows[$key]($i, $row);
    }

    return '<section class="cv-block"><h2>' . $title . '</h2>' . ($hint !== '' ? '<p>' . $hint . '</p>' : '')
        . '<div class="cv-list">' . $html . '</div><button type="button" class="cv-add" data-add="tpl-' . $key . '">' . $add . '</button>'
        . '<template id="tpl-' . $key . '">' . $rows[$key]('__i__', []) . '</template></section>';
};
?>
<link rel="stylesheet" href="<?= $v('assets/css/cv-editor.css') ?>">

<div id="cvApp" class="cv-app" data-view="edit">
<form id="cvForm" action="<?= $url ?>" method="post">
  <?= csrf_field() ?>
  <input type="hidden" name="cv_lang" value="<?= esc($lang) ?>">
  <?php /* Premier bouton du formulaire : c'est lui que la touche Entrée déclenche, pas un changement de langue. */ ?>
  <button type="submit" name="next" value="stay" hidden>Enregistrer</button>

  <header class="cv-top">
    <a class="cv-back" href="<?= site_url('mon-compte/cv') ?>">Mes CV</a>
    <h1 class="sr-only">Modifier le CV</h1>
    <input class="cv-title" type="text" name="titre" value="<?= esc($cv['titre']) ?>" maxlength="120" aria-label="Nom du CV, visible par vous seulement">
    <div class="cv-langs" role="group" aria-label="Langue du CV">
      <?php foreach (CvModel::LANGUES as $code => $name): ?>
      <button type="submit" name="next" value="lang:<?= $code ?>" lang="<?= $code ?>" aria-pressed="<?= $code === $lang ? 'true' : 'false' ?>"><?= $name ?></button>
      <?php endforeach; ?>
    </div>
    <span class="cv-state" id="cvState" role="status">Enregistré</span>
    <nav class="cv-actions" aria-label="Exporter et tester">
      <a href="<?= $url ?>/apercu?print=1">PDF</a>
      <a href="<?= $url ?>/word">Word</a>
      <a class="cv-main-action" href="<?= $url ?>/test-ats">Tester le CV (ATS)</a>
    </nav>
  </header>

  <div class="cv-tabs" role="group" aria-label="Affichage">
    <button type="button" data-show="edit" aria-pressed="true">Éditeur</button>
    <button type="button" data-show="preview" aria-pressed="false">Aperçu</button>
  </div>

  <div class="cv-cols">
    <div class="cv-editor">
      <?php foreach (['success', 'error'] as $kind): if (session()->getFlashdata($kind)): ?>
      <div class="alert alert-<?= $kind ?>" role="status"><?= esc(session()->getFlashdata($kind)) ?></div>
      <?php endif; endforeach; ?>
      <?php if ($adapt = session()->getFlashdata('cv_adapt')): ?>
      <section class="cv-block cv-offer" role="status">
        <h2><?= esc(lang('Career.adapt.result', [$adapt['before'], $adapt['after']])) ?></h2>
        <p><?= esc(lang('Career.adapt.result_hint')) ?></p>
        <ul><?php foreach ($adapt['changes'] as $change): ?><li dir="auto"><?= esc($change) ?></li><?php endforeach; ?></ul>
      </section>
      <?php endif; ?>
      <?php if (! empty($review)): ?>
      <section class="cv-block cv-offer">
        <h2><?= esc(lang('Career.review.cv_' . $review['status'])) ?></h2>
        <?php if ($review['status'] === 'pending'): ?><p><?= esc(lang('Career.review.cv_wait')) ?></p><?php elseif ($review['advice'] !== null && $review['advice'] !== ''): ?><p dir="auto"><?= nl2br(esc($review['advice'])) ?></p><?php endif; ?>
      </section>
      <?php endif; ?>
      <?php if ($import = session()->getFlashdata('cv_import')): ?>
      <section class="cv-block cv-offer" role="status">
        <h2>CV importé, à relire</h2>
        <p>Le classement est automatique : comparez chaque rubrique avec votre PDF avant d’utiliser ce CV.</p>
        <?php if ($import['months']): ?>
        <p>Certaines dates n’indiquaient que l’année. Elles ont été placées en janvier ou en décembre : corrigez les mois.</p>
        <?php endif; ?>
        <?php if ($import['unplaced']): ?>
        <details open><summary>Textes non classés, à recopier si utile</summary><ul><?php foreach ($import['unplaced'] as $line): ?><li><?= esc($line) ?></li><?php endforeach; ?></ul></details>
        <?php endif; ?>
      </section>
      <?php endif; ?>
      <?php if ($sources): ?>
      <section class="cv-block cv-offer">
        <h2>Version <?= ['fr' => 'française', 'en' => 'anglaise', 'ar' => 'arabe'][$lang] ?> vierge</h2>
        <?php if ($canTranslate): ?>
        <p>Remplissez-la vous-même, ou partez d’une traduction automatique que vous pourrez modifier.</p>
        <div class="cv-offer-actions">
          <?php foreach ($sources as $code): ?>
          <button type="submit" name="next" value="translate:<?= $code ?>">Traduire depuis <?= ['fr' => 'le français', 'en' => 'l’anglais', 'ar' => 'l’arabe'][$code] ?></button>
          <?php endforeach; ?>
        </div>
        <?php if ($translator === 'deepl'): ?>
        <small>Vos textes sont envoyés à DeepL, sans votre nom, vos coordonnées, ni les noms d’entreprises et d’écoles.</small>
        <?php else: ?>
        <small>La traduction est faite sur notre serveur : vos textes ne sont transmis à aucun autre service.</small>
        <?php endif; ?>
        <?php else: ?>
        <p>Vos autres versions sont conservées. Remplissez celle-ci dans sa langue.</p>
        <?php endif; ?>
      </section>
      <?php endif; ?>

      <section class="cv-block">
        <h2>Coordonnées</h2>
        <div class="cv-fields">
          <?= $input('personal[full_name]', $p['full_name'], 'Nom complet') ?>
          <?= $input('personal[headline]', $p['headline'], 'Poste visé', 'text', 'Chargée de recrutement IT') ?>
          <?= $input('personal[email]', $p['email'], 'Email', 'email') ?>
          <?= $input('personal[phone]', $p['phone'], 'Téléphone', 'tel', '+216') ?>
          <?= $input('personal[city]', $p['city'], 'Ville, pays', 'text', 'Tunis, Tunisie') ?>
          <?= $input('personal[linkedin]', $p['linkedin'], 'LinkedIn', 'text', 'linkedin.com/in/…', 'dir="ltr"') ?>
          <?= $input('personal[website]', $p['website'], 'Site ou portfolio', 'text', '', 'dir="ltr"') ?>
        </div>
      </section>

      <section class="cv-block">
        <h2>Profil</h2>
        <p>3 à 5 lignes : votre expérience, vos points forts et le poste visé, avec les mots-clés des offres.</p>
        <?= $area('summary', $d['summary'], 'Votre profil', 5, '', 'maxlength="1500"') ?>
      </section>

      <?= $repeat('experiences', 'Expérience professionnelle', 'De la plus récente à la plus ancienne. Commencez chaque réalisation par un verbe et chiffrez-la.', 'Ajouter une expérience') ?>
      <?= $repeat('education', 'Formation', '', 'Ajouter une formation') ?>

      <section class="cv-block">
        <h2>Compétences</h2>
        <p>Reprenez les outils et compétences cités dans les offres.</p>
        <?= $area('skills', implode(', ', $d['skills']), 'Séparées par des virgules', 3, 'Sourcing, Entretien structuré, Excel') ?>
      </section>

      <?= $repeat('languages', 'Langues', '', 'Ajouter une langue') ?>
      <?= $repeat('certifications', 'Certifications', 'Facultatif.', 'Ajouter une certification') ?>

      <noscript><button type="submit" name="next" value="stay" class="btn-primary">Enregistrer</button></noscript>
    </div>

    <div class="cv-preview" id="cvPreview" tabindex="0" role="region" aria-label="Aperçu du CV">
      <div id="cvSheet"></div>
      <template id="cvSheetSource"><style><?= view('client/cv/_sheet-style') ?></style><?= view('client/cv/_sheet', ['cv' => $cv]) ?></template>
    </div>
  </div>
</form>
</div>
<script src="<?= $v('assets/js/cv-editor.js') ?>" defer></script>
