<?php
use App\Libraries\CareerInterview;
use App\Libraries\SpeechToText;
$isChoice = $type === 'one' || $type === 'many';
$url      = site_url('mon-compte/profil-carriere/questions/' . $n);
$voice    = SpeechToText::isConfigured();
$asset    = static fn (string $path): string => base_url($path) . '?v=' . filemtime(FCPATH . $path);
$t        = static fn (string $key): string => esc(lang('Career.voice.' . $key), 'attr');

/** Bouton d'écoute : enregistrement assets/audio/career/{langue}/{id}.mp3 s'il existe, sinon voix de l'appareil. */
$listen = static function (string $id, string $text) use ($asset, $siteLocale): string {
    $file = 'assets/audio/career/' . $siteLocale . '/' . $id . '.mp3';

    return '<button type="button" class="ck-listen" data-listen="' . esc($text, 'attr') . '"' . (is_file(FCPATH . $file) ? ' data-audio="' . $asset($file) . '"' : '')
        . ' aria-pressed="false" hidden><i class="fa-solid fa-volume-high" aria-hidden="true"></i> ' . esc(lang('Career.voice.listen')) . '</button>';
};
$record = static fn (string $field): string => ! $voice ? '' : '<div class="ck-record" data-record="' . $field . '" hidden><button type="button"><i class="fa-solid fa-microphone" aria-hidden="true"></i> <span>'
    . esc(lang('Career.voice.speak')) . '</span></button><p role="status"></p></div>';
$spoken = $question . ($isChoice ? ' ' . implode(', ', lang('Career.options.' . $key)) . '.' : '');
?>
<link rel="stylesheet" href="<?= $asset('assets/css/career.css') ?>">
<section class="ck-page">
  <div class="ck-narrow" data-interview data-lang="<?= esc($siteLocale) ?>" data-transcribe="<?= site_url('mon-compte/profil-carriere/transcrire') ?>"<?php foreach (['speak', 'stop', 'working', 'review', 'failed', 'denied'] as $k): ?> data-<?= $k ?>="<?= $t($k) ?>"<?php endforeach; ?>>
    <div class="ck-top">
      <span><?= esc(lang('Career.steps')[$step]) ?></span>
      <span><?= esc(lang('Career.progress', [$n, $total])) ?></span>
    </div>
    <progress class="ck-bar" max="<?= $total ?>" value="<?= $n ?>"><?= $n ?>/<?= $total ?></progress>
    <?= view('partials/flash') ?>

    <form action="<?= $url ?>" method="post" class="ck-card">
      <?= csrf_field() ?>
      <h1 class="ck-question" id="ckQuestion"><?= esc($question) ?></h1>
      <div class="ck-tools">
        <?= $listen(CareerInterview::questionId($key, $answers), $spoken) ?>
        <label data-auto hidden><input type="checkbox"> <?= esc(lang('Career.voice.auto')) ?></label>
      </div>

      <?php if ($isChoice): ?>
      <div class="ck-choices" role="group" aria-labelledby="ckQuestion">
        <?php foreach (lang('Career.options.' . $key) as $code => $label): ?>
        <label><input type="<?= $type === 'one' ? 'radio' : 'checkbox' ?>" name="choice[]" value="<?= esc($code) ?>"<?= in_array($code, $answer['choice'] ?? [], true) ? ' checked' : '' ?>> <span><?= esc($label) ?></span></label>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
      <?php if (empty($answer['asked'])): ?><?= $record('ckText') ?><?php endif; ?>
      <?php if ($type === 'line'): ?>
      <input type="text" id="ckText" name="text" class="form-input" maxlength="190" value="<?= esc($answer['text'] ?? '') ?>" aria-labelledby="ckQuestion" autofocus>
      <?php else: ?>
      <textarea id="ckText" name="text" class="form-input" rows="5" maxlength="1500" aria-labelledby="ckQuestion"<?= empty($answer['asked']) ? ' autofocus' : '' ?>><?= esc($answer['text'] ?? '') ?></textarea>
      <?php endif; ?>
      <?php endif; ?>

      <?php if (! empty($answer['asked'])): $follow = lang('Career.follow.' . $answer['asked']); ?>
      <div class="ck-follow">
        <strong><?= esc(lang('Career.follow_label')) ?></strong>
        <label for="ckMore"><?= esc($follow) ?></label>
        <div class="ck-tools"><?= $listen('follow_' . $answer['asked'], $follow) ?></div>
        <?= $record('ckMore') ?>
        <textarea id="ckMore" name="more" class="form-input" rows="4" maxlength="1500" autofocus><?= esc($answer['more'] ?? '') ?></textarea>
      </div>
      <?php endif; ?>

      <div class="ck-actions">
        <button type="submit" name="next" value="go" class="btn-primary"><?= esc(lang($n === $total ? 'Career.finish' : 'Career.next')) ?></button>
        <?php if ($key !== 'job'): ?><button type="submit" name="next" value="skip" class="ck-link"><?= esc(lang('Career.skip')) ?></button><?php endif; ?>
      </div>
      <p class="ck-hint"><?= esc(lang('Career.saved_hint') . ' ' . lang('Career.review.reads')) ?><?php if ($voice && ! $isChoice): ?> <?= esc(lang('Career.voice.privacy')) ?><?php endif; ?></p>
    </form>
    <div class="ck-top ck-foot">
      <?php if ($n > 1): ?><a href="<?= site_url('mon-compte/profil-carriere/questions/' . ($n - 1)) ?>"><?= esc(lang('Career.previous')) ?></a><?php else: ?><span></span><?php endif; ?>
      <a href="<?= site_url('mon-compte/profil-carriere') ?>"><?= esc(lang('Career.later')) ?></a>
    </div>
  </div>
</section>
<script src="<?= $asset('assets/js/career-voice.js') ?>" defer></script>
