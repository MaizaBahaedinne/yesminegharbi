<?php
$isArabic = ($siteLocale ?? 'fr') === 'ar';
$isEnglish = ($siteLocale ?? 'fr') === 'en';
$text = $isArabic ? [
  'journal' => 'المقالات', 'title' => 'الأخبار <em>والمقالات</em>',
  'intro' => 'أفكار عملية لتطوير مسارك المهني وتحسين التوظيف وجذب المواهب.',
  'empty_title' => 'قريباً ستُنشر المقالات الأولى', 'empty_text' => 'ستجدون هنا نصائح عملية وأخباراً ومقاطع فيديو.',
  'article' => 'مقال', 'video' => 'فيديو', 'videos' => 'فيديوهات', 'read' => 'اقرأ المقال',
] : [
  'journal' => 'Le journal', 'title' => 'Actualités et <em>articles</em>',
  'intro' => 'Des idées concrètes pour faire évoluer votre carrière, recruter et attirer les talents.',
  'empty_title' => 'Les premiers articles arrivent bientôt', 'empty_text' => 'Retrouvez ici des conseils de terrain, des actualités et des vidéos.',
  'article' => 'Article', 'video' => 'vidéo', 'videos' => 'vidéos', 'read' => 'Lire l’article',
];
if ($isEnglish) {
  $text = array_replace($text, [
    'journal' => 'The journal', 'title' => 'News and <em>articles</em>',
    'intro' => 'Practical ideas to grow your career, improve hiring, and attract talent.',
    'empty_title' => 'The first articles are coming soon', 'empty_text' => 'Find practical advice, news, and videos here.',
    'article' => 'Article', 'video' => 'video', 'videos' => 'videos', 'read' => 'Read article',
  ]);
}
?>
<section class="p-head">
  <div class="v-in">
    <h1><?= $text['title'] ?></h1>
    <p class="v-lead"><?= esc($text['intro']) ?></p>
  </div>
</section>

<section class="v-section">
  <div class="v-in">
    <?php if (empty($articles)): ?>
    <div class="p-empty">
      <h2><?= esc($text['empty_title']) ?></h2>
      <p><?= esc($text['empty_text']) ?></p>
      <a href="<?= site_url('ressources') ?>" class="btn-primary"><?= esc(lang('Site.vitrine.resources_link')) ?></a>
    </div>
    <?php else: ?>
    <div class="p-news">
      <?php foreach ($articles as $article):
        $videos = count(\App\Models\NewsArticleModel::videoUrlsFromStored($article['video_urls'] ?? ''));
      ?>
      <article>
        <a href="<?= site_url('actualites/' . \App\Models\NewsArticleModel::routeSlug($article['slug'])) ?>">
          <img src="<?= base_url(esc($article['thumbnail'] ?: 'assets/img/yesmine-hero.png')) ?>" alt="" loading="lazy">
          <div>
            <span class="p-kind"><time datetime="<?= esc(date('c', strtotime($article['published_at']))) ?>"><?= esc(date('d/m/Y', strtotime($article['published_at']))) ?></time><?= $videos ? ' · ' . $videos . ' ' . esc($videos > 1 ? $text['videos'] : $text['video']) : '' ?></span>
            <h2><?= esc($article['titre']) ?></h2>
            <p><?= esc($article['extrait'] ?: mb_substr(trim(strip_tags($article['contenu'])), 0, 180) . '…') ?></p>
          </div>
        </a>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
