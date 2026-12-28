<?php
/** @var array $ressource, $checkoutUser, $pricing */
$promoCodeValue = (string) old('promo_code', $promoCode ?? '');
$tnd    = static fn ($v): string => number_format((float) $v, 0, ',', ' ') . ' TND';
$name   = trim(($checkoutUser['prenom'] ?? '') . ' ' . ($checkoutUser['nom'] ?? ''));
$action = site_url('ressources/acheter/' . ($ressource['slug'] ?? ''));
?>
<section class="d-hero">
  <div class="v-in d-grid">
    <div>
      <nav class="p-crumbs" aria-label="Fil d’Ariane"><a href="<?= site_url('ressources/' . ($ressource['slug'] ?? '')) ?>"><?= esc($ressource['titre'] ?? '') ?></a></nav>
      <h1>Finaliser mon achat</h1>
      <p class="v-lead">Paiement simulé : aucune transaction réelle n’est effectuée.</p>
    </div>
  </div>
</section>

<div class="d-body">
  <div class="v-in d-grid">
    <aside class="d-card">
      <div class="d-card-body">
        <h2><?= esc($ressource['titre'] ?? '') ?></h2>
        <dl class="d-total">
          <dt>Prix</dt><dd><?= $tnd($pricing['base'] ?? 0) ?></dd>
          <?php if ((float) ($pricing['discount'] ?? 0) > 0): ?><dt>Remise (<?= esc($promoCodeValue) ?>)</dt><dd>-<?= $tnd($pricing['discount']) ?></dd><?php endif; ?>
          <dt>Total</dt><dd><?= $tnd($pricing['total'] ?? 0) ?></dd>
        </dl>
        <form action="<?= esc($action) ?>" method="post" class="d-promo">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="apply_promo">
          <label for="promo_code">Code promo</label>
          <input type="text" id="promo_code" name="promo_code" class="form-input" value="<?= esc($promoCodeValue) ?>">
          <button type="submit" class="btn-secondary">Appliquer</button>
        </form>
      </div>
    </aside>

    <div class="d-main">
      <?= view('partials/flash') ?>
      <p class="p-note">Commande pour <strong><?= esc($name ?: ($checkoutUser['email'] ?? '')) ?></strong><?= $name ? ' (' . esc($checkoutUser['email'] ?? '') . ')' : '' ?></p>
      <form action="<?= esc($action) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="pay">
        <input type="hidden" name="promo_code" value="<?= esc($promoCodeValue) ?>">
        <div class="p-fields">
          <div class="form-group"><label for="card_holder">Titulaire</label><input type="text" id="card_holder" name="card_holder" class="form-input" autocomplete="off" required></div>
          <div class="form-group"><label for="card_number">Carte (simulation)</label><input type="text" id="card_number" name="card_number" class="form-input" inputmode="numeric" maxlength="19" placeholder="4242 4242 4242 4242" autocomplete="off" required></div>
          <div class="form-group"><label for="card_expiry">Expiration</label><input type="text" id="card_expiry" name="card_expiry" class="form-input" maxlength="5" placeholder="MM/AA" autocomplete="off" required></div>
          <div class="form-group"><label for="card_cvv">CVV</label><input type="password" id="card_cvv" name="card_cvv" class="form-input" inputmode="numeric" maxlength="4" placeholder="123" autocomplete="off" required></div>
        </div>
        <label class="d-terms"><input type="checkbox" name="accept_terms" value="1"> <span>Je confirme la commande et j’accepte les conditions de vente.</span></label>
        <button type="submit" class="btn-primary p-wide">Payer (simulation)</button>
      </form>
    </div>
  </div>
</div>
