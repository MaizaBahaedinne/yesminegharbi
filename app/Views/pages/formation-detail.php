<?php
/** Fiche formation. Attend $formation et $modules[] (avec leurs leçons). */
$themes  = ['cv' => 'CV', 'entretien' => 'Entretien', 'recrutement' => 'Recrutement', 'branding' => 'Personal branding'];
$niveaux = ['junior' => 'Junior', 'experimente' => 'Expérimenté', 'tous' => 'Tous niveaux'];
$types   = ['video' => ['Vidéo', 'fa-play'], 'quiz' => ['Quiz', 'fa-question'], 'document' => ['Document', 'fa-file-lines'], 'texte' => ['Texte', 'fa-align-left']];

$minutes  = static fn (int $m): string => $m >= 60 ? intdiv($m, 60) . ' h' . ($m % 60 ? ' ' . str_pad((string) ($m % 60), 2, '0', STR_PAD_LEFT) : '') : $m . ' min';
$plural   = static fn (int $n, string $word): string => $n . ' ' . $word . ($n > 1 ? 's' : '');
$lines    = static fn (?string $text): array => array_values(array_filter(array_map('trim', explode("\n", (string) $text))));

$nbLecons = array_sum(array_map(static fn (array $m): int => count($m['lecons']), $modules));
$totalMin = array_sum(array_map(static fn (array $m): int => (int) array_sum(array_column($m['lecons'], 'duree')), $modules));
$duree    = $totalMin > 0 ? $minutes($totalMin) : (string) ($formation['heures'] ?? '');

$prix      = (float) ($formation['prix'] ?? 0);
$dispo     = ($formation['statut'] ?? '') === 'disponible';
$objectifs = $lines($formation['objectifs'] ?? '');
$prerequis = $lines($formation['prerequis'] ?? '');
if ($objectifs === [] && empty($modules)) {
    $objectifs = ['Techniques pratiques issues du terrain', 'Méthodes adaptées au marché tunisien et francophone', 'Exercices et exemples concrets', 'Accès à vie au contenu'];
}
$inclus = array_filter([
    $duree !== '' ? $duree . ' de contenu' : '',
    $nbLecons > 0 ? $plural($nbLecons, 'leçon') : ((int) ($formation['modules_count'] ?? 0) > 0 ? $plural((int) $formation['modules_count'], 'chapitre') : ''),
    'Accès sur tous les appareils',
    'Accès à vie',
    ! empty($formation['has_quiz']) ? 'Quiz d’évaluation' : '',
    ! empty($formation['has_certificate']) ? 'Certificat de réussite' : '',
]);
$tags = array_filter([$themes[$formation['theme'] ?? ''] ?? '', $niveaux[$formation['niveau'] ?? ''] ?? '', ! empty($formation['is_populaire']) ? 'Populaire' : '']);
$email = ($settings['email'] ?? '') ?: 'yesminegharbipro@gmail.com';
?>
<section class="d-hero">
  <div class="v-in d-grid">
    <div>
      <nav class="p-crumbs" aria-label="Fil d’Ariane"><a href="<?= site_url('formations') ?>">Formations</a></nav>
      <h1><?= esc($formation['titre']) ?></h1>
      <?php if (! empty($formation['description_courte'])): ?><p class="v-lead"><?= esc($formation['description_courte']) ?></p><?php endif; ?>
      <p class="p-kind"><?= esc(implode(' · ', $tags)) ?></p>
    </div>
  </div>
</section>

<div class="d-body">
  <div class="v-in d-grid">
    <aside class="d-card">
      <?= view('partials/training-cover', ['f' => $formation]) ?>
      <div class="d-card-body">
        <p class="d-price"><?= $prix > 0 ? number_format($prix, 0, ',', ' ') . ' <small>TND</small>' : 'Gratuite' ?></p>
        <?php if ($dispo): ?>
        <a class="btn-primary p-wide" href="mailto:<?= esc($email) ?>?subject=<?= rawurlencode('Inscription : ' . $formation['titre']) ?>">S’inscrire par email</a>
        <?php else: ?>
        <p class="d-status">Bientôt disponible</p>
        <?php endif; ?>
        <ul class="p-checks">
          <?php foreach ($inclus as $item): ?><li><?= esc($item) ?></li><?php endforeach; ?>
        </ul>
        <p class="p-note">Une question ? <a href="<?= site_url('contact?sujet=formation') ?>">Écrivez-moi</a></p>
      </div>
    </aside>

    <div class="d-main">
      <?php if ($objectifs !== []): ?>
      <section>
        <h2>Ce que vous apprendrez</h2>
        <ul class="p-checks p-checks-2">
          <?php foreach ($objectifs as $o): ?><li><?= esc($o) ?></li><?php endforeach; ?>
        </ul>
      </section>
      <?php endif; ?>

      <?php if (! empty($formation['description_longue'])): ?>
      <section>
        <h2>La formation</h2>
        <div class="p-prose"><?= $formation['description_longue'] ?></div>
      </section>
      <?php endif; ?>

      <?php if (! empty($modules)): ?>
      <section>
        <h2>Programme</h2>
        <p><?= esc(implode(' · ', array_filter([$plural(count($modules), 'chapitre'), $nbLecons ? $plural($nbLecons, 'leçon') : '', $duree]))) ?></p>
        <div class="d-syllabus">
          <?php foreach ($modules as $i => $module): $mMin = (int) array_sum(array_column($module['lecons'], 'duree')); ?>
          <details<?= $i === 0 ? ' open' : '' ?>>
            <summary>
              <strong><?= esc($module['titre']) ?></strong>
              <span><?= $plural(count($module['lecons']), 'leçon') ?><?= $mMin ? ' · ' . $minutes($mMin) : '' ?></span>
              <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
            </summary>
            <ul>
              <?php foreach ($module['lecons'] as $lecon): [$type, $icon] = $types[$lecon['type']] ?? $types['video']; ?>
              <li>
                <i class="fa-solid <?= $icon ?>" role="img" aria-label="<?= $type ?>"></i>
                <span><?= esc($lecon['titre']) ?></span>
                <?php if ($lecon['is_free'] && ! empty($lecon['video_url'])): ?><a href="<?= esc($lecon['video_url']) ?>" target="_blank" rel="noopener">Voir l’aperçu</a>
                <?php elseif ($lecon['is_free']): ?><em>Gratuit</em><?php endif; ?>
                <?php if ($lecon['duree'] > 0): ?><small><?= (int) $lecon['duree'] ?> min</small><?php endif; ?>
              </li>
              <?php endforeach; ?>
            </ul>
          </details>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

      <?php if ($prerequis !== []): ?>
      <section>
        <h2>Prérequis</h2>
        <ul class="p-list"><?php foreach ($prerequis as $p): ?><li><?= esc($p) ?></li><?php endforeach; ?></ul>
      </section>
      <?php endif; ?>

      <?php if (! empty($formation['has_quiz']) || ! empty($formation['has_certificate'])): ?>
      <section class="d-extras">
        <?php if (! empty($formation['has_quiz'])): ?>
        <div><h3>Quiz d’évaluation</h3><p>Testez vos connaissances à chaque étape et mesurez votre progression tout au long de la formation.</p></div>
        <?php endif; ?>
        <?php if (! empty($formation['has_certificate'])): ?>
        <div><h3>Certificat de réussite</h3><p>Obtenez un certificat Yesmine Gharbi à la fin de cette formation, à valoriser sur LinkedIn et auprès de vos employeurs.</p></div>
        <?php endif; ?>
      </section>
      <?php endif; ?>
    </div>
  </div>
</div>
