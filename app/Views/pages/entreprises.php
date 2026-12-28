<?php
$isArabic = ($siteLocale ?? 'fr') === 'ar';
$isEnglish = ($siteLocale ?? 'fr') === 'en';
$text = $isArabic ? [
  'companies' => 'للشركات', 'hero' => 'العلامة كجهة عمل · تدريبات الموارد البشرية · الترويج لجمهور متخصص',
  'brand' => 'طوّروا علامتكم<br>كجهة عمل', 'promotion' => 'الترويج لشركتكم',
  'promotion_text' => 'سلّطوا الضوء على نشاطكم ومهنكم وثقافتكم وبيئة العمل من خلال محتوى يعرّف المواهب بشركتكم.',
  'strategies' => 'استراتيجيات مصممة لكم',
  'strategies_text' => 'استفيدوا من توصيات واستراتيجيات تناسب أهدافكم في العلامة كجهة عمل والتواصل وجذب المواهب، لتنفذها فرقكم.',
  'recruit_better' => 'حسّنوا التوظيف وطوّروا ممارساتكم', 'skills' => 'طوّروا مهارات فرقكم',
  'skills_text' => 'استفيدوا من تدريباتي ومواردي المميزة لمساعدة فرق الموارد البشرية والتوظيف على تعزيز ممارساتها وتوظيف الكفاءات بفاعلية.',
  'recruiting' => 'عهدوا إليّ بمهام التوظيف',
  'recruiting_text' => 'أساعدكم في البحث عن المواهب: تحديد المرشحين واستقطابهم وفرزهم ومرافقة عملية التوظيف وفق احتياجاتكم.',
  'followers' => 'متابعون على الشبكات', 'audience' => 'من الجمهور مهني', 'experience' => 'سنوات من الخبرة في التوظيف',
  'discuss' => 'لنتحدث عن مشروعكم ←', 'process' => 'آلية العمل', 'process_title' => 'مراحل تعاوننا',
  'steps' => [['التواصل', 'أرسلوا طلبكم عبر نموذج التواصل.'], ['النقاش', 'مكالمة أولية لفهم أهدافكم.'], ['المقترح', 'أرسل لكم مقترحاً مصمماً لاحتياجاتكم.'], ['التنفيذ', 'نعمل معاً لتحقيق أهدافكم.']],
  'trusted' => 'يثقون بنا', 'partners' => 'شركاؤنا', 'logos' => 'شعارات الشركاء', 'logo_alt' => 'شعار الشريك', 'reel_with' => 'ريل إنستغرام مع',
  'prev_logos' => 'الشعارات السابقة', 'next_logos' => 'الشعارات التالية', 'collaboration' => 'بالتعاون مع',
  'reels' => 'ريلز إنستغرام', 'reels_intro' => 'اكتشفوا التعاونات مع شركائنا.',
  'prev_reels' => 'ريلز السابقة', 'next_reels' => 'ريلز التالية', 'partner_reels' => 'ريلز إنستغرام للشركاء', 'view_reel' => 'شاهدوا ريلز',
  'action' => 'لنبدأ العمل', 'ready' => 'هل أنتم مستعدون للتعاون؟',
  'contact_intro' => 'لديكم فكرة أو سؤال أو مقترح تعاون؟ يسعدني أن نتحدث.', 'contact' => 'تواصلوا معي ←',
] : [
  'companies' => 'Pour les Entreprises', 'hero' => "Marque employeur · Formations RH · Promotion d'audience",
  'brand' => 'Développez votre<br>marque employeur', 'promotion' => 'Promotion de votre entreprise',
  'promotion_text' => 'Mettez en avant votre activité, vos métiers, votre culture et votre environnement de travail à travers du contenu pensé pour valoriser votre entreprise auprès des talents.',
  'strategies' => 'Stratégies sur mesure',
  'strategies_text' => 'Bénéficiez de recommandations et de stratégies adaptées à vos objectifs de marque employeur, de communication et d’attractivité, à mettre ensuite en œuvre par vos équipes.',
  'recruit_better' => 'Recrutez mieux & optimisez vos pratiques', 'skills' => 'Développez les compétences de vos équipes',
  'skills_text' => 'Accédez à mes formations et ressources premium pour aider vos équipes RH et recrutement à renforcer leurs pratiques, développer leurs compétences et recruter plus efficacement.',
  'recruiting' => 'Confiez-moi vos recrutements',
  'recruiting_text' => 'Je peux intervenir directement dans votre recherche de talents : identification des profils, sourcing, présélection et accompagnement du processus de recrutement selon vos besoins.',
  'followers' => 'abonnés sur les réseaux', 'audience' => "d'audience dans le domaine professionnel", 'experience' => "d'expérience terrain en recrutement",
  'discuss' => 'Discutons de votre projet →', 'process' => 'Comment ça marche', 'process_title' => 'Notre processus de collaboration',
  'steps' => [['Contact', 'Remplissez le formulaire de contact avec votre besoin.'], ['Échange', 'Appel découverte pour comprendre vos objectifs.'], ['Proposition', 'Je vous envoie une proposition sur-mesure.'], ['Réalisation', 'On travaille ensemble pour atteindre vos objectifs.']],
  'trusted' => 'Ils nous font confiance', 'partners' => 'Nos partenaires', 'logos' => 'Logos des partenaires', 'logo_alt' => 'Logo', 'reel_with' => 'Reel Instagram avec',
  'prev_logos' => 'Logos précédents', 'next_logos' => 'Logos suivants', 'collaboration' => 'En collaboration',
  'reels' => 'Nos Reels Instagram', 'reels_intro' => 'Découvrez les collaborations avec nos partenaires.',
  'prev_reels' => 'Reels précédents', 'next_reels' => 'Reels suivants', 'partner_reels' => 'Reels Instagram des partenaires', 'view_reel' => 'Voir le Reel',
  'action' => "Passons à l'action", 'ready' => 'Prêt·e à collaborer ?',
  'contact_intro' => 'Une idée, une question ou une collaboration ? Parlons-en.', 'contact' => 'Me contacter →',
];
if ($isEnglish) {
  $text = array_replace($text, [
    'companies' => 'For companies', 'hero' => 'Employer branding · HR training · Audience promotion',
    'brand' => 'Build your<br>employer brand', 'promotion' => 'Promote your company',
    'promotion_text' => 'Showcase your business, roles, culture, and workplace through content that puts your company in front of talent.',
    'strategies' => 'Tailored strategies',
    'strategies_text' => 'Get recommendations and strategies tailored to your employer brand, communication, and attraction goals, ready for your teams to put into action.',
    'recruit_better' => 'Improve your hiring and practices', 'skills' => 'Build your team’s skills',
    'skills_text' => 'Give your HR and recruitment teams access to my premium training and resources to strengthen their practices and hire more effectively.',
    'recruiting' => 'Let me support your recruitment',
    'recruiting_text' => 'I can support your talent search, from identifying and sourcing candidates to shortlisting and guiding the recruitment process to fit your needs.',
    'followers' => 'social media followers', 'audience' => 'of the audience works in professional fields', 'experience' => 'years of hands-on recruitment experience',
    'discuss' => 'Let’s discuss your project →', 'process' => 'How it works', 'process_title' => 'Our collaboration process',
    'steps' => [['Get in touch', 'Send your request through the contact form.'], ['Discovery call', 'A call to understand your goals.'], ['Proposal', 'I will send a tailored proposal.'], ['Delivery', 'We work together to reach your goals.']],
    'trusted' => 'Trusted by', 'partners' => 'Our partners', 'logos' => 'Partner logos', 'logo_alt' => 'Logo', 'reel_with' => 'Instagram Reel with',
    'prev_logos' => 'Previous logos', 'next_logos' => 'Next logos', 'collaboration' => 'In collaboration',
    'reels' => 'Our Instagram Reels', 'reels_intro' => 'Discover collaborations with our partners.',
    'prev_reels' => 'Previous Reels', 'next_reels' => 'Next Reels', 'partner_reels' => 'Partner Instagram Reels', 'view_reel' => 'View Reel for',
    'action' => 'Let’s get started', 'ready' => 'Ready to collaborate?',
    'contact_intro' => 'Have an idea, a question, or a collaboration in mind? Let’s talk.', 'contact' => 'Contact me →',
  ]);
}
?>
<div class="page-header" style="background:var(--noir);color:white">
  <div class="page-header-inner">
    <span class="section-tag" style="color:var(--sauge)">B2B</span>
    <h1 style="color:white"><?= esc($text['companies']) ?></h1>
    <p style="color:rgba(255,255,255,0.7)"><?= esc($text['hero']) ?></p>
  </div>
