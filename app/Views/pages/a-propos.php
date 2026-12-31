<?php
/** Page À propos : CV en ligne. Textes dans app/Language/{fr,en,ar}/About.php. */
$t        = static fn (string $key) => lang('About.' . $key);
$email    = trim((string) ($settings['email'] ?? '')) ?: 'yesminegharbipro@gmail.com';
$linkedin = trim((string) ($settings['linkedin_url'] ?? '')) ?: 'https://www.linkedin.com/in/yesmine-gharbi/';
$cvUrl    = base_url('assets/cv/cv-yesmine-gharbi-' . service('request')->getLocale() . '.pdf');
$numbers  = array_filter([
    ['29 000+', $t('n_linkedin')],
    [$settings['instagram_followers'] ?? '', $t('n_instagram')],
    ['150', $t('n_clubs')],
    ['2021', $t('n_since')],
], static fn (array $n): bool => $n[0] !== '');
$person = [
    '@context' => 'https://schema.org', '@type' => 'Person', 'name' => 'Yesmine Gharbi',
    'jobTitle' => 'HR Content Creator', 'description' => $t('hook'), 'url' => site_url('a-propos'),
    'image' => base_url('assets/img/yesmine-hero.png'), 'email' => 'mailto:' . $email,
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Tunis', 'addressCountry' => 'TN'],
    'sameAs' => array_values(array_filter([$linkedin, $settings['instagram_url'] ?? '', $settings['tiktok_url'] ?? '', $settings['facebook_url'] ?? ''])),
    'knowsAbout' => $t('skills'),
];
?>
<script type="application/ld+json"><?= json_encode($person, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

<section class="v-hero a-hero">
  <div class="v-in">
    <div class="v-hero-copy">
      <h1><?= $t('h1') ?></h1>
      <p class="a-role"><?= esc($t('role')) ?></p>
      <p class="v-lead"><?= esc($t('hook')) ?></p>
      <div class="p-buttons">
        <a href="<?= site_url('contact') ?>" class="btn-primary"><?= esc($t('contact')) ?></a>
        <a href="<?= $cvUrl ?>" class="btn-secondary" download><?= esc($t('cv')) ?> (PDF)</a>
      </div>
    </div>
    <div class="v-hero-photo"><img src="<?= base_url('assets/img/yesmine-hero.png') ?>" width="707" height="1052" alt="Yesmine Gharbi" fetchpriority="high"></div>
  </div>
</section>

<section class="v-section v-tint">
  <div class="v-in p-story a-story">
    <h2><?= $t('story_title') ?></h2>
    <div><?php foreach ($t('story') as $paragraph): ?><p><?= esc($paragraph) ?></p><?php endforeach; ?></div>
  </div>
</section>

<section class="v-about">
  <div class="v-in">
    <h2 class="sr-only"><?= esc($t('numbers_title')) ?></h2>
    <ul class="v-numbers p-numbers">
      <?php foreach ($numbers as [$number, $label]): ?>
      <li><strong dir="ltr"><?= esc($number) ?></strong><?= esc($label) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="v-section">
  <div class="v-in">
    <div class="v-head"><h2><?= $t('do_title') ?></h2></div>
    <div class="a-offers">
      <?php foreach (['companies' => ['building', 'contact?sujet=collaboration-entreprise'], 'talents' => ['user', 'cv-ats']] as $key => [$icon, $path]): $offer = $t($key); ?>
      <div class="a-offer a-offer-<?= $key ?>">
        <?= view('partials/icon', ['name' => $icon]) ?>
        <h3><?= esc($offer['title']) ?></h3>
        <p><?= esc($offer['lead']) ?></p>
        <ul class="p-checks"><?php foreach ($offer['items'] as $item): ?><li><?= esc($item) ?></li><?php endforeach; ?></ul>
        <a href="<?= site_url($path) ?>" class="btn-primary"><?= esc($offer['cta']) ?></a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="v-section v-tint" id="parcours">
  <div class="v-in">
    <div class="v-head"><h2><?= $t('path_title') ?></h2></div>
    <ol class="a-path">
      <?php foreach ($t('path') as $step): ?>
      <li>
        <span class="a-dates"><?= esc($step['dates']) ?></span>
        <?= view('partials/entity-logo', ['logo' => $step['logo'], 'org' => $step['org']]) ?>
        <div>
          <h3><?= esc($step['title']) ?></h3>
          <p class="a-org"><?= esc($step['org']) ?></p>
          <p><?= esc($step['text']) ?></p>
        </div>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="v-about">
  <div class="v-in">
    <div class="v-head"><h2><?= $t('media_title') ?></h2></div>
    <ul class="a-media">
      <?php foreach ($t('media') as $item): ?>
      <li>
        <?= view('partials/entity-logo', ['logo' => $item['logo'], 'org' => $item['org']]) ?>
        <p><?= esc($item['title']) ?></p>
        <h3><?= esc($item['org']) ?></h3>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="v-section">
  <div class="v-in p-story">
    <h2><?= esc($t('skills_title')) ?></h2>
    <ul class="a-skills"><?php foreach ($t('skills') as $skill): ?><li><?= esc($skill) ?></li><?php endforeach; ?></ul>
  </div>
</section>

<section class="v-section v-tint">
  <div class="v-in a-two">
    <?php foreach (['edu', 'eng'] as $group): ?>
    <div>
      <h2><?= esc($t($group . '_title')) ?></h2>
      <ul class="a-rows">
        <?php foreach ($t($group) as $item): ?>
        <li>
          <?= view('partials/entity-logo', ['logo' => $item['logo'], 'org' => $item['org']]) ?>
          <div>
            <h3><?= esc($item['title']) ?></h3>
            <p class="a-org"><?= esc($item['org']) ?></p>
            <p><?= esc(trim($item['dates'] . ($item['text'] !== '' ? ' · ' . $item['text'] : ''))) ?></p>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="v-section a-final">
  <div class="v-in v-split">
    <h2><?= esc($t('final_title')) ?></h2>
    <div>
      <p><?= esc($t('final_text')) ?></p>
      <a href="mailto:<?= esc($email) ?>" class="p-mail" dir="ltr"><?= esc($email) ?></a>
      <div class="p-buttons">
        <a href="<?= site_url('contact') ?>" class="btn-primary"><?= esc($t('contact')) ?></a>
        <a href="<?= esc($linkedin) ?>" target="_blank" rel="noopener" class="btn-secondary"><?= esc($t('linkedin')) ?></a>
      </div>
    </div>
  </div>
</section>
