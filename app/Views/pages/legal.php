<section class="p-head">
  <div class="v-in">
    <h1><?= esc($heading) ?></h1>
  </div>
</section>
<div class="g-index">
  <div class="v-in g-page">
    <nav class="g-toc" aria-label="<?= esc($heading) ?>">
      <ul><?php foreach ($toc as $id => $title): ?><li><a href="#<?= $id ?>"><?= esc($title) ?></a></li><?php endforeach; ?></ul>
    </nav>
    <div class="p-prose g-prose"><?= $html ?><p class="p-kind"><?= esc(lang('Legal.updated')) ?></p></div>
  </div>
</div>
