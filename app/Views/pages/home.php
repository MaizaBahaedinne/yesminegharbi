<?php
/**
 * View: pages/home.php
 * Données : $formations[], $ressources_free[], $ressources_premium[], $ressources_rh[],
 *           $partners[], $testimonials[], $settings[]
 */

$t = static fn (string $key): string => esc(lang('Site.vitrine.' . $key));
$h = static fn (string $key): string => esc(lang('Site.home.' . $key));
$price = static fn (array $item): string => (float) $item['prix'] > 0
    ? number_format((float) $item['prix'], 0, ',', ' ') . ' TND'
    : lang('Site.vitrine.premium');

$networks = array_filter([
    'Instagram' => ['instagram', 'social_instagram'],
    'TikTok'    => ['tiktok', 'social_tiktok'],
    'Facebook'  => ['facebook', 'social_facebook'],
    'LinkedIn'  => ['linkedin', 'social_linkedin'],
], static fn (array $n): bool => ! empty($settings[$n[0] . '_followers']) && ! empty($settings[$n[0] . '_url']));

$available = array_values(array_filter($formations, static fn (array $f): bool => $f['statut'] === 'disponible'));

// Three short, real next steps for each profile.
$profiles = [
    'candidates' => [
        'text'  => $h('candidates_text'),
        'cta'   => site_url('cv-ats'),
        'links' => [[site_url('cv-ats'), lang('Site.vitrine.cv_link'), lang('Site.home.free')]],
    ],
    'recruiters' => ['text' => $h('recruiters_text'), 'cta' => site_url('ressources'), 'links' => []],
    'companies'  => [
        'text'  => $h('companies_text'),
        'cta'   => site_url('contact'),
        'links' => [
            [site_url('entreprises'), lang('Site.home.company_1'), ''],
            [site_url('entreprises'), lang('Site.home.company_2'), ''],
            [site_url('entreprises'), lang('Site.home.company_4'), ''],
        ],
    ],
];
if ($available !== []) {
    $profiles['candidates']['links'][] = [site_url('formations/' . $available[0]['slug']), $available[0]['titre'], $price($available[0])];
}
$profiles['candidates']['links'][] = [site_url('ressources-gratuites'), lang('Site.home.free_resources_title'), lang('Site.home.free')];
foreach ($ressources_rh as $r) {
    $profiles['recruiters']['links'][] = [site_url('ressources/' . $r['slug']), $r['titre'], $r['is_premium'] ? $price($r) : lang('Site.home.free')];
}
$profiles['recruiters']['links'][] = [site_url('entreprises'), lang('Site.home.recruiter_3'), ''];
$profiles['recruiters']['links'][] = [site_url('actualites'), lang('Site.vitrine.news_link'), lang('Site.vitrine.read')];

// Illustration used when a training has no cover image.
$covers = [
    'cv'          => '<rect width="400" height="210" fill="#EA2E00"/><path d="M120 40h130l40 40v170H120z" fill="#fff"/><path d="M250 40v40h40z" fill="#f6c3b4"/><circle cx="160" cy="92" r="18" fill="#17332f"/><path d="M190 84h50M190 100h40M142 130h126M142 150h126M142 170h90M142 190h110" stroke="#17332f" stroke-width="7"/>',
    'entretien'   => '<rect width="400" height="210" fill="#17332f"/><path d="M60 50h170a16 16 0 0 1 16 16v60a16 16 0 0 1-16 16H120l-34 30v-30H60a16 16 0 0 1-16-16V66a16 16 0 0 1 16-16z" fill="#9DBDB8"/><path d="M210 100h130a16 16 0 0 1 16 16v44a16 16 0 0 1-16 16h-14v26l-30-26h-86a16 16 0 0 1-16-16v-44a16 16 0 0 1 16-16z" fill="#fff"/><path d="M74 82h130M74 106h90M224 130h100M224 150h60" stroke="#17332f" stroke-width="7"/>',
    'branding'    => '<rect width="400" height="210" fill="#9DBDB8"/><rect x="80" y="44" width="240" height="200" rx="14" fill="#fff"/><path d="M80 58a14 14 0 0 1 14-14h212a14 14 0 0 1 14 14v44H80z" fill="#17332f"/><circle cx="134" cy="104" r="32" fill="#EA2E00" stroke="#fff" stroke-width="7"/><path d="M184 124h100M104 160h180M104 182h130" stroke="#17332f" stroke-width="7"/>',
];
$covers['recrutement'] = $covers['branding'];
?>

<noscript><style>.v-panel[hidden]{display:block}</style></noscript>
<section class="v-hero">
  <div class="v-in v-hero-grid">
    <div class="v-hero-main">
      <h1><?= $t('question') ?></h1>
      <p class="v-lead"><?= $t('lead') ?></p>

      <div class="v-tabs" role="tablist" aria-label="<?= $t('profile_label') ?>">
        <?php foreach (array_keys($profiles) as $key): ?>
        <button type="button" class="v-tab" role="tab" id="tab-<?= $key ?>" aria-controls="panel-<?= $key ?>" aria-selected="<?= $key === 'candidates' ? 'true' : 'false' ?>"><?= $t('tab_' . $key) ?></button>
        <?php endforeach; ?>
      </div>
      <?php foreach ($profiles as $key => $profile): ?>
      <div class="v-panel" role="tabpanel" id="panel-<?= $key ?>" aria-labelledby="tab-<?= $key ?>"<?= $key === 'candidates' ? '' : ' hidden' ?>>
        <p><?= $profile['text'] ?></p>
        <ul>
          <?php foreach (array_slice($profile['links'], 0, 3) as [$url, $label, $note]): ?>
          <li><a href="<?= esc($url) ?>"><span><?= esc($label) ?></span><?php if ($note !== ''): ?><small><?= esc($note) ?></small><?php endif; ?></a></li>
          <?php endforeach; ?>
        </ul>
        <a href="<?= esc($profile['cta']) ?>" class="btn-primary"><?= $t('cta_' . $key) ?></a>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="v-portrait">
      <img src="<?= base_url('assets/img/yesmine-hero.png') ?>" width="707" height="1052" alt="Yesmine Gharbi" fetchpriority="high">
    </div>
  </div>
