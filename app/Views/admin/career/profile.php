<?php
use App\Libraries\CareerInterview;
$d    = $profile['data'];
$name = trim($user['prenom'] . ' ' . $user['nom']) ?: $user['email'];
$v    = static fn (string $key, $value) => old($key, $value, false);
$lang = \App\Models\CvModel::LANGUES[$profile['langue']] ?? '';
?>
<?= admin_head($name, implode(' · ', array_filter([$d['job'], $d['domain'], 'version ' . $profile['version'], $lang])), admin_link('mailto:' . $user['email'], 'Écrire un email'), [base_url('admin/validations'), 'Profils et CV à valider']) ?>
<form class="a-form a-review" action="<?= base_url('admin/validations/' . $review['id']) ?>" method="post">
  <?= csrf_field() ?>
  <div class="a-stack" dir="<?= $profile['langue'] === 'ar' ? 'rtl' : 'ltr' ?>">
    <?php if ($d['years'] !== ''): ?><section class="a-panel a-answers"><h2><?= esc(lang('Career.fields.years')) ?></h2><p><?= nl2br(esc($d['years'])) ?></p></section><?php endif; ?>
    <?php foreach (CareerInterview::SECTIONS as $section): $items = array_filter($d['items'], static fn ($i) => $i['section'] === $section); if (! $items) { continue; } ?>
    <section class="a-panel a-answers">
      <h2><?= esc(lang('Career.sections.' . $section)) ?></h2>
      <dl><?php foreach ($items as $item): ?><dt><?= esc($item['question']) ?></dt><dd><?= nl2br(esc($item['text'])) ?></dd><?php endforeach; ?></dl>
    </section>
    <?php endforeach; ?>
  </div>
  <div class="a-stack a-review-side">
    <section class="a-panel a-fields">
      <h2>Plan d’action</h2>
      <?php if ($isDraft): ?><p class="a-none">Brouillon préparé par le site à partir des réponses. Relisez et corrigez avant de valider.</p><?php endif; ?>
      <?= admin_field('strengths', 'Points forts', $v('strengths', $plan['strengths'] ?? ''), ['rows' => 6, 'maxlength' => 4000, 'dir' => 'auto', 'help' => 'Un point par ligne.']) ?>
      <?= admin_field('gaps', 'Ce qui manque', $v('gaps', $plan['gaps'] ?? ''), ['rows' => 5, 'maxlength' => 4000, 'dir' => 'auto', 'help' => 'Un point par ligne.']) ?>
      <?= admin_field('steps', 'Prochaines étapes', $v('steps', $plan['steps'] ?? ''), ['rows' => 7, 'maxlength' => 4000, 'dir' => 'auto', 'help' => 'Une étape par ligne, dans l’ordre.']) ?>
      <?= admin_field('advice', 'Message personnel', $v('advice', $review['advice']), ['rows' => 4, 'maxlength' => 4000, 'dir' => 'auto', 'help' => 'Facultatif pour valider, obligatoire pour demander un complément.']) ?>
    </section>
  </div>
  <?= view('admin/career/_decision', ['approve' => 'Valider le profil et le plan']) ?>
</form>
