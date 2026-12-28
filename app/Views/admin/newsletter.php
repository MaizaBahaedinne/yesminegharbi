<?php
$actions = '';
if ($abonnes) {
    $out = fopen('php://temp', 'r+');
    fputcsv($out, ['Prénom', 'Email', 'Tag', 'Date'], ',', '"', '');
    foreach ($abonnes as $a) {
        // Une valeur commençant par = + - @ serait exécutée comme formule par Excel.
        $row = array_map(static fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : (string) $v, [$a['prenom'] ?? '', $a['email'], $a['tag'] ?? '', $a['created_at']]);
        fputcsv($out, $row, ',', '"', '');
    }
    rewind($out);
    $actions = admin_search('Rechercher un abonné')
        . '<a class="a-btn" download="newsletter.csv" href="data:text/csv;charset=utf-8,' . rawurlencode("\u{FEFF}" . stream_get_contents($out)) . '">Exporter en CSV</a>';
}
?>
<?= admin_head('Newsletter', count($abonnes) . ' abonné' . (count($abonnes) > 1 ? 's' : ''), $actions) ?>
<?php if (empty($abonnes)): ?>
<?= admin_empty('Aucun abonné', 'Les inscriptions faites depuis le site apparaîtront ici.') ?>
<?php else: ?>
<table class="a-table">
  <thead><tr><th>Email</th><th>Prénom</th><th>Origine</th><th>Inscription</th><th></th></tr></thead>
  <tbody data-rows>
  <?php foreach ($abonnes as $a): ?>
    <tr>
      <td class="a-main-cell"><?= esc($a['email']) ?></td>
      <td data-label="Prénom"><?= esc($a['prenom'] ?: '—') ?></td>
      <td data-label="Origine"><?= ! empty($a['tag']) ? admin_badge($a['tag']) : '—' ?></td>
      <td data-label="Inscription"><?= admin_date($a['created_at']) ?></td>
      <td><div class="a-row-actions"><?= admin_post(base_url('admin/newsletter/' . $a['id'] . '/delete'), 'Supprimer', 'Supprimer l’abonné ' . $a['email'] . ' ?') ?></div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
