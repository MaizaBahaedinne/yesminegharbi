<link rel="stylesheet" href="<?= base_url('assets/css/career.css') . '?v=' . filemtime(FCPATH . 'assets/css/career.css') ?>">
<section class="p-head">
  <div class="v-in v-split">
    <div>
      <h1><?= lang('Career.landing_title') ?></h1>
      <p class="v-lead"><?= esc(lang('Career.intro')) ?></p>
      <a href="<?= site_url('mon-compte/profil-carriere') ?>" class="btn-primary"><?= esc(lang('Career.start')) ?></a>
      <p class="ck-hint"><?= esc(lang('Career.free')) ?></p>
    </div>
    <figure class="ck-sample">
      <figcaption><?= esc(lang('Career.sample_title')) ?></figcaption>
      <p><?= esc(lang('Career.q.s2')) ?></p>
      <span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span>
    </figure>
  </div>
</section>
<section class="v-section">
  <div class="v-in">
    <ol class="p-steps ck-three">
      <?php foreach (lang('Career.landing_steps') as $i => [$title, $text]): ?>
      <li><?= view('partials/icon', ['name' => ['edit', 'file', 'target'][$i]]) ?><h2><?= esc($title) ?></h2><p><?= esc($text) ?></p></li>
      <?php endforeach; ?>
    </ol>
    <p class="p-note"><?= esc(lang('Career.privacy')) ?></p>
  </div>
</section>
