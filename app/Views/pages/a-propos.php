<?php
$isArabic = ($siteLocale ?? 'fr') === 'ar';
$isEnglish = ($siteLocale ?? 'fr') === 'en';
$text = $isArabic ? [
  'about' => 'من أنا', 'role' => 'متخصصة في التوظيف وصانعة محتوى في الموارد البشرية',
  'hello' => 'مرحباً، أنا <em>ياسمين</em>', 'specialty' => 'متخصصة في التوظيف وبناء العلامة الشخصية',
  'intro1' => 'بعد سنوات من الخبرة في <strong>التوظيف وصناعة المحتوى</strong>، أحوّل ما تعلمته من الميدان إلى <strong>معارف وأساليب وموارد عملية</strong>.',
  'intro2' => 'أساعدك على <strong>تطوير مسارك المهني واغتنام فرص جديدة وتنمية مهاراتك وتحسين التوظيف وجذب المواهب</strong> بوضوح واستراتيجيات أفضل.',
  'stats' => 'بالأرقام', 'achievements' => 'ما حققته', 'followers' => 'متابعون على الشبكات',
  'published' => 'محتوى منشور', 'experience' => 'سنوات من الخبرة الميدانية', 'resources' => 'موارد أُعدّت',
  'philosophy' => 'فلسفتي', 'why' => '<em>من الميدان،</em> لا من الكتب',
  'philosophy_text' => 'أتاحت لي سنوات العمل في التوظيف وصناعة المحتوى فهم واقع الحياة المهنية بعيداً عن النظريات. أحوّل هذه الخبرة إلى <strong>موارد عملية ومتاحة</strong> لمساعدة المهنيين على التقدم والشركات على تحسين التوظيف.',
  'trainings' => 'اكتشف التدريبات', 'contact' => 'تواصل معي',
] : [
  'about' => 'À propos', 'role' => 'Spécialiste Recrutement &amp; Créatrice de contenu RH',
  'hello' => 'Bonjour, je suis <em>Yesmine</em>', 'specialty' => 'Spécialiste Recrutement &amp; Personal Branding',
  'intro1' => 'Après plusieurs années dans le <strong>recrutement et la création de contenu</strong>, je transforme ce que le terrain m’a appris en <strong>connaissances, méthodes et ressources concrètes</strong>.',
  'intro2' => 'Pour vous aider à <strong>faire évoluer votre carrière, saisir de nouvelles opportunités, développer vos compétences, mieux recruter et attirer les talents</strong> : avec plus de clarté et de meilleures stratégies.',
  'stats' => 'En chiffres', 'achievements' => "Ce que j'ai accompli", 'followers' => 'Abonnés réseaux',
  'published' => 'Contenus publiés', 'experience' => 'ans d’expérience terrain', 'resources' => 'Ressources créées',
  'philosophy' => 'Ma philosophie', 'why' => '<em>Du terrain,</em> pas des manuels',
  'philosophy_text' => 'Des années dans le recrutement et la création de contenu m’ont permis de comprendre les réalités du monde professionnel, au-delà de la théorie. Je transforme cette expérience en <strong>ressources concrètes et accessibles</strong> pour aider les professionnels à avancer et les entreprises à mieux recruter.',
  'trainings' => 'Voir les formations', 'contact' => 'Me contacter',
];
if ($isEnglish) {
  $text = array_replace($text, [
    'about' => 'About', 'role' => 'Recruitment Specialist & HR Content Creator',
    'hello' => 'Hello, I’m <em>Yesmine</em>', 'specialty' => 'Recruitment & Personal Branding Specialist',
    'intro1' => 'After several years in <strong>recruitment and content creation</strong>, I turn what I have learned in the field into <strong>practical knowledge, methods, and resources</strong>.',
    'intro2' => 'I help you <strong>grow your career, seize new opportunities, build your skills, improve hiring, and attract talent</strong> with greater clarity and better strategies.',
    'stats' => 'By the numbers', 'achievements' => 'What I have achieved', 'followers' => 'Social media followers',
    'published' => 'Published content', 'experience' => 'Years of hands-on experience', 'resources' => 'Resources created',
    'philosophy' => 'My approach', 'why' => '<em>Field-tested,</em> not just textbooks',
    'philosophy_text' => 'Years in recruitment and content creation have helped me understand the realities of professional life beyond theory. I turn that experience into <strong>practical, accessible resources</strong> to help professionals move forward and companies hire better.',
    'trainings' => 'Explore training', 'contact' => 'Contact me',
  ]);
}
$contactEmail = ($settings['email'] ?? '') ?: 'yesminegharbipro@gmail.com';
$followers    = \App\Models\SettingsModel::totalFollowers($settings);
$stats = array_filter([
    [$followers, $text['followers']],
    ['+200', $text['published']],
    ['4', $text['experience']],
    ['+10', $text['resources']],
], static fn (array $s): bool => $s[0] !== '0');
?>
<section class="p-head p-head-portrait">
  <div class="v-in p-split-portrait">
    <div class="p-portrait-copy">
      <h1><?= $text['hello'] ?></h1>
      <p class="v-lead"><?= $text['intro1'] ?></p>
      <a href="mailto:<?= esc($contactEmail) ?>" class="p-mail"><?= esc($contactEmail) ?></a>
      <?= view('partials/social-links', ['settings' => $settings]) ?>
    </div>
    <div class="v-portrait"><img src="<?= base_url('assets/img/yesmine-hero.png') ?>" width="707" height="1052" alt="Yesmine Gharbi" fetchpriority="high"><p><strong>Yesmine Gharbi</strong> <?= $text['specialty'] ?></p></div>
  </div>
</section>

<section class="v-about">
  <div class="v-in">
    <h2 class="sr-only"><?= esc($text['achievements']) ?></h2>
    <ul class="v-numbers p-numbers">
      <?php foreach ($stats as [$number, $label]): ?>
      <li><strong dir="ltr"><?= esc($number) ?></strong><?= esc($label) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="v-section">
  <div class="v-in p-story">
    <h2><?= $text['why'] ?></h2>
    <div>
      <p><?= $text['philosophy_text'] ?></p>
      <p><?= $text['intro2'] ?></p>
      <div class="p-buttons">
        <a href="<?= site_url('formations') ?>" class="btn-primary"><?= esc($text['trainings']) ?></a>
        <a href="<?= site_url('contact') ?>" class="btn-secondary"><?= esc($text['contact']) ?></a>
      </div>
    </div>
  </div>
</section>
