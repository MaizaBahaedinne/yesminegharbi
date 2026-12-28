<?php $button = '<a href="' . site_url('mon-compte/profil-carriere') . '" class="btn-primary">' . esc(lang($hasProfile ? 'Career.landing_open' : 'Career.landing_start')) . '</a>'; ?>
<section class="p-head">
  <div class="v-in v-split">
    <div>
      <h1><?= lang('Career.landing_title') ?></h1>
      <p class="v-lead"><?= esc(lang('Career.landing_intro')) ?></p>
      <?= $button ?>
      <p class="p-note"><?= esc(lang('Career.good')[0]) ?></p>
    </div>
    <?= view('partials/career-demo') ?>
  </div>
</section>

<section class="v-section v-tint">
  <div class="v-in">
    <h2><?= lang('Career.reveal_title') ?></h2>
    <ul class="p-reveal">
      <?php foreach (lang('Career.reveal') as $i => [$key, $title, $text]): ?>
      <li><?= view('partials/icon', ['name' => ['user', 'box', 'target'][$i]]) ?><h3><?= esc($title) ?></h3><p><?= esc($text) ?></p><blockquote><?= esc(lang('Career.q.' . $key)) ?></blockquote></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="v-section">
  <div class="v-in">
    <h2 style="margin-bottom:34px"><?= esc(lang('Career.how_title')) ?></h2>
    <ol class="p-steps" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr))">
      <?php foreach (lang('Career.landing_steps') as $i => [$title, $text]): ?>
      <li><?= view('partials/icon', ['name' => ['edit', 'file', 'check'][$i]]) ?><h3><?= esc($title) ?></h3><p><?= esc($text) ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="v-about">
  <div class="v-in v-split">
    <div>
      <h2><?= esc(lang('Career.good_title')) ?></h2>
      <div class="p-buttons"><?= $button ?></div>
    </div>
    <ul class="p-checks">
      <?php if (\App\Libraries\SpeechToText::isConfigured()): ?><li><?= esc(lang('Career.voice.landing')) ?></li><?php endif; ?>
      <?php foreach (lang('Career.good') as $line): ?><li><?= esc($line) ?></li><?php endforeach; ?>
    </ul>
  </div>
</section>
