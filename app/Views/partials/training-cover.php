<?php
/** Image de formation : couverture envoyée dans l'admin, sinon illustration du thème. Attend $f. */
$covers = [
    'cv'          => '<rect width="400" height="210" fill="#D9330A"/><path d="M120 40h130l40 40v170H120z" fill="#fff"/><path d="M250 40v40h40z" fill="#f6c3b4"/><circle cx="160" cy="92" r="18" fill="#111111"/><path d="M190 84h50M190 100h40M142 130h126M142 150h126M142 170h90M142 190h110" stroke="#111111" stroke-width="7"/>',
    'entretien'   => '<rect width="400" height="210" fill="#111111"/><path d="M60 50h170a16 16 0 0 1 16 16v60a16 16 0 0 1-16 16H120l-34 30v-30H60a16 16 0 0 1-16-16V66a16 16 0 0 1 16-16z" fill="#9DBDB8"/><path d="M210 100h130a16 16 0 0 1 16 16v44a16 16 0 0 1-16 16h-14v26l-30-26h-86a16 16 0 0 1-16-16v-44a16 16 0 0 1 16-16z" fill="#fff"/><path d="M74 82h130M74 106h90M224 130h100M224 150h60" stroke="#111111" stroke-width="7"/>',
    'branding'    => '<rect width="400" height="210" fill="#9DBDB8"/><rect x="80" y="44" width="240" height="200" rx="14" fill="#fff"/><path d="M80 58a14 14 0 0 1 14-14h212a14 14 0 0 1 14 14v44H80z" fill="#111111"/><circle cx="134" cy="104" r="32" fill="#D9330A" stroke="#fff" stroke-width="7"/><path d="M184 124h100M104 160h180M104 182h130" stroke="#111111" stroke-width="7"/>',
];
$covers['recrutement'] = $covers['branding'];
?>
<?php if (! empty($f['cover_image'])): ?>
<img src="<?= base_url('assets/covers/' . esc($f['cover_image'], 'url')) ?>" alt="" loading="lazy">
<?php else: ?>
<svg viewBox="0 0 400 210" aria-hidden="true"><?= $covers[$f['theme']] ?? $covers['cv'] ?></svg>
<?php endif; ?>