</div>

<!-- B2B FULL -->
<section class="b2b-section" style="padding:80px 8%">
  <div class="b2b-inner">
    <div class="b2b-left">
      <span class="section-tag" style="color:var(--sauge)"><?= esc($text['companies']) ?></span>
      <h2><?= $text['brand'] ?></h2>

      <div class="b2b-services">
        <div class="b2b-service">
          <div class="b2b-service-icon rouge"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i></div>
          <div>
            <h4><?= esc($text['promotion']) ?></h4>
            <p><?= esc($text['promotion_text']) ?></p>
          </div>
        </div>
        <div class="b2b-service">
          <div class="b2b-service-icon sauge"><i class="fa-solid fa-chess-knight" aria-hidden="true"></i></div>
          <div>
            <h4><?= esc($text['strategies']) ?></h4>
            <p><?= esc($text['strategies_text']) ?></p>
          </div>
        </div>
      </div>

      <h3 style="color:white;font-family:'Instrument Sans','Noto Sans Arabic',sans-serif;font-size:26px;margin:40px 0 20px"><?= esc($text['recruit_better']) ?></h3>

      <div class="b2b-services">
        <div class="b2b-service">
          <div class="b2b-service-icon or"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></div>
          <div>
            <h4><?= esc($text['skills']) ?></h4>
            <p><?= esc($text['skills_text']) ?></p>
          </div>
        </div>
        <div class="b2b-service">
          <div class="b2b-service-icon rouge"><i class="fa-solid fa-user-check" aria-hidden="true"></i></div>
          <div>
            <h4><?= esc($text['recruiting']) ?></h4>
            <p><?= esc($text['recruiting_text']) ?></p>
          </div>
        </div>
      </div>
    </div>

    <div class="b2b-right">
      <div class="b2b-stat-card">
        <span class="big-num">+187K</span>
        <span><?= esc($text['followers']) ?></span>
      </div>
      <div class="b2b-stat-card">
        <span class="big-num">85%</span>
        <span><?= esc($text['audience']) ?></span>
      </div>
      <div class="b2b-stat-card">
        <span class="big-num"><?= esc($isArabic ? '+4 سنوات' : ($isEnglish ? '4+ years' : '+4 ans')) ?></span>
        <span><?= esc($text['experience']) ?></span>
      </div>
      <a href="<?= site_url('contact') ?>?sujet=collaboration-entreprise" class="b2b-cta"><?= esc($text['discuss']) ?></a>
    </div>
  </div>