</section>

<section class="v-about" id="apropos">
  <div class="v-in v-split">
    <div>
      <h2><?= $h('about_title') ?></h2>
      <p class="v-role"><?= $h('about_role') ?></p>
      <p><?= $h('about_p1') ?></p>
    </div>
    <?php if ($networks !== []): ?>
    <ul class="v-numbers">
      <?php foreach ($networks as [$net, $label]): ?>
      <li><a href="<?= esc($settings[$net . '_url']) ?>" target="_blank" rel="noopener"><strong dir="ltr"><?= esc($settings[$net . '_followers']) ?></strong><?= $h($label) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </div>
</section>

<?php if ($formations !== []): ?>
<section class="v-section" id="formations">
  <div class="v-in">
    <div class="v-head">
      <h2><?= esc(strip_tags(lang('Site.home.training_title'))) ?></h2>
      <a href="<?= site_url('formations') ?>"><?= $t('trainings_link') ?></a>
    </div>
    <div class="v-trainings">
      <?php foreach ($formations as $f): ?>
      <a href="<?= site_url('formations/' . $f['slug']) ?>" class="v-training">
        <?php if (! empty($f['cover_image'])): ?>
        <img src="<?= base_url('assets/covers/' . esc($f['cover_image'], 'url')) ?>" alt="" loading="lazy">
        <?php else: ?>
        <svg viewBox="0 0 400 210" aria-hidden="true"><?= $covers[$f['theme']] ?? $covers['cv'] ?></svg>
        <?php endif; ?>
        <div class="v-training-body">
          <h3><?= esc($f['titre']) ?></h3>
          <p><?= esc($f['description_courte']) ?></p>
          <div class="v-meta">
            <span><?= (int) $f['modules_count'] > 1 ? (int) $f['modules_count'] . ' ' . $t('modules') : esc($f['heures']) ?></span>
            <strong><?= $f['statut'] === 'disponible' ? esc($price($f)) : $h('coming_soon') ?></strong>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="v-section v-tint" id="ressources">
  <div class="v-in">
    <div class="v-head">
      <h2><?= $t('resources_heading') ?></h2>
      <a href="<?= site_url('ressources') ?>"><?= $t('resources_link') ?></a>
    </div>
    <div class="v-resources">
      <a href="<?= site_url('cv-ats') ?>" class="v-card v-card-cv"><span><?= $t('cv_card') ?></span><small><?= $t('free_tool') ?></small></a>
      <?php foreach ($ressources_free as $r): ?>
      <button type="button" class="v-card v-card-free open-download" data-id="<?= (int) $r['id'] ?>" data-titre="<?= esc($r['titre']) ?>"><span><?= esc($r['titre']) ?></span><small><?= $h('free') ?></small></button>
      <?php endforeach; ?>
      <?php foreach ($ressources_premium as $r): ?>
      <a href="<?= site_url('ressources/' . $r['slug']) ?>" class="v-card"><span><?= esc($r['titre']) ?></span><small><?= esc($price($r)) ?></small></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if (! empty($partners)): ?>
<section class="v-section" id="entreprises">
  <div class="v-in">
    <div class="v-head">
      <h2><?= $h('partners_tag') ?></h2>
      <a href="<?= site_url('entreprises') ?>"><?= $t('partners_link') ?></a>
    </div>
    <ul class="v-logos">
      <?php foreach ($partners as $partner): ?>
      <li><img src="<?= base_url(esc($partner['logo'])) ?>" alt="<?= esc($partner['nom']) ?>" loading="lazy"></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<?php if (! empty($testimonials)): ?>
<section class="v-section v-tint" id="temoignages">
  <div class="v-in">
    <div class="v-head"><h2><?= $h('testimonials_title') ?></h2></div>
    <div class="v-quotes">
      <?php foreach ($testimonials as $testimonial): ?>
      <figure>
        <blockquote><?= esc($testimonial['quote']) ?></blockquote>
        <figcaption><strong><?= esc($testimonial['author_name']) ?></strong> <?= esc($testimonial['author_role']) ?></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="v-newsletter" id="newsletter">
  <div class="v-in v-split">
    <h2><?= $h('newsletter_title') ?></h2>
    <div>
      <p><?= $h('newsletter_text') ?></p>
      <form class="v-form" id="newsletterForm" novalidate>
        <?= csrf_field() ?>
        <input type="email" name="email" placeholder="<?= $h('search_placeholder') ?>" aria-label="Email" autocomplete="email" required>
        <button type="submit" class="btn-primary"><?= $h('subscribe') ?></button>
        <div id="newsletterMsg" role="status"></div>
      </form>
      <small><?= $h('no_spam') ?></small>
    </div>
  </div>
</section>
