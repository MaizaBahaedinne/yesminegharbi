<?php
$isArabic = ($siteLocale ?? 'fr') === 'ar';
$isEnglish = ($siteLocale ?? 'fr') === 'en';
$text = $isArabic ? [
  'companies' => 'للشركات', 'hero' => 'العلامة كجهة عمل · تدريبات الموارد البشرية · الترويج لجمهور متخصص',
  'brand' => 'طوّروا <em>علامتكم كجهة عمل</em>', 'promotion' => 'الترويج لشركتكم',
  'promotion_text' => 'سلّطوا الضوء على نشاطكم ومهنكم وثقافتكم وبيئة العمل من خلال محتوى يعرّف المواهب بشركتكم.',
  'strategies' => 'استراتيجيات مصممة لكم',
  'strategies_text' => 'استفيدوا من توصيات واستراتيجيات تناسب أهدافكم في العلامة كجهة عمل والتواصل وجذب المواهب، لتنفذها فرقكم.',
  'recruit_better' => 'حسّنوا التوظيف وطوّروا ممارساتكم', 'skills' => 'طوّروا مهارات فرقكم',
  'skills_text' => 'استفيدوا من تدريباتي ومواردي المميزة لمساعدة فرق الموارد البشرية والتوظيف على تعزيز ممارساتها وتوظيف الكفاءات بفاعلية.',
  'recruiting' => 'عهدوا إليّ بمهام التوظيف',
  'recruiting_text' => 'أساعدكم في البحث عن المواهب: تحديد المرشحين واستقطابهم وفرزهم ومرافقة عملية التوظيف وفق احتياجاتكم.',
  'followers' => 'متابعون على الشبكات', 'audience' => 'من الجمهور مهني', 'experience' => 'سنوات من الخبرة في التوظيف',
  'discuss' => 'لنتحدث عن مشروعكم', 'process' => 'آلية العمل', 'process_title' => 'مراحل <em>تعاوننا</em>',
  'steps' => [['التواصل', 'أرسلوا طلبكم عبر نموذج التواصل.'], ['النقاش', 'مكالمة أولية لفهم أهدافكم.'], ['المقترح', 'أرسل لكم مقترحاً مصمماً لاحتياجاتكم.'], ['التنفيذ', 'نعمل معاً لتحقيق أهدافكم.']],
  'trusted' => 'يثقون <em>بنا</em>', 'partners' => 'شركاؤنا', 'logos' => 'شعارات الشركاء', 'logo_alt' => 'شعار الشريك', 'reel_with' => 'ريل إنستغرام مع',
  'prev_logos' => 'الشعارات السابقة', 'next_logos' => 'الشعارات التالية', 'collaboration' => 'بالتعاون مع',
  'reels' => 'ريلز إنستغرام', 'reels_intro' => 'اكتشفوا التعاونات مع شركائنا.',
  'prev_reels' => 'ريلز السابقة', 'next_reels' => 'ريلز التالية', 'partner_reels' => 'ريلز إنستغرام للشركاء', 'view_reel' => 'شاهدوا ريلز',
  'action' => 'لنبدأ العمل', 'ready' => 'هل أنتم مستعدون <em>للتعاون؟</em>',
  'contact_intro' => 'لديكم فكرة أو سؤال أو مقترح تعاون؟ يسعدني أن نتحدث.', 'contact' => 'تواصلوا معي',
] : [
  'companies' => 'Pour les Entreprises', 'hero' => "Marque employeur · Formations RH · Promotion d'audience",
  'brand' => 'Développez votre <em>marque employeur</em>', 'promotion' => 'Promotion de votre entreprise',
  'promotion_text' => 'Mettez en avant votre activité, vos métiers, votre culture et votre environnement de travail à travers du contenu pensé pour valoriser votre entreprise auprès des talents.',
  'strategies' => 'Stratégies sur mesure',
  'strategies_text' => 'Bénéficiez de recommandations et de stratégies adaptées à vos objectifs de marque employeur, de communication et d’attractivité, à mettre ensuite en œuvre par vos équipes.',
  'recruit_better' => 'Recrutez mieux & optimisez vos pratiques', 'skills' => 'Développez les compétences de vos équipes',
  'skills_text' => 'Accédez à mes formations et ressources premium pour aider vos équipes RH et recrutement à renforcer leurs pratiques, développer leurs compétences et recruter plus efficacement.',
  'recruiting' => 'Confiez-moi vos recrutements',
  'recruiting_text' => 'Je peux intervenir directement dans votre recherche de talents : identification des profils, sourcing, présélection et accompagnement du processus de recrutement selon vos besoins.',
  'followers' => 'abonnés sur les réseaux', 'audience' => "d'audience dans le domaine professionnel", 'experience' => "d'expérience terrain en recrutement",
  'discuss' => 'Discutons de votre projet', 'process' => 'Comment ça marche', 'process_title' => 'Travailler ensemble, <em>en 4 étapes</em>',
  'steps' => [['Contact', 'Remplissez le formulaire de contact avec votre besoin.'], ['Échange', 'Appel découverte pour comprendre vos objectifs.'], ['Proposition', 'Je vous envoie une proposition sur-mesure.'], ['Réalisation', 'On travaille ensemble pour atteindre vos objectifs.']],
  'trusted' => 'Ils nous font <em>confiance</em>', 'partners' => 'Nos partenaires', 'logos' => 'Logos des partenaires', 'logo_alt' => 'Logo', 'reel_with' => 'Reel Instagram avec',
  'prev_logos' => 'Logos précédents', 'next_logos' => 'Logos suivants', 'collaboration' => 'En collaboration',
  'reels' => 'Nos Reels Instagram', 'reels_intro' => 'Découvrez les collaborations avec nos partenaires.',
  'prev_reels' => 'Reels précédents', 'next_reels' => 'Reels suivants', 'partner_reels' => 'Reels Instagram des partenaires', 'view_reel' => 'Voir le Reel',
  'action' => "Passons à l'action", 'ready' => 'Prêt·e à <em>collaborer ?</em>',
  'contact_intro' => 'Une idée, une question ou une collaboration ? Parlons-en.', 'contact' => 'Me contacter',
];
if ($isEnglish) {
  $text = array_replace($text, [
    'companies' => 'For companies', 'hero' => 'Employer branding · HR training · Audience promotion',
    'brand' => 'Build your <em>employer brand</em>', 'promotion' => 'Promote your company',
    'promotion_text' => 'Showcase your business, roles, culture, and workplace through content that puts your company in front of talent.',
    'strategies' => 'Tailored strategies',
    'strategies_text' => 'Get recommendations and strategies tailored to your employer brand, communication, and attraction goals, ready for your teams to put into action.',
    'recruit_better' => 'Improve your hiring and practices', 'skills' => 'Build your team’s skills',
    'skills_text' => 'Give your HR and recruitment teams access to my premium training and resources to strengthen their practices and hire more effectively.',
    'recruiting' => 'Let me support your recruitment',
    'recruiting_text' => 'I can support your talent search, from identifying and sourcing candidates to shortlisting and guiding the recruitment process to fit your needs.',
    'followers' => 'social media followers', 'audience' => 'of the audience works in professional fields', 'experience' => 'years of hands-on recruitment experience',
    'discuss' => 'Let’s discuss your project', 'process' => 'How it works', 'process_title' => 'Working together <em>in 4 steps</em>',
    'steps' => [['Get in touch', 'Send your request through the contact form.'], ['Discovery call', 'A call to understand your goals.'], ['Proposal', 'I will send a tailored proposal.'], ['Delivery', 'We work together to reach your goals.']],
    'trusted' => '<em>Trusted</em> by', 'partners' => 'Our partners', 'logos' => 'Partner logos', 'logo_alt' => 'Logo', 'reel_with' => 'Instagram Reel with',
    'prev_logos' => 'Previous logos', 'next_logos' => 'Next logos', 'collaboration' => 'In collaboration',
    'reels' => 'Our Instagram Reels', 'reels_intro' => 'Discover collaborations with our partners.',
    'prev_reels' => 'Previous Reels', 'next_reels' => 'Next Reels', 'partner_reels' => 'Partner Instagram Reels', 'view_reel' => 'View Reel for',
    'action' => 'Let’s get started', 'ready' => 'Ready to <em>collaborate?</em>',
    'contact_intro' => 'Have an idea, a question, or a collaboration in mind? Let’s talk.', 'contact' => 'Contact me',
  ]);
}
$contactUrl = site_url('contact') . '?sujet=collaboration-entreprise';
$followers  = \App\Models\SettingsModel::totalFollowers($settings);
$numbers = array_filter([
    [$followers, $text['followers']],
    ['85%', $text['audience']],
    ['+4', $isArabic || $isEnglish ? $text['experience'] : 'ans ' . $text['experience']],
], static fn (array $n): bool => $n[0] !== '0');
$offers = [
    [lang('Site.home.company_1'), [[$text['promotion'], $text['promotion_text']], [$text['strategies'], $text['strategies_text']]]],
    [$text['recruit_better'], [[$text['skills'], $text['skills_text']], [$text['recruiting'], $text['recruiting_text']]]],
];
$reels = array_filter($partners ?? [], static fn (array $p): bool => ! empty($p['instagram_url']) && \App\Models\PartnerModel::instagramEmbedUrl($p['instagram_url']));
?>
<section class="p-head">
  <div class="v-in v-split">
    <div>
      <h1><?= $text['brand'] ?></h1>
      <p class="v-lead"><?= esc($text['hero']) ?></p>
      <a href="<?= esc($contactUrl) ?>" class="btn-primary"><?= esc($text['discuss']) ?></a>
    </div>
    <ul class="p-facts">
      <?php foreach ($numbers as [$number, $label]): ?>
      <li><strong dir="ltr"><?= esc($number) ?></strong> <span><?= esc($label) ?></span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="v-section">
  <div class="v-in p-offers">
    <?php foreach ($offers as $o => [$title, $items]): ?>
    <div class="p-offer">
      <h2><?= esc($title) ?></h2>
      <?php foreach ($items as $i => [$name, $copy]): ?>
      <div>
        <?= view('partials/icon', ['name' => [['megaphone', 'target'], ['cap', 'users']][$o][$i]]) ?>
        <h3><?= esc($name) ?></h3>
        <p><?= esc($copy) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="v-about">
  <div class="v-in">
    <h2><?= $text['process_title'] ?></h2>
    <ol class="p-steps">
      <?php foreach ($text['steps'] as $i => [$title, $copy]): ?>
      <li><?= view('partials/icon', ['name' => ['mail', 'chat', 'file', 'check'][$i]]) ?><h3><?= esc($title) ?></h3><p><?= esc($copy) ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<?php if (! empty($partners)): ?>
