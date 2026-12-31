<?php
$isArabic = ($siteLocale ?? 'fr') === 'ar';
$isEnglish = ($siteLocale ?? 'fr') === 'en';
$text = $isArabic ? [
  'all_resources' => 'جميع الموارد', 'resources' => 'كل <em>الموارد</em>', 'filters' => 'التصفية', 'intro' => 'أدلة وقوالب ومنهجيات جاهزة للاستخدام. صفِّ النتائج حسب ما تبحث عنه.',
  'access' => 'الوصول', 'type' => 'النوع', 'topic' => 'الموضوع', 'all' => 'الكل',
  'free' => 'مجاني', 'premium' => 'مميز', 'empty' => 'لا توجد موارد تطابق عوامل التصفية.',
  'download' => 'تحميل', 'buy' => 'شراء', 'view' => 'عرض', 'free_badge' => 'مجاني',
  'types' => ['atelier' => 'ورشة', 'methode' => 'منهجية', 'guide' => 'دليل', 'template' => 'قالب', 'checklist' => 'قائمة تحقق', 'kit' => 'حزمة'],
  'topics' => ['carriere' => 'المسار المهني', 'recherche-emploi' => 'البحث عن عمل', 'cv-candidature' => 'السيرة الذاتية والترشح', 'linkedin-branding' => 'لينكدإن والعلامة الشخصية', 'recrutement-rh' => 'التوظيف والموارد البشرية', 'marque-employeur' => 'العلامة كجهة عمل', 'apprentissage-formation' => 'التعلم والتدريب', 'ia-carriere' => 'الذكاء الاصطناعي والمسار المهني'],
  'badges' => ['populaire' => 'الأكثر رواجاً', 'nouveau' => 'جديد', 'premium' => 'مميز', 'gratuit' => 'مجاني'],
] : [
  'all_resources' => 'Toutes les ressources', 'resources' => 'Des ressources <em>prêtes à l’emploi</em>', 'filters' => 'Filtres', 'intro' => 'Guides, modèles et méthodes à utiliser tout de suite. Filtrez selon ce que vous cherchez.',
  'access' => 'Accès', 'type' => 'Type', 'topic' => 'Thématique', 'all' => 'Tous',
  'free' => 'Gratuit', 'premium' => 'Premium', 'empty' => 'Aucune ressource ne correspond à vos filtres.',
  'download' => 'Télécharger', 'buy' => 'Acheter', 'view' => 'Consulter', 'free_badge' => 'Gratuit',
  'types' => [], 'topics' => [], 'badges' => [],
];
if ($isEnglish) {
  $text = array_replace($text, [
    'all_resources' => 'All resources', 'resources' => 'Resources <em>ready to use</em>', 'filters' => 'Filters', 'intro' => 'Guides, templates, and methods you can use right away. Filter to find what you need.',
    'access' => 'Access', 'type' => 'Type', 'topic' => 'Topic', 'all' => 'All',
    'free' => 'Free', 'premium' => 'Premium', 'empty' => 'No resources match your filters.',
    'download' => 'Download', 'buy' => 'Buy', 'view' => 'View', 'free_badge' => 'Free',
    'types' => ['atelier' => 'Workshop', 'methode' => 'Method', 'guide' => 'Guide', 'template' => 'Template', 'checklist' => 'Checklist', 'kit' => 'Kit'],
    'topics' => ['carriere' => 'Career', 'recherche-emploi' => 'Job search', 'cv-candidature' => 'CV & applications', 'linkedin-branding' => 'LinkedIn & personal branding', 'recrutement-rh' => 'Recruitment & HR', 'marque-employeur' => 'Employer brand', 'apprentissage-formation' => 'Learning & training', 'ia-carriere' => 'AI & careers'],
    'badges' => ['populaire' => 'Popular', 'nouveau' => 'New', 'premium' => 'Premium', 'gratuit' => 'Free'],
  ]);
}
$filters = [
    'access'     => $active_access ?? 'tous',
    'type'       => $active_type ?? 'tous',
    'thematique' => $active_thematique ?? 'tous',
];
$filterUrl = static fn (string $key, string $value): string => '?' . http_build_query(array_merge($filters, [$key => $value]));
$typeLabels = array_replace(\App\Models\RessourceModel::TYPES, $text['types']);
$filterGroups = [
    'access'     => [$text['access'], ['gratuit' => $text['free'], 'premium' => $text['premium']]],
    'type'       => [$text['type'], $typeLabels],
    'thematique' => [$text['topic'], array_replace(\App\Models\RessourceModel::THEMATIQUES, $text['topics'])],
];
foreach ($filterGroups as $key => [$label, $options]) {
    $filterGroups[$key][1] = array_intersect_key($options, array_flip($available[$key]));
}
$filterGroups = array_filter($filterGroups, static fn (array $group): bool => count($group[1]) > 1);
$activeCount = count(array_filter($filters, static fn (string $v): bool => $v !== 'tous'));
?>
<section class="p-head">
  <div class="v-in">
    <h1><?= $text['resources'] ?></h1>
    <p class="v-lead"><?= esc($text['intro']) ?></p>
  </div>