</section>

<!-- Processus -->
<section style="background:var(--beige)">
  <div class="section-header">
    <span class="section-tag"><?= esc($text['process']) ?></span>
    <h2><?= esc($text['process_title']) ?></h2>
  </div>
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px;max-width:960px;margin:0 auto">
    <?php
    $steps = [
        ['num' => '01', 'titre' => $text['steps'][0][0], 'desc' => $text['steps'][0][1]],
        ['num' => '02', 'titre' => $text['steps'][1][0], 'desc' => $text['steps'][1][1]],
        ['num' => '03', 'titre' => $text['steps'][2][0], 'desc' => $text['steps'][2][1]],
        ['num' => '04', 'titre' => $text['steps'][3][0], 'desc' => $text['steps'][3][1]],
    ];
    foreach ($steps as $s): ?>
    <div style="background:white;border-radius:16px;padding:28px;border:1px solid var(--beige-dark);text-align:center">
      <div style="font-family:'Instrument Sans','Noto Sans Arabic',sans-serif;font-size:40px;font-weight:700;color:var(--rouge);margin-bottom:12px"><?= $s['num'] ?></div>
      <h3 style="font-size:16px;font-weight:600;margin-bottom:8px"><?= $s['titre'] ?></h3>
      <p style="font-size:13px;color:var(--gris)"><?= $s['desc'] ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php if (!empty($partners)): ?>
