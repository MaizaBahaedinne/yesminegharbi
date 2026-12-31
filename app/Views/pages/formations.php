<?php
$isArabic = ($siteLocale ?? 'fr') === 'ar';
$isEnglish = ($siteLocale ?? 'fr') === 'en';
$text = $isArabic ? [
  'all_trainings' => 'جميع <em>التدريبات</em>', 'intro' => 'تدريبات فيديو عملية مبنية على خبرة واقعية في مجال التوظيف.',
  'level' => 'المستوى', 'theme' => 'الموضوع', 'all' => 'الكل', 'junior' => 'مبتدئ', 'experienced' => 'ذو خبرة',
  'cv' => 'السيرة الذاتية', 'interview' => 'المقابلة', 'recruitment' => 'التوظيف', 'branding' => 'العلامة الشخصية',
  'none' => 'التدريبات الأولى قريباً', 'none_text' => 'في انتظار ذلك، الأدلة العملية وأدوات السيرة الذاتية متاحة مجاناً.',
  'empty' => 'لا توجد تدريبات تطابق عوامل التصفية.', 'show_all' => 'عرض جميع التدريبات',
  'available' => 'متاح', 'soon' => 'قريباً', 'popular' => 'الأكثر رواجاً', 'all_levels' => 'جميع المستويات',
  'modules' => 'وحدات', 'coming' => 'قريباً', 'notify' => 'أعلمني', 'access' => 'ابدأ الآن',
  'notifications' => 'الإشعارات', 'notify_title' => 'كن أول من يعلم عند الإطلاق',
  'notify_text' => 'تصل تدريبات جديدة قريباً. اترك بريدك الإلكتروني لتكون من أوائل المستفيدين.',
  'email' => 'بريدك الإلكتروني', 'notify_button' => 'أعلمني',
] : [
  'all_trainings' => 'Toutes les <em>formations</em>', 'intro' => "Des formations vidéo pratiques, conçues à partir de l'expérience réelle du recrutement.",
  'level' => 'Niveau', 'theme' => 'Thème', 'all' => 'Tous', 'junior' => 'Junior', 'experienced' => 'Expérimenté',
  'cv' => 'CV', 'interview' => 'Entretien', 'recruitment' => 'Recrutement', 'branding' => 'Personal Branding',
  'none' => 'Les premières formations arrivent bientôt', 'none_text' => 'En attendant, les guides pratiques et les outils CV sont déjà disponibles, gratuitement.',
  'empty' => 'Aucune formation ne correspond à vos filtres.', 'show_all' => 'Voir toutes les formations',
  'available' => 'Disponible', 'soon' => 'Bientôt', 'popular' => 'Populaire', 'all_levels' => 'Tous niveaux',
  'modules' => 'modules', 'coming' => 'À venir', 'notify' => 'Notifier', 'access' => 'Accéder',
  'notifications' => 'Notifications', 'notify_title' => "Soyez notifié·e à l'ouverture",
  'notify_text' => 'Les nouvelles formations arrivent bientôt. Laissez votre email pour y accéder en premier.',
  'email' => 'votre@email.com', 'notify_button' => 'Me notifier',
];
if ($isEnglish) {
  $text = array_replace($text, [
    'all_trainings' => 'All <em>training</em>', 'intro' => 'Practical video training built on real-world recruitment experience.',
    'level' => 'Level', 'theme' => 'Topic', 'all' => 'All', 'junior' => 'Junior', 'experienced' => 'Experienced',
    'cv' => 'CV', 'interview' => 'Interview', 'recruitment' => 'Recruitment', 'branding' => 'Personal branding',
    'none' => 'The first training courses are coming soon', 'none_text' => 'In the meantime, the practical guides and CV tools are already available for free.',
  'empty' => 'No training matches your filters.', 'show_all' => 'View all training',
    'available' => 'Available', 'soon' => 'Coming soon', 'popular' => 'Popular', 'all_levels' => 'All levels',
    'modules' => 'modules', 'coming' => 'Coming soon', 'notify' => 'Notify me', 'access' => 'Access',
    'notifications' => 'Notifications', 'notify_title' => 'Be notified when we launch',
    'notify_text' => 'New training is coming soon. Leave your email to get early access.',
    'email' => 'your@email.com', 'notify_button' => 'Notify me',
  ]);
}
$themes = ['cv' => $text['cv'], 'entretien' => $text['interview'], 'recrutement' => $text['recruitment'], 'branding' => $text['branding']];
$levels = ['junior' => $text['junior'], 'experimente' => $text['experienced']];
$current = ['niveau' => $active_niveau, 'theme' => $active_theme];
$filterUrl = static fn (string $key, string $value): string => '?' . http_build_query(array_merge($current, [$key => $value]));
?>
<section class="p-head">
  <div class="v-in">
    <h1><?= $text['all_trainings'] ?></h1>
    <p class="v-lead"><?= esc($text['intro']) ?></p>
    <?php if (! $catalogueEmpty): ?>
    <div class="p-filters">
      <?php foreach (['niveau' => [$text['level'], $levels], 'theme' => [$text['theme'], $themes]] as $key => [$label, $options]): ?>
      <nav class="p-filter" aria-label="<?= esc($label) ?>">
        <span><?= esc($label) ?></span>
        <?php foreach (['tous' => $text['all']] + $options as $value => $name): ?>
        <a href="<?= esc($filterUrl($key, $value)) ?>"<?= $current[$key] === $value ? ' aria-current="true"' : '' ?>><?= esc($name) ?></a>
        <?php endforeach; ?>
      </nav>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<section class="v-section">
  <div class="v-in">
    <?php if ($catalogueEmpty): ?>
    <div class="p-empty">
      <h2><?= esc($text['none']) ?></h2>
      <p><?= esc($text['none_text']) ?></p>
      <div class="p-buttons">
        <a href="<?= site_url('guides') ?>" class="btn-primary"><?= esc(lang('Guides.home_link')) ?></a>
        <a href="<?= site_url('cv-ats') ?>" class="btn-secondary"><?= esc(lang('Site.vitrine.cv_link')) ?></a>
      </div>
    </div>
    <?php elseif (empty($formations)): ?>
    <div class="p-empty">
      <h2><?= esc($text['empty']) ?></h2>
      <a href="<?= site_url('formations') ?>" class="btn-primary"><?= esc($text['show_all']) ?></a>
    </div>
    <?php else: ?>
    <div class="v-trainings">
      <?php foreach ($formations as $f):
        $tags = array_filter([$themes[$f['theme']] ?? ucfirst((string) $f['theme']), $levels[$f['niveau']] ?? $text['all_levels'], $f['is_populaire'] ? $text['popular'] : '']);
      ?>
      <?= view('partials/training-card', ['f' => $f, 'tags' => $tags]) ?>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<section class="v-newsletter">
  <div class="v-in v-split">
    <h2><?= esc($text['notify_title']) ?></h2>
    <div>
      <p><?= esc($text['notify_text']) ?></p>
      <form class="v-form" id="newsletterForm" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="tag" value="notif-formations">
        <input type="email" name="email" placeholder="<?= esc($text['email']) ?>" aria-label="Email" autocomplete="email" required>
        <button type="submit" class="btn-primary"><?= esc($text['notify_button']) ?></button>
        <div id="newsletterMsg" role="status"></div>
      </form>
    </div>
  </div>
</section>
