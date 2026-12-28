<?php
use App\Models\CvModel;
$d    = $cv['data'];
$job  = trim((string) $test['job_title']);
$dir  = $cv['langue'] === 'ar' ? 'rtl' : 'ltr';
$head = $d['personal']['headline'];
$t    = static fn (string $key, array $args = []): string => esc(lang('Career.adapt.' . $key, $args));
?>
<link rel="stylesheet" href="<?= base_url('assets/css/career.css') . '?v=' . filemtime(FCPATH . 'assets/css/career.css') ?>">
<section class="page-header" style="background:var(--noir)">
  <div class="page-header-inner">
    <a href="<?= site_url('mon-compte/cv/test/' . $test['id']) ?>" style="color:rgba(255,255,255,.75);font-size:15px;text-decoration:underline"><?= esc($cv['titre']) ?> · <?= (int) $test['score'] ?>/100</a>
    <h1 style="color:#fff;margin-top:8px"><?= $t('title') ?></h1>
    <p style="color:rgba(255,255,255,.75)"><?= $t('intro') ?></p>
    <?php if ($job !== ''): ?><p style="color:#fff"><?= $t('job', [$job]) ?></p><?php endif; ?>
  </div>
</section>

<section class="ck-page">
  <div class="ck-wide">
    <?= view('partials/flash') ?>

    <?php if ($waiting): ?>
    <p class="ck-note"><?= $t('waiting') ?> <a href="<?= site_url('mon-compte/profil-carriere') ?>"><?= esc(lang('Career.back')) ?></a></p>
    <?php elseif (! $profile): ?>
    <div class="ck-card ck-use">
      <div><h2><?= $t('no_profile') ?></h2><p><?= $t('no_profile_text') ?></p></div>
      <a href="<?= site_url('mon-compte/profil-carriere?offre=' . $test['id']) ?>" class="btn-primary"><?= esc(lang('Career.start')) ?></a>
    </div>
    <?php endif; ?>

    <form action="<?= site_url('mon-compte/cv/test/' . $test['id'] . '/adapter') ?>" method="post">
      <?= csrf_field() ?>
      <?php if ($profile): ?>
      <div class="ck-card">
        <h2><?= $t('sentences') ?></h2>
        <?php if ($suggestions['sentences']): ?>
        <p class="ck-hint"><?= $t('sentences_hint') ?></p>
        <?php if ($profile['langue'] !== $cv['langue']): ?><p class="ck-note"><?= $t('lang', [CvModel::LANGUES[$profile['langue']], CvModel::LANGUES[$cv['langue']]]) ?></p><?php endif; ?>
        <?php foreach ($suggestions['sentences'] as $i => $s): ?>
        <div class="ck-sentence">
          <label class="ck-check"><input type="checkbox" name="sentences[<?= $i ?>][on]" value="1"> <strong><?= $t('add') ?></strong></label>
          <p class="ck-why"><?= $s['new'] ? $t('why_new', [implode(', ', $s['new'])]) : ($s['known'] ? $t('why_known', [implode(', ', $s['known'])]) : $t('why_number')) ?></p>
          <textarea name="sentences[<?= $i ?>][text]" class="form-input" rows="2" maxlength="400" dir="auto" aria-label="<?= $t('text') ?>"><?= esc($s['text']) ?></textarea>
          <label class="ck-to"><span><?= $t('to') ?></span>
            <select name="sentences[<?= $i ?>][to]" class="form-input">
              <?php foreach ($d['experiences'] as $e => $exp): ?><option value="<?= $e ?>"><?= esc(implode(' · ', array_filter([$exp['title'], $exp['company']]))) ?></option><?php endforeach; ?>
              <option value="summary"><?= $t('to_summary') ?></option>
            </select>
          </label>
        </div>
        <?php endforeach; ?>
        <?php else: ?><p><?= $t('no_match') ?></p><?php endif; ?>
      </div>
      <?php endif; ?>

      <?php if ($suggestions['skills']): ?>
      <div class="ck-card">
        <h2><?= $t('skills') ?></h2>
        <p class="ck-hint"><?= $t('skills_hint') ?></p>
        <div class="ck-choices ck-tags">
          <?php foreach ($suggestions['skills'] as $skill): ?><label><input type="checkbox" name="skills[]" value="<?= esc($skill) ?>"> <span dir="auto"><?= esc($skill) ?></span></label><?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($job !== '' && $job !== $head): ?>
      <div class="ck-card">
        <h2><?= $t('headline') ?></h2>
        <label class="ck-check"><input type="checkbox" name="headline" value="1"> <span><?= $head !== '' ? $t('headline_check', [$head, $job]) : $t('headline_add', [$job]) ?></span></label>
      </div>
      <?php endif; ?>

      <div class="ck-card">
        <h2><?= $t('target') ?></h2>
        <?php if ($room): ?>
        <label class="ck-check"><input type="radio" name="target" value="copy" checked> <span><?= $t('target_copy') ?></span></label>
        <label class="ck-check"><input type="radio" name="target" value="same"> <span><?= $t('target_same') ?></span></label>
        <?php else: ?><p><?= $t('no_room', [CvModel::MAX_FREE_CV]) ?></p><?php endif; ?>
        <div class="ck-actions"><button type="submit" class="btn-primary"><?= $t('submit') ?></button></div>
        <p class="ck-hint"><?= $t('shared') ?></p>
      </div>
    </form>
  </div>
</section>
