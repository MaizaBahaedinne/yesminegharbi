<?php
$isArabic = ($siteLocale ?? 'fr') === 'ar';
$isEnglish = ($siteLocale ?? 'fr') === 'en';
$text = $isArabic ? [
  'all_trainings' => 'جميع التدريبات', 'intro' => 'تدريبات فيديو عملية مبنية على خبرة واقعية في مجال التوظيف.',
  'level' => 'المستوى', 'theme' => 'الموضوع', 'all' => 'الكل', 'junior' => 'مبتدئ', 'experienced' => 'ذو خبرة',
  'cv' => 'السيرة الذاتية', 'interview' => 'المقابلة', 'recruitment' => 'التوظيف', 'branding' => 'العلامة الشخصية',
  'empty' => 'لا توجد تدريبات تطابق عوامل التصفية.', 'show_all' => 'عرض جميع التدريبات',
  'available' => 'متاح', 'soon' => 'قريباً', 'popular' => 'الأكثر رواجاً', 'all_levels' => 'جميع المستويات',
  'modules' => 'وحدات', 'coming' => 'قريباً', 'notify' => 'أعلمني ←', 'access' => 'ابدأ الآن ←',
  'notifications' => 'الإشعارات', 'notify_title' => 'كن أول من يعلم عند الإطلاق',
  'notify_text' => 'تصل تدريبات جديدة قريباً. اترك بريدك الإلكتروني لتكون من أوائل المستفيدين.',
  'email' => 'بريدك الإلكتروني', 'notify_button' => 'أعلمني',
] : [
  'all_trainings' => 'Toutes les formations', 'intro' => "Des formations vidéo pratiques, conçues à partir de l'expérience réelle du recrutement.",
  'level' => 'Niveau', 'theme' => 'Thème', 'all' => 'Tous', 'junior' => 'Junior', 'experienced' => 'Expérimenté',
  'cv' => 'CV', 'interview' => 'Entretien', 'recruitment' => 'Recrutement', 'branding' => 'Personal Branding',
  'empty' => 'Aucune formation ne correspond à vos filtres.', 'show_all' => 'Voir toutes les formations',
  'available' => 'Disponible', 'soon' => 'Bientôt', 'popular' => 'Populaire', 'all_levels' => 'Tous niveaux',
  'modules' => 'modules', 'coming' => 'À venir', 'notify' => 'Notifier →', 'access' => 'Accéder →',
  'notifications' => 'Notifications', 'notify_title' => "Soyez notifié·e à l'ouverture",
  'notify_text' => 'Les nouvelles formations arrivent bientôt. Laissez votre email pour y accéder en premier.',
  'email' => 'votre@email.com', 'notify_button' => 'Me notifier',
];
if ($isEnglish) {
  $text = array_replace($text, [
    'all_trainings' => 'All training', 'intro' => 'Practical video training built on real-world recruitment experience.',
    'level' => 'Level', 'theme' => 'Topic', 'all' => 'All', 'junior' => 'Junior', 'experienced' => 'Experienced',
    'cv' => 'CV', 'interview' => 'Interview', 'recruitment' => 'Recruitment', 'branding' => 'Personal branding',
    'empty' => 'No training matches your filters.', 'show_all' => 'View all training',
    'available' => 'Available', 'soon' => 'Coming soon', 'popular' => 'Popular', 'all_levels' => 'All levels',
    'modules' => 'modules', 'coming' => 'Coming soon', 'notify' => 'Notify me →', 'access' => 'Access →',
    'notifications' => 'Notifications', 'notify_title' => 'Be notified when we launch',
    'notify_text' => 'New training is coming soon. Leave your email to get early access.',
    'email' => 'your@email.com', 'notify_button' => 'Notify me',
  ]);
}
$themeLabels = ($isArabic || $isEnglish) ? ['cv' => $text['cv'], 'entretien' => $text['interview'], 'recrutement' => $text['recruitment'], 'branding' => $text['branding']] : [];
$iconesFormation = [
    'cv'          => '<i class="fa-solid fa-file-lines" aria-hidden="true"></i>',
    'entretien'   => '<i class="fa-solid fa-microphone" aria-hidden="true"></i>',
    'recrutement' => '<i class="fa-solid fa-briefcase" aria-hidden="true"></i>',
    'branding'    => '<i class="fa-solid fa-link" aria-hidden="true"></i>',
];

