<?php
$content = html_entity_decode((string) $article['contenu'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
if (($article['slug'] ?? '') === 'checklist-diagnostic-linkedin') {
  $content = preg_replace('~</?blockquote\b[^>]*>~i', '', $content);
  $content = preg_replace_callback(
    '~(?<![\p{L}\d])([4-6]\.\s*[^<\r\n]{5,120}?\(/\d+\))~u',
    static fn (array $match): string => '<h2>' . $match[1] . '</h2>',
    $content
  );
  $content = preg_replace_callback(
    '~•\s*(.*?)(?=•|Problème majeur si score|<h2>|[4-6]\.\s|$)~su',
    static fn (array $match): string => '<p>• ' . trim($match[1]) . '</p>',
    $content
  );
  $content = preg_replace_callback(
    '~(Problème majeur si score\s*(?:&lt;|<)\s*\d+\s*:?)\s*(.*?)(?=<h2>|$)~isu',
    static fn (array $match): string => '<blockquote><strong>' . htmlspecialchars($match[1], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</strong> ' . trim($match[2]) . '</blockquote>',
    $content
  );
} else {
  $content = preg_replace('/\s*•\s*/u', '<br>• ', $content);
}
$content = \App\Models\NewsArticleModel::sanitizeContent($content);
?>
<article>
  <header class="p-head<?= $article['thumbnail'] ? ' p-head-over' : '' ?>">
    <div class="v-in p-read">
      <nav class="p-crumbs"><a href="<?= site_url('actualites') ?>"><?= esc(lang('Site.nav.news')) ?></a></nav>
      <h1><?= esc($article['titre']) ?></h1>
      <?php if (! empty($article['extrait'])): ?><p class="v-lead"><?= esc($article['extrait']) ?></p><?php endif; ?>
      <time datetime="<?= esc(date('c', strtotime($article['published_at']))) ?>"><?= esc(date('d/m/Y', strtotime($article['published_at']))) ?></time>
    </div>
  </header>

  <div class="p-article">
    <div class="v-in p-read">
      <?php if ($article['thumbnail']): ?><img class="p-cover" src="<?= base_url(esc($article['thumbnail'])) ?>" alt=""><?php endif; ?>
      <div class="p-prose news-article-content"><?= $content ?></div>

      <?php foreach ($videoUrls as $index => $videoUrl): ?>
      <iframe class="p-video" src="<?= esc('https://www.facebook.com/plugins/video.php?href=' . rawurlencode($videoUrl) . '&show_text=false&width=640') ?>" title="Vidéo Facebook <?= $index + 1 ?> : <?= esc($article['titre']) ?>" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
      <?php endforeach; ?>

      <a href="<?= site_url('actualites') ?>" class="btn-secondary">Tous les articles</a>
    </div>
  </div>
</article>