<section class="v-section" id="partenaires">
  <div class="v-in">
    <div class="v-head"><h2><?= $text['trusted'] ?></h2></div>
    <ul class="v-logos">
      <?php foreach ($partners as $partner): ?>
      <li><img src="<?= base_url(esc($partner['logo'])) ?>" alt="<?= esc($partner['nom']) ?>" loading="lazy"></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<?php if ($reels): ?>
<section class="v-section v-tint partners-section">
  <div class="v-in">
    <div class="v-head">
      <div>
        <h2><?= esc($text['reels']) ?></h2>
        <p><?= esc($text['reels_intro']) ?></p>
      </div>
      <div class="partners-controls">
        <button type="button" class="partner-scroll" data-scroll="previous" aria-label="<?= esc($text['prev_reels']) ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
        <button type="button" class="partner-scroll" data-scroll="next" aria-label="<?= esc($text['next_reels']) ?>"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
      </div>
    </div>
    <div class="partners-carousel partners-reel-track" data-carousel="partner-reels" tabindex="0" aria-label="<?= esc($text['partner_reels']) ?>">
      <?php foreach ($reels as $partner): ?>
      <article class="partner-reel-slide">
        <div class="partner-reel-frame">
          <iframe src="<?= esc(\App\Models\PartnerModel::instagramEmbedUrl($partner['instagram_url'])) ?>" title="<?= esc($text['reel_with']) ?> <?= esc($partner['nom']) ?>" loading="lazy" scrolling="no" allowtransparency="true" allowfullscreen></iframe>
        </div>
        <div class="partner-reel-caption">
          <strong><?= esc($partner['nom']) ?></strong>
          <a href="<?= esc($partner['instagram_url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= esc($text['view_reel']) ?> <?= esc($partner['nom']) ?>"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="v-newsletter">
  <div class="v-in v-split">
    <h2><?= $text['ready'] ?></h2>
    <div>
      <p><?= esc($text['contact_intro']) ?></p>
      <div class="p-buttons"><a href="<?= esc($contactUrl) ?>" class="btn-primary"><?= esc($text['contact']) ?></a></div>
    </div>
  </div>
</section>
