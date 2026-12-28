<?php
$isChoice = $type === 'one' || $type === 'many';
$url = site_url('mon-compte/profil-carriere/questions/' . $n);
?>
<link rel="stylesheet" href="<?= base_url('assets/css/career.css') . '?v=' . filemtime(FCPATH . 'assets/css/career.css') ?>">
<section class="ck-page">
  <div class="ck-narrow">
    <div class="ck-top">
      <span><?= esc(lang('Career.steps')[$step]) ?></span>
      <span><?= esc(lang('Career.progress', [$n, $total])) ?></span>
    </div>
    <progress class="ck-bar" max="<?= $total ?>" value="<?= $n ?>"><?= $n ?>/<?= $total ?></progress>
    <?= view('partials/flash') ?>

    <form action="<?= $url ?>" method="post" class="ck-card">
      <?= csrf_field() ?>
      <h1 class="ck-question" id="ckQuestion"><?= esc($question) ?></h1>

      <?php if ($isChoice): ?>
      <div class="ck-choices" role="group" aria-labelledby="ckQuestion">
        <?php foreach (lang('Career.options.' . $key) as $code => $label): ?>
        <label><input type="<?= $type === 'one' ? 'radio' : 'checkbox' ?>" name="choice[]" value="<?= esc($code) ?>"<?= in_array($code, $answer['choice'] ?? [], true) ? ' checked' : '' ?>> <span><?= esc($label) ?></span></label>
        <?php endforeach; ?>
      </div>
      <?php elseif ($type === 'line'): ?>
      <input type="text" name="text" class="form-input" maxlength="190" value="<?= esc($answer['text'] ?? '') ?>" aria-labelledby="ckQuestion" autofocus>
      <?php else: ?>
      <textarea name="text" class="form-input" rows="6" maxlength="1500" aria-labelledby="ckQuestion"<?= empty($answer['asked']) ? ' autofocus' : '' ?>><?= esc($answer['text'] ?? '') ?></textarea>
      <?php endif; ?>

      <?php if (! empty($answer['asked'])): ?>
      <div class="ck-follow">
        <strong><?= esc(lang('Career.follow_label')) ?></strong>
        <label for="ckMore"><?= esc(lang('Career.follow.' . $answer['asked'])) ?></label>
        <textarea id="ckMore" name="more" class="form-input" rows="4" maxlength="1500" autofocus><?= esc($answer['more'] ?? '') ?></textarea>
      </div>
      <?php endif; ?>

      <div class="ck-actions">
        <button type="submit" name="next" value="go" class="btn-primary"><?= esc(lang($n === $total ? 'Career.finish' : 'Career.next')) ?></button>
        <?php if ($key !== 'job'): ?><button type="submit" name="next" value="skip" class="ck-link"><?= esc(lang('Career.skip')) ?></button><?php endif; ?>
      </div>
      <p class="ck-hint"><?= esc(lang('Career.saved_hint')) ?></p>
    </form>
    <div class="ck-top ck-foot">
      <?php if ($n > 1): ?><a href="<?= site_url('mon-compte/profil-carriere/questions/' . ($n - 1)) ?>"><?= esc(lang('Career.previous')) ?></a><?php else: ?><span></span><?php endif; ?>
      <a href="<?= site_url('mon-compte/profil-carriere') ?>"><?= esc(lang('Career.later')) ?></a>
    </div>
  </div>
</section>