<section class="partners-section partners-logos" id="partenaires">
  <div class="partners-heading">
    <div>
      <span class="section-tag"><?= esc($text['trusted']) ?></span>
      <h2><?= esc($text['partners']) ?></h2>
    </div>
    <div class="partners-controls" aria-label="<?= esc($text['logos']) ?>">
      <button type="button" class="partner-scroll" data-scroll="previous" aria-label="<?= esc($text['prev_logos']) ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
      <button type="button" class="partner-scroll" data-scroll="next" aria-label="<?= esc($text['next_logos']) ?>"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
    </div>
  </div>
  <div class="partners-carousel partners-autoplay" data-carousel="partner-logos" data-autoplay="true" tabindex="0" aria-label="<?= esc($text['logos']) ?>">
    <?php foreach ($partners as $partner): ?>
      <div class="partner-logo-slide">
        <img src="<?= base_url(esc($partner['logo'])) ?>" alt="<?= esc($text['logo_alt']) ?> <?= esc($partner['nom']) ?>" loading="lazy">
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php $partnersWithReels = array_values(array_filter($partners, static fn ($partner) => !empty($partner['instagram_url']))); ?>
<?php if ($partnersWithReels): ?>
<section class="partners-section partners-reels">
  <div class="partners-heading">
    <div>
      <span class="section-tag"><?= esc($text['collaboration']) ?></span>
      <h2><?= esc($text['reels']) ?></h2>
      <p class="section-desc"><?= esc($text['reels_intro']) ?></p>
    </div>
    <div class="partners-controls" aria-label="<?= esc($text['reels']) ?>">
      <button type="button" class="partner-scroll" data-scroll="previous" aria-label="<?= esc($text['prev_reels']) ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
      <button type="button" class="partner-scroll" data-scroll="next" aria-label="<?= esc($text['next_reels']) ?>"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
    </div>
  </div>
  <div class="partners-carousel partners-reel-track" data-carousel="partner-reels" tabindex="0" aria-label="<?= esc($text['partner_reels']) ?>">
    <?php foreach ($partnersWithReels as $partner): ?>
      <?php $embedUrl = \App\Models\PartnerModel::instagramEmbedUrl($partner['instagram_url']); ?>
      <?php if ($embedUrl): ?>
        <article class="partner-reel-slide">
          <div class="partner-reel-frame">
            <iframe src="<?= esc($embedUrl) ?>" title="<?= esc($text['reel_with']) ?> <?= esc($partner['nom']) ?>" loading="lazy" allowtransparency="true" allowfullscreen></iframe>
          </div>
          <div class="partner-reel-caption">
            <strong><?= esc($partner['nom']) ?></strong>
            <a href="<?= esc($partner['instagram_url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= esc($text['view_reel']) ?> <?= esc($partner['nom']) ?>"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
          </div>
        </article>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
<?php endif; ?>

<!-- CTA Contact -->
<div class="cta-final">
  <span class="section-tag"><?= esc($text['action']) ?></span>
  <h2><?= esc($text['ready']) ?></h2>
  <p><?= esc($text['contact_intro']) ?></p>
  <a href="<?= site_url('contact') ?>?sujet=collaboration-entreprise" class="btn-primary" style="display:inline-flex"><?= esc($text['contact']) ?></a>
</div>