// Dégradés par thème
$coverGradients = [
    'cv'          => ['#EA2E00','#FF6B3D'],
    'entretien'   => ['#17332F','#2F4C47'],
    'recrutement' => ['#C49A3C','#E8C060'],
    'branding'    => ['#9DBDB8','#4A8F89'],
];
// Icônes SVG par thème
$coverIcons = [
    'cv' => '<svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
    'entretien' => '<svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>',
    'recrutement' => '<svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
    'branding' => '<svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>',
];
?>

<!-- PAGE HEADER -->
<div class="page-header">
  <div class="page-header-inner">
    <span class="section-tag"><?= esc($text['all_trainings']) ?></span>
    <h1><?= esc($text['all_trainings']) ?></h1>
    <p><?= esc($text['intro']) ?></p>
  </div>
</div>

<section>
  <!-- Filtres -->
  <div class="filter-area">
    <div class="filter-row">
      <span class="filter-label"><?= esc($text['level']) ?> :</span>
      <a href="?niveau=tous&theme=<?= esc($active_theme) ?>" class="filter-btn <?= $active_niveau === 'tous' ? 'active' : '' ?>"><?= esc($text['all']) ?></a>
      <a href="?niveau=junior&theme=<?= esc($active_theme) ?>" class="filter-btn <?= $active_niveau === 'junior' ? 'active' : '' ?>"><?= esc($text['junior']) ?></a>
      <a href="?niveau=experimente&theme=<?= esc($active_theme) ?>" class="filter-btn <?= $active_niveau === 'experimente' ? 'active' : '' ?>"><?= esc($text['experienced']) ?></a>
    </div>
    <div class="filter-row" style="margin-top:10px">
      <span class="filter-label"><?= esc($text['theme']) ?> :</span>
      <a href="?niveau=<?= esc($active_niveau) ?>&theme=tous"          class="filter-btn <?= $active_theme === 'tous' ? 'active' : '' ?>"><?= esc($text['all']) ?></a>
      <a href="?niveau=<?= esc($active_niveau) ?>&theme=cv"            class="filter-btn <?= $active_theme === 'cv' ? 'active' : '' ?>"><?= esc($text['cv']) ?></a>
      <a href="?niveau=<?= esc($active_niveau) ?>&theme=entretien"     class="filter-btn <?= $active_theme === 'entretien' ? 'active' : '' ?>"><?= esc($text['interview']) ?></a>
      <a href="?niveau=<?= esc($active_niveau) ?>&theme=recrutement"   class="filter-btn <?= $active_theme === 'recrutement' ? 'active' : '' ?>"><?= esc($text['recruitment']) ?></a>
      <a href="?niveau=<?= esc($active_niveau) ?>&theme=branding"      class="filter-btn <?= $active_theme === 'branding' ? 'active' : '' ?>"><?= esc($text['branding']) ?></a>
    </div>
  </div>

  <!-- Grille -->
  <?php if (empty($formations)): ?>
  <div style="text-align:center;padding:60px 0;color:var(--gris)">
    <p><?= esc($text['empty']) ?></p>
    <a href="<?= site_url('formations') ?>" class="btn-sm" style="margin-top:16px;display:inline-block"><?= esc($text['show_all']) ?></a>
  </div>
  <?php else: ?>
  <div class="formations-grid">
    <?php foreach ($formations as $f): ?>
    <div class="formation-card">
      <div class="formation-thumb">
        <?php if (!empty($f['cover_image'])): ?>
          <img src="<?= base_url('assets/covers/' . esc($f['cover_image'])) ?>" alt="<?= esc($f['titre']) ?>" style="width:100%;height:100%;object-fit:cover;display:block">
        <?php else:
          $g = $coverGradients[$f['theme']] ?? ['#EA2E00','#FF6B3D'];
          $ico = $coverIcons[$f['theme']] ?? $coverIcons['cv'];
          $shortTitle = mb_strlen($f['titre']) > 30 ? mb_substr($f['titre'],0,30).'…' : $f['titre'];
        ?>
          <div style="width:100%;height:100%;background:linear-gradient(135deg,<?= $g[0] ?>,<?= $g[1] ?>);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;padding:20px">
            <?= $ico ?>
            <span style="color:rgba(255,255,255,.95);font-family:'Instrument Sans','Noto Sans Arabic',sans-serif;font-size:14px;font-weight:700;text-align:center;line-height:1.3"><?= esc($shortTitle) ?></span>
          </div>
        <?php endif; ?>
        <?php if ($f['statut'] === 'disponible'): ?>
          <span class="formation-badge badge-disponible"><?= esc($text['available']) ?></span>
        <?php else: ?>
          <span class="formation-badge badge-bientot"><?= esc($text['soon']) ?></span>
        <?php endif; ?>
        <?php if ($f['is_populaire']): ?>
          <span class="formation-badge" style="left:auto;right:12px;background:var(--or);color:white"><i class="fa-solid fa-star" aria-hidden="true"></i> <?= esc($text['popular']) ?></span>
        <?php endif; ?>
      </div>
      <div class="formation-body">
        <div class="formation-meta">
          <span class="tag"><?= esc($themeLabels[$f['theme']] ?? ($f['theme'] === 'branding' ? $text['branding'] : ucfirst($f['theme']))) ?></span>
          <span class="tag"><?= esc($f['niveau'] === 'tous' ? $text['all_levels'] : (($isArabic || $isEnglish) ? ($f['niveau'] === 'junior' ? $text['junior'] : $text['experienced']) : ucfirst($f['niveau']))) ?></span>
        </div>
        <h3><?= esc($f['titre']) ?></h3>
        <p><?= esc($f['description_courte']) ?></p>
        <div style="display:flex;gap:12px;margin-bottom:16px;font-size:13px;color:var(--gris)">
          <span><i class="fa-solid fa-clapperboard" aria-hidden="true"></i> <?= (int)$f['modules_count'] ?> <?= esc($text['modules']) ?></span>
          <span><i class="fa-solid fa-stopwatch" aria-hidden="true"></i> <?= esc($f['heures']) ?></span>
        </div>
        <div class="formation-footer">
          <?php if ($f['statut'] === 'bientot'): ?>
            <div class="prix" style="color:var(--gris)"><?= esc($text['coming']) ?></div>
            <a href="<?= site_url('formations/' . $f['slug']) ?>" class="btn-sm" style="border-color:var(--beige-dark);color:var(--gris)"><?= esc($text['notify']) ?></a>
          <?php else: ?>
            <div class="prix"><?= number_format((float)$f['prix'], 0) ?> TND <span>· <?= (int)$f['modules_count'] ?> <?= esc($text['modules']) ?></span></div>
            <a href="<?= site_url('formations/' . $f['slug']) ?>" class="btn-sm"><?= esc($text['access']) ?></a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<!-- CTA NOTIFICATION -->
<div class="cta-final">
  <span class="section-tag"><?= esc($text['notifications']) ?></span>
  <h2><?= esc($text['notify_title']) ?></h2>
  <p><?= esc($text['notify_text']) ?></p>
  <form class="newsletter-form" id="newsletterForm" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="tag" value="notif-formations">
    <input type="email" name="email" placeholder="<?= esc($text['email']) ?>" required>
    <button type="submit"><?= esc($text['notify_button']) ?></button>
  </form>
  <div id="newsletterMsg" style="margin-top:10px;font-size:14px;font-weight:600"></div>
</div>
