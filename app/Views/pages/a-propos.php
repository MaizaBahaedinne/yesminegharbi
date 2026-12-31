<?php
/** Page À propos : CV en ligne. Contenu : App\Libraries\AboutPage (admin/about). Une liste vide masque sa partie. */
use App\Libraries\AboutPage;

$t        = static fn (string $key) => $about[$key];
$title    = static fn (string $key): string => AboutPage::accent($about[$key]);
$email    = trim((string) ($settings['email'] ?? '')) ?: 'yesminegharbipro@gmail.com';
$linkedin = trim((string) ($settings['linkedin_url'] ?? '')) ?: 'https://www.linkedin.com/in/yesmine-gharbi/';
$numbers  = AboutPage::numbers($about, $settings);
$photo    = AboutPage::photo();
[$width, $height] = @getimagesize(FCPATH . $photo) ?: [707, 1052];
$person = [
    '@context' => 'https://schema.org', '@type' => 'Person', 'name' => 'Yesmine Gharbi',
    'jobTitle' => 'HR Content Creator', 'description' => $t('hook'), 'url' => site_url('a-propos'),
    'image' => base_url($photo), 'email' => 'mailto:' . $email,
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Tunis', 'addressCountry' => 'TN'],
    'sameAs' => array_values(array_filter([$linkedin, $settings['instagram_url'] ?? '', $settings['tiktok_url'] ?? '', $settings['facebook_url'] ?? ''])),
    'knowsAbout' => $t('skills'),
];
?>
<script type="application/ld+json"><?= json_encode($person, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

<section class="v-hero a-hero">
  <div class="v-in">
    <div class="v-hero-copy">
      <h1><?= $title('h1') ?></h1>
      <p class="a-role"><?= esc($t('role')) ?></p>
      <p class="v-lead"><?= esc($t('hook')) ?></p>
      <div class="p-buttons">
        <a href="<?= site_url('contact') ?>" class="btn-primary"><?= esc($t('contact')) ?></a>
      </div>
    </div>
    <div class="v-hero-photo"><img src="<?= base_url($photo) ?>" width="<?= $width ?>" height="<?= $height ?>" alt="Yesmine Gharbi" fetchpriority="high"></div>
  </div>
</section>

<?php if ($t('story')): ?>
<section class="v-section v-tint">
  <div class="v-in p-story a-story">
    <h2><?= $title('story_title') ?></h2>
    <div><?php foreach ($t('story') as $paragraph): ?><p><?= esc($paragraph) ?></p><?php endforeach; ?></div>
  </div>
</section>
<?php endif; ?>

<?php if ($numbers): ?>
<section class="v-about">
  <div class="v-in">
    <h2 class="sr-only"><?= $title('numbers_title') ?></h2>
    <ul class="v-numbers p-numbers">
      <?php foreach ($numbers as $number): ?>
      <li><strong dir="ltr"><?= esc($number['value']) ?></strong><?= esc($number['label']) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<section class="v-section">
  <div class="v-in">
    <div class="v-head"><h2><?= $title('do_title') ?></h2></div>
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

<?php if ($t('path')): ?>
<section class="v-section v-tint" id="parcours">
  <div class="v-in">
    <div class="v-head"><h2><?= $title('path_title') ?></h2></div>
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
<?php endif; ?>

<?php if ($t('media')): ?>
<section class="v-about">
  <div class="v-in">
    <div class="v-head"><h2><?= $title('media_title') ?></h2></div>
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
<?php endif; ?>

<?php if ($t('skills')): ?>
<section class="v-section">
  <div class="v-in p-story">
    <h2><?= $title('skills_title') ?></h2>
    <ul class="a-skills"><?php foreach ($t('skills') as $skill): ?><li><?= esc($skill) ?></li><?php endforeach; ?></ul>
  </div>
</section>
<?php endif; ?>

<?php if ($t('edu') || $t('eng')): ?>
<section class="v-section v-tint">
  <div class="v-in a-two">
    <?php foreach (['edu', 'eng'] as $group): if (! $t($group)) { continue; } ?>
    <div>
      <h2><?= $title($group . '_title') ?></h2>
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
<?php endif; ?>

<section class="v-section a-final">
  <div class="v-in v-split">
    <h2><?= $title('final_title') ?></h2>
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
