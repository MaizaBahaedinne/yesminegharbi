<?php $name = trim($user['prenom'] . ' ' . $user['nom']) ?: $user['email']; ?>
<?= admin_head($cv['titre'], implode(' · ', array_filter([$name, ($review['content']['job'] ?? '') !== '' ? 'Offre : ' . $review['content']['job'] : ''])), admin_link('mailto:' . $user['email'], 'Écrire un email'), [base_url('admin/validations'), 'Profils et CV à valider']) ?>
<form class="a-form a-review" action="<?= base_url('admin/validations/' . $review['id']) ?>" method="post">
  <?= csrf_field() ?>
  <div class="a-stack">
    <iframe class="a-sheet" title="CV de <?= esc($name, 'attr') ?>" sandbox srcdoc="<?= esc('<!DOCTYPE html><meta charset="utf-8"><style>body{margin:0}' . view('client/cv/_sheet-style') . '</style>' . view('client/cv/_sheet', ['cv' => $cv]), 'attr') ?>"></iframe>
  </div>
  <div class="a-stack a-review-side">
    <?php if (! empty($review['content']['changes'])): ?>
    <section class="a-panel">
      <h2>Changements pour cette offre</h2>
      <ul class="a-changes"><?php foreach ($review['content']['changes'] as $change): ?><li dir="auto"><?= esc($change) ?></li><?php endforeach; ?></ul>
    </section>
    <?php endif; ?>
    <section class="a-panel a-fields">
      <?= admin_field('advice', 'Vos conseils', old('advice', $review['advice'], false), ['rows' => 8, 'maxlength' => 4000, 'dir' => 'auto', 'help' => 'Facultatif pour valider, obligatoire pour demander un complément.']) ?>
    </section>
  </div>
  <?= view('admin/career/_decision', ['approve' => 'Valider le CV']) ?>
</form>
