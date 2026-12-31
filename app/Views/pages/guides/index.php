<section class="p-head">
  <div class="v-in">
    <h1><?= lang('Guides.heading') ?></h1>
    <p class="v-lead"><?= esc(lang('Guides.intro')) ?></p>
  </div>
</section>

<div class="g-index">
  <div class="v-in">
    <?php foreach ($groups as $key => $guides): ?>
    <section class="g-group" id="<?= $key ?>">
      <div>
        <?= view('partials/icon', ['name' => \App\Models\GuideModel::PARCOURS[$key]]) ?>
        <h2><?= esc(lang('Guides.' . $key)) ?></h2>
        <p><?= esc(lang('Guides.' . $key . '_text')) ?></p>
      </div>
      <?= view('partials/guide-list', ['guides' => $guides]) ?>
    </section>
    <?php endforeach; ?>
  </div>
</div>
