<?php
$locale = $siteLocale ?? 'fr';
$demo = [
    'ar' => ['مثال', 'كلمات موجودة', 'كلمات ناقصة'],
    'en' => ['Example', 'Keywords found', 'Keywords missing'],
][$locale] ?? ['Exemple', 'Mots-clés trouvés', 'Mots-clés manquants'];
$noArrow = static fn (string $s): string => trim(str_replace(['→', '←'], '', $s));
?>
<section class="p-head">
  <div class="v-in v-split">
    <div>
      <h1><?= lang('Site.cv_ats.title') ?></h1>
      <p class="v-lead"><?= esc(lang('Site.cv_ats.intro')) ?></p>
      <a href="<?= site_url(! empty($isLoggedIn) ? 'mon-compte/cv' : 'connexion') ?>" class="btn-primary"><?= esc($noArrow(lang(! empty($isLoggedIn) ? 'Site.cv_ats.my_cvs' : 'Site.cv_ats.create_cv'))) ?></a>
    </div>
    <figure class="p-cv">
      <figcaption><?= esc($demo[0]) ?></figcaption>
      <div class="p-cv-score" dir="ltr"><strong>78</strong>/100</div>
      <svg viewBox="0 0 320 190" aria-hidden="true"><path d="M0 12h150" stroke="#111111" stroke-width="16"/><path d="M0 40h210" stroke="#9DBDB8" stroke-width="7"/><path d="M0 78h84M0 142h84" stroke="#D9330A" stroke-width="8"/><path d="M0 98h320M0 114h270M0 162h320M0 178h230" stroke="#E3D8C7" stroke-width="7"/></svg>
      <p><?= esc($demo[1]) ?></p>
      <ul><li>Sourcing</li><li>Excel</li><li>SIRH</li><li>Reporting</li></ul>
      <p><?= esc($demo[2]) ?></p>
      <ul class="is-missing"><li>LinkedIn Recruiter</li><li>KPI</li></ul>
    </figure>
  </div>
</section>

<section class="v-section">
  <div class="v-in">
    <ol class="p-steps">
      <?php for ($i = 1; $i <= 4; $i++): ?>
      <li><?= view('partials/icon', ['name' => ['', 'edit', 'file', 'target', 'download'][$i]]) ?><h2><?= esc(preg_replace('/^\d+\.\s*/', '', lang("Site.cv_ats.step_{$i}_title"))) ?></h2><p><?= esc(lang("Site.cv_ats.step_{$i}_text")) ?></p></li>
      <?php endfor; ?>
    </ol>
    <p class="p-note"><?= esc(lang('Site.cv_ats.free_limit')) ?></p>
  </div>
</section>
<section class="v-section" style="padding-top:0">
  <div class="v-in">
    <div style="display:flex;flex-wrap:wrap;gap:20px 40px;align-items:center;justify-content:space-between;padding:32px;border-radius:24px;background:#fff">
      <div style="flex:1 1 380px"><h2 style="font-size:26px;margin-bottom:8px"><?= esc(lang('Career.name')) ?></h2><p><?= esc(lang('Career.landing_intro')) ?></p></div>
      <a href="<?= site_url('profil-carriere') ?>" class="btn-primary"><?= esc(lang('Career.home_link')) ?></a>
    </div>
  </div>
</section>
