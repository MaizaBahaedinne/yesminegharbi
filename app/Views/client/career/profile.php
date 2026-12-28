<?php
use App\Libraries\CareerInterview;
use App\Libraries\CareerPlan;
use App\Models\CareerReviewModel;
$home     = 'mon-compte/profil-carriere';
$data     = $profile['data'] ?? null;
$readonly = ($profile['status'] ?? '') === 'archived';
$total    = count(CareerInterview::QUESTIONS);
$day      = static fn (array $row): string => date('d/m/Y', strtotime((string) $row['created_at']));
$dir      = ($profile['langue'] ?? '') === 'ar' ? 'rtl' : 'ltr';
?>
<link rel="stylesheet" href="<?= base_url('assets/css/career.css') . '?v=' . filemtime(FCPATH . 'assets/css/career.css') ?>">
<section class="page-header" style="background:var(--noir)">
  <div class="page-header-inner">
    <h1 style="color:#fff"><?= esc(lang('Career.title')) ?></h1>
    <p style="color:rgba(255,255,255,.75);max-width:62ch"><?= esc(lang('Career.intro')) ?></p>
  </div>
</section>

<section class="ck-page">
  <div class="ck-wide">
    <?= view('partials/flash') ?>

    <?php if (! $readonly && ($draft || ! $data)): ?>
    <form action="<?= site_url($home . '/questionnaire') ?>" method="post" class="ck-card">
      <?= csrf_field() ?>
      <?php if ($draft): ?>
      <p><?= esc(lang('Career.resume_at', [$resumeAt, $total])) ?></p>
      <?php else: ?>
      <ol class="ck-steps"><?php foreach (is_array(lang('Career.own_steps')) ? lang('Career.own_steps') : lang('Career.landing_steps') as [$title, $text]): ?><li><strong><?= esc($title) ?></strong> <?= esc($text) ?></li><?php endforeach; ?></ol>
      <?php endif; ?>
      <button type="submit" class="btn-primary"><?= esc(lang($draft ? 'Career.resume' : 'Career.start')) ?></button>
      <p class="ck-hint"><?= esc(lang('Career.privacy')) ?></p>
    </form>
    <?php endif; ?>

    <?php if ($data): ?>
    <?php if ($readonly): ?>
    <p class="ck-note"><?= esc(lang('Career.archived')) ?> <a href="<?= site_url($home) ?>"><?= esc(lang('Career.back')) ?></a></p>
    <?php elseif (! $review): ?>
    <form action="<?= site_url($home . '/envoyer') ?>" method="post" class="ck-card ck-use">
      <?= csrf_field() ?>
      <div><h2><?= esc(lang('Career.review.send_title')) ?></h2><p><?= esc(lang('Career.review.send_text')) ?></p></div>
      <button type="submit" class="btn-primary"><?= esc(lang('Career.review.send')) ?></button>
    </form>
    <?php elseif ($review['status'] !== 'approved'): ?>
    <div class="ck-card ck-use">
      <div><h2><?= esc(lang('Career.review.' . $review['status'])) ?></h2>
        <?php if ($review['status'] === 'returned'): ?><p dir="auto"><?= nl2br(esc($review['advice'])) ?></p><?php endif; ?>
        <p><?= esc(lang('Career.review.' . $review['status'] . '_text')) ?></p></div>
    </div>
    <?php else: ?>
    <div class="ck-card ck-plan">
      <h2><?= esc(lang('Career.review.approved')) ?></h2>
      <?php if ((string) $review['advice'] !== ''): ?><p dir="auto" class="ck-advice"><?= nl2br(esc($review['advice'])) ?></p><?php endif; ?>
      <?php foreach (CareerReviewModel::PLAN as $part): $lines = CareerPlan::lines($review['content'][$part] ?? ''); if (! $lines) { continue; } $tag = $part === 'steps' ? 'ol' : 'ul'; ?>
      <h3><?= esc(lang('Career.review.' . $part)) ?></h3>
      <<?= $tag ?> dir="<?= $dir ?>"><?php foreach ($lines as $line): ?><li><?= esc($line) ?></li><?php endforeach; ?></<?= $tag ?>>
      <?php endforeach; ?>
    </div>
    <div class="ck-card ck-use">
      <div><h2><?= esc(lang('Career.use_title')) ?></h2><p><?= esc(lang('Career.use_text')) ?></p></div>
      <a href="<?= site_url($offer ? 'mon-compte/cv/test/' . $offer . '/adapter' : 'mon-compte/cv') ?>" class="btn-primary"><?= esc(lang($offer ? 'Career.use_back' : 'Career.use_button')) ?></a>
    </div>
    <?php endif; ?>

    <form action="<?= site_url($home) ?>" method="post">
      <?= csrf_field() ?>
      <fieldset class="ck-plain"<?= $readonly ? ' disabled' : '' ?>>
        <div class="ck-card ck-trio">
          <?php foreach (lang('Career.fields') as $field => $label): ?>
          <label><span><?= esc($label) ?></span><input type="text" name="<?= $field ?>" class="form-input" maxlength="500" dir="<?= $dir ?>" value="<?= esc($data[$field]) ?>"></label>
          <?php endforeach; ?>
        </div>
        <?php foreach (CareerInterview::SECTIONS as $section): $items = array_filter($data['items'], static fn ($i) => $i['section'] === $section); if (! $items) { continue; } ?>
        <div class="ck-card">
          <h2><?= esc(lang('Career.sections.' . $section)) ?></h2>
          <?php foreach ($items as $item): $short = in_array($section, ['constraints'], true) || in_array($item['key'], ['v5', 'g4'], true); ?>
          <label class="ck-item"><span dir="<?= $dir ?>"><?= esc($item['question']) ?></span><textarea name="items[<?= esc($item['key']) ?>]" class="form-input" dir="<?= $dir ?>" maxlength="3000" rows="<?= $short ? 1 : max(2, min(8, (int) ceil(mb_strlen($item['text']) / 85))) ?>"><?= esc($item['text']) ?></textarea></label>
          <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
      </fieldset>
      <?php if (! $readonly): ?>
      <div class="ck-save"><button type="submit" class="btn-primary"><?= esc(lang(($review['status'] ?? '') === 'returned' ? 'Career.review.resend' : 'Career.save')) ?></button><span class="ck-hint"><?= esc(lang('Career.edit_hint')) ?></span></div>
      <?php endif; ?>
    </form>
    <?php endif; ?>

    <?php if (! $readonly && ($data || $draft)): ?>
    <div class="ck-card">
      <h2><?= esc(lang('Career.versions')) ?></h2>
      <?php if ($data): ?>
      <ul class="ck-versions">
        <li><strong><?= esc(lang('Career.version', [$profile['version'], $day($profile)])) ?></strong></li>
        <?php foreach ($archived as $row): ?><li><a href="<?= site_url($home . '/version/' . $row['id']) ?>"><?= esc(lang('Career.version', [$row['version'], $day($row)])) ?></a></li><?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <div class="ck-actions">
        <?php if ($data && ! $draft): ?>
        <form action="<?= site_url($home . '/questionnaire') ?>" method="post"><?= csrf_field() ?><button type="submit" class="btn-secondary"><?= esc(lang('Career.restart')) ?></button></form>
        <?php endif; ?>
        <form action="<?= site_url($home . '/supprimer') ?>" method="post" onsubmit="return confirm(this.dataset.ask)" data-ask="<?= esc(lang('Career.delete_confirm'), 'attr') ?>"><?= csrf_field() ?><button type="submit" class="ck-link ck-danger"><?= esc(lang('Career.delete')) ?></button></form>
      </div>
      <?php if ($data && ! $draft): ?><p class="ck-hint"><?= esc(lang('Career.restart_hint')) ?></p><?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
