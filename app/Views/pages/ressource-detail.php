<?php
/** @var array $ressource */
$profils   = ['junior' => 'Junior', 'experimente' => 'Expérimenté', 'recruteur' => 'Recruteur'];
$isFree    = empty($ressource['is_premium']);
$prix      = (float) ($ressource['prix'] ?? 0);
$slug      = $ressource['slug'] ?? '';
$hasFile   = ! empty($ressource['fichier_path']);
$videoId   = \App\Models\RessourceModel::youtubeId($ressource['video_url'] ?? null);
$canAccess = ! empty($isLoggedIn) && ! empty($hasAccess);
$tags = array_filter([
    \App\Models\RessourceModel::TYPES[$ressource['type'] ?? ''] ?? ucfirst((string) ($ressource['type'] ?? '')),
    \App\Models\RessourceModel::THEMATIQUES[$ressource['thematique'] ?? ''] ?? '',
    $profils[$ressource['profil'] ?? ''] ?? '',
]);
$inclus = array_filter([
    $videoId !== null ? 'Vidéo accessible en ligne' : '',
    $hasFile ? 'Téléchargement immédiat' : '',
    'Accès sur tous les appareils',
    'Accès à vie',
    ! $isFree ? 'Compte connecté et vérifié requis' : '',
    ! $isFree && ! empty($purchasesEnabled) ? 'Code promo pris en charge' : '',
]);
$downloads = (int) ($ressource['download_count'] ?? 0);
?>
<section class="d-hero">
  <div class="v-in d-grid">
    <div>
      <nav class="p-crumbs" aria-label="Fil d’Ariane"><a href="<?= site_url('ressources') ?>">Ressources</a></nav>
      <h1><?= esc($ressource['titre']) ?></h1>
      <?php if (! empty($ressource['description_courte'])): ?><p class="v-lead"><?= esc($ressource['description_courte']) ?></p><?php endif; ?>
      <p class="p-kind"><?= esc(implode(' · ', $tags)) ?></p>
    </div>
  </div>
</section>

<div class="d-body">
  <div class="v-in d-grid">
    <aside class="d-card">
      <div class="d-card-body">
        <?= view('partials/flash') ?>
        <p class="d-price"><?= $isFree ? 'Gratuit' : ($prix > 0 ? number_format($prix, 0, ',', ' ') . ' <small>TND</small>' : 'Premium') ?></p>

        <?php if ($canAccess): ?>
          <p class="d-status"><?= $isFree ? 'Dans vos ressources' : 'Déjà acheté' ?></p>
          <?php if ($videoId !== null): ?><a href="#video" class="btn-primary p-wide">Regarder la vidéo</a><?php endif; ?>
          <?php if ($hasFile): ?><a href="<?= site_url('ressources/download/' . $slug) ?>" class="btn-primary p-wide">Télécharger</a><?php endif; ?>
          <?php if ($videoId === null && ! $hasFile): ?><a href="<?= site_url('mon-compte/commandes') ?>" class="btn-primary p-wide">Voir mes commandes</a><?php endif; ?>
        <?php elseif ($isFree && ! empty($isLoggedIn)): ?>
          <button type="button" class="btn-primary p-wide resource-claim-btn" data-id="<?= (int) $ressource['id'] ?>" data-slug="<?= esc($slug) ?>">Obtenir la ressource</button>
        <?php elseif ($isFree): ?>
          <button type="button" class="btn-primary p-wide open-download" data-id="<?= (int) $ressource['id'] ?>" data-titre="<?= esc($ressource['titre']) ?>">Télécharger gratuitement</button>
          <p class="p-note">Un compte gratuit suffit pour recevoir le fichier.</p>
        <?php elseif (empty($purchasesEnabled)): ?>
          <a href="<?= site_url('contact?sujet=ressource') ?>" class="btn-primary p-wide">Me contacter pour l’obtenir</a>
          <p class="p-note">L’achat en ligne sera bientôt disponible.</p>
        <?php else: ?>
          <a href="<?= site_url('ressources/acheter/' . $slug) ?>" class="btn-primary p-wide">Acheter</a>
        <?php endif; ?>

        <ul class="p-checks">
          <?php foreach ($inclus as $item): ?><li><?= esc($item) ?></li><?php endforeach; ?>
        </ul>
        <?php if ($downloads > 0): ?><p class="p-note"><?= $downloads ?> téléchargement<?= $downloads > 1 ? 's' : '' ?></p><?php endif; ?>
        <p class="p-note">Une question ? <a href="<?= site_url('contact?sujet=ressource') ?>">Écrivez-moi</a></p>
      </div>
    </aside>

    <div class="d-main">
      <?php if ($videoId !== null): ?>
      <section id="video">
        <?php if ($canAccess): ?>
        <iframe class="p-video" src="https://www.youtube-nocookie.com/embed/<?= esc($videoId) ?>?rel=0&modestbranding=1" title="<?= esc($ressource['titre']) ?>" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        <?php else: ?>
        <div class="p-video d-locked"><i class="fa-solid fa-lock" aria-hidden="true"></i><p>Vidéo disponible après <?= $isFree ? 'la commande' : 'l’achat' ?> de la ressource</p></div>
        <?php endif; ?>
      </section>
      <?php endif; ?>
      <section>
        <h2>Ce que contient la ressource</h2>
        <div class="p-prose"><?= ! empty($ressource['description_longue']) ? $ressource['description_longue'] : '<p>' . esc($ressource['description_courte'] ?? '') . '</p>' ?></div>
      </section>
    </div>
  </div>
</div>
