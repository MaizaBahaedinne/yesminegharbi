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

// Sans ressource RH publiée, le bouton des recruteurs mène au contact plutôt qu'à une page vide.
$ctaLabels = ['recruiters' => $ressources_rh !== [] ? 'cta_recruiters' : 'cta_recruiters_contact'];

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
        'links' => [[site_url('cv-ats'), lang('Site.vitrine.cv_link'), lang('Site.home.free')], [site_url('profil-carriere'), lang('Career.name'), lang('Site.home.free')]],
    ],
    'recruiters' => ['text' => $h('recruiters_text'), 'cta' => site_url($ressources_rh !== [] ? 'ressources?thematique=recrutement-rh' : 'contact?sujet=collaboration-entreprise'), 'links' => []],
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

?>

<noscript><style>.v-panel[hidden]{display:block}</style></noscript>
<section class="v-hero">
  <div class="v-in v-hero-grid">
    <div class="v-hero-copy">
      <h1><?= lang('Site.vitrine.hero') ?></h1>
      <p class="v-lead"><?= $t('lead') ?></p>
    </div>
    <div class="v-hero-photo"><img src="<?= base_url('assets/img/yesmine-hero.png') ?>" width="707" height="1052" alt="Yesmine Gharbi" fetchpriority="high"></div>
    <div class="v-hero-main">
      <h2><?= $t('question') ?></h2>
      <div class="v-tabs" role="tablist" aria-label="<?= $t('profile_label') ?>">
        <?php foreach (array_keys($profiles) as $key): ?>
        <button type="button" class="v-tab" role="tab" id="tab-<?= $key ?>" aria-controls="panel-<?= $key ?>" aria-selected="<?= $key === 'candidates' ? 'true' : 'false' ?>"><?= view('partials/icon', ['name' => ['candidates' => 'user', 'recruiters' => 'users', 'companies' => 'building'][$key]]) ?><?= $t('tab_' . $key) ?></button>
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
        <a href="<?= esc($profile['cta']) ?>" class="btn-primary"><?= $t($ctaLabels[$key] ?? 'cta_' . $key) ?></a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="v-about" id="apropos">
  <div class="v-in v-split">
    <div>
      <h2><?= lang('Site.home.hero_title') ?></h2>
      <p><?= $h('about_p1') ?></p>
    </div>
    <?php if ($networks !== []): ?>
    <ul class="v-numbers">
      <?php foreach ($networks as $name => [$net]): ?>
      <li><a href="<?= esc($settings[$net . '_url']) ?>" target="_blank" rel="noopener" aria-label="<?= esc($name . ' : ' . $settings[$net . '_followers']) ?>"><i class="fa-brands fa-<?= ['linkedin' => 'linkedin-in', 'facebook' => 'facebook-f'][$net] ?? $net ?>" aria-hidden="true"></i><strong dir="ltr"><?= esc($settings[$net . '_followers']) ?></strong></a></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </div>
</section>

<section class="v-section v-tint" id="profil-carriere">
  <div class="v-in v-split">
    <div>
      <h2><?= lang('Career.home_title') ?></h2>
      <p class="v-lead"><?= esc(lang('Career.landing_intro')) ?></p>
      <a href="<?= site_url('profil-carriere') ?>" class="btn-primary"><?= esc(lang('Career.home_link')) ?></a>
    </div>
    <?= view('partials/career-demo') ?>
  </div>
</section>

<section class="v-section" id="guides">
  <div class="v-in">
    <div class="v-head">
      <h2><?= lang('Guides.heading') ?></h2>
      <a href="<?= site_url('guides') ?>"><?= esc(lang('Guides.home_link')) ?></a>
    </div>
    <ul class="g-home">
      <?php foreach (\App\Models\GuideModel::PARCOURS as $key => $icon): ?>
      <li><a href="<?= site_url('guides') . '#' . $key ?>"><?= view('partials/icon', ['name' => $icon]) ?><?= esc(lang('Guides.' . $key)) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?php if ($formations !== []): ?>
<section class="v-section" id="formations">
  <div class="v-in">
    <div class="v-head">
      <h2><?= lang('Site.home.training_title') ?></h2>
      <a href="<?= site_url('formations') ?>"><?= $t('trainings_link') ?></a>
    </div>
    <div class="v-trainings">
      <?php foreach ($formations as $f): ?>
      <?= view('partials/training-card', ['f' => $f]) ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="v-section v-tint" id="ressources">
  <div class="v-in">
    <div class="v-head">
      <h2><?= lang('Site.vitrine.resources_heading') ?></h2>
      <a href="<?= site_url('ressources') ?>"><?= $t('resources_link') ?></a>
    </div>
    <div class="v-resources">
      <a href="<?= site_url('cv-ats') ?>" class="v-card v-card-cv"><span><?= $t('cv_card') ?></span><small><?= $t('free_tool') ?></small></a>
      <a href="<?= site_url('profil-carriere') ?>" class="v-card v-card-cv"><span><?= esc(lang('Career.menu_career')) ?></span><small><?= $t('free_tool') ?></small></a>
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
      <h2><?= lang('Site.home.partners_tag') ?></h2>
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
    <div class="v-head"><h2><?= lang('Site.home.testimonials_title') ?></h2></div>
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
    <h2><?= lang('Site.home.newsletter_title') ?></h2>
    <div>
      <p><?= $h('newsletter_text') ?></p>
      <form class="v-form" id="newsletterForm" novalidate>
        <?= csrf_field() ?>
        <input type="email" name="email" placeholder="<?= $h('search_placeholder') ?>" aria-label="Email" autocomplete="email" required>
        <button type="submit" class="btn-primary"><?= $h('subscribe') ?></button>
        <div id="newsletterMsg" role="status"></div>
      </form>
      <small><?= $h('no_spam') ?> <a href="<?= site_url('confidentialite') ?>"><?= esc(lang('Site.footer.privacy')) ?></a></small>
    </div>
  </div>
</section>