</section>

<section class="v-section">
  <div class="v-in p-catalogue">
    <details class="p-side" open>
      <summary><i class="fa-solid fa-sliders" aria-hidden="true"></i> <?= esc($text['filters']) ?><?= $activeCount ? ' (' . $activeCount . ')' : '' ?></summary>
      <?php foreach ($filterGroups as $key => [$label, $options]): ?>
      <nav aria-label="<?= esc($label) ?>">
        <h2><?= esc($label) ?></h2>
        <?php foreach (['tous' => $text['all']] + $options as $value => $name): ?>
        <a href="<?= esc($filterUrl($key, $value)) ?>"<?= $filters[$key] === $value ? ' aria-current="true"' : '' ?>><?= esc($name) ?></a>
        <?php endforeach; ?>
      </nav>
      <?php endforeach; ?>
    </details>

    <?php if (empty($resources)): ?>
    <div class="p-empty">
      <h2><?= esc($text['empty']) ?></h2>
      <a href="<?= site_url('ressources') ?>" class="btn-primary"><?= esc($text['all_resources']) ?></a>
    </div>
    <?php else: ?>
    <div class="p-resources">
      <?php foreach ($resources as $r):
        $premium = ! empty($r['is_premium']);
        $url     = site_url($r['url'] ?? 'ressources/' . ($r['slug'] ?? ''));
        $kind    = [$typeLabels[$r['type']] ?? ucfirst((string) $r['type'])];
        if ($premium && in_array($r['tag_badge'] ?? '', ['populaire', 'nouveau'], true)) {
            $kind[] = $text['badges'][$r['tag_badge']] ?? ucfirst($r['tag_badge']);
        }
      ?>
      <article class="p-resource<?= $premium ? '' : ' is-free' ?>">
        <div class="p-resource-top"><?= view('partials/icon', ['name' => ['atelier' => 'video', 'methode' => 'route', 'guide' => 'book', 'template' => 'file', 'checklist' => 'check', 'kit' => 'box'][$r['type']] ?? 'file']) ?><span class="p-kind"><?= esc(implode(' · ', $kind)) ?></span></div>
        <h2><a href="<?= esc($url) ?>"><?= esc($r['titre']) ?></a></h2>
        <p><?= esc($r['description_courte']) ?></p>
        <div class="v-meta">
          <strong><?= esc(! $premium ? $text['free'] : ((float) $r['prix'] > 0 ? number_format((float) $r['prix'], 0, ',', ' ') . ' TND' : $text['premium'])) ?></strong>
          <?php if (isset($r['url'])): ?>
          <a class="p-action" href="<?= esc($url) ?>"><?= esc($text['view']) ?></a>
          <?php elseif (! $premium && empty($isLoggedIn)): ?>
          <button type="button" class="p-action open-download" data-id="<?= (int) $r['id'] ?>" data-titre="<?= esc($r['titre']) ?>"><?= esc($text['download']) ?></button>
          <?php elseif (! $premium && in_array((int) $r['id'], $ownedResourceIds ?? [], true)): ?>
          <a class="p-action" href="<?= site_url('ressources/download/' . ($r['slug'] ?? '')) ?>"><?= esc($text['download']) ?></a>
          <?php else: ?>
          <a class="p-action" href="<?= esc($url) ?>"><?= esc($text['view']) ?></a>
          <?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<script>if (window.innerWidth < 901) document.querySelector('.p-side').open = false;</script>
