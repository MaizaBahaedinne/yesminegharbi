<?php
$lang = $cv['langue'];
$name = $cv['data']['personal']['full_name'] ?: $cv['titre'];
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>CV — <?= esc($name) ?></title>
  <style>
    @page { size: A4; margin: 14mm 16mm; }
    body { margin: 0; background: #f2f2f2; }
    <?= view('client/cv/_sheet-style') ?>
    .page { margin: 20px auto; box-shadow: 0 2px 12px rgba(0,0,0,.1); }
    .toolbar { position: sticky; top: 0; background: #111; color: #fff; padding: 10px 16px; display: flex; gap: 10px; justify-content: center; align-items: center; font-family: Arial, sans-serif; font-size: 14px; }
    .toolbar a, .toolbar button { background: #D9330A; color: #fff; border: 0; border-radius: 6px; padding: 8px 14px; font-size: 14px; cursor: pointer; text-decoration: none; }
    .toolbar a.secondary { background: #444; }
    @media print { body { background: #fff; } .toolbar { display: none; } .page { box-shadow: none; margin: 0; padding: 0; width: auto; max-width: none; min-height: 0; } }
  </style>
</head>
<body>
  <div class="toolbar" dir="ltr">
    <a class="secondary" href="<?= site_url('mon-compte/cv/' . $cv['id']) ?>">← Modifier</a>
    <button type="button" onclick="window.print()">Télécharger en PDF</button>
    <span style="opacity:.75;font-size:12px">Choisissez « Enregistrer au format PDF » comme imprimante</span>
  </div>

  <?= view('client/cv/_sheet', ['cv' => $cv]) ?>

  <?php if (!empty($autoPrint)): ?>
    <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 300); });</script>
  <?php endif; ?>
</body>
</html>
