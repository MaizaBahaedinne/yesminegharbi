<?php $waiting = count(array_filter($reviews, static fn ($r) => $r['status'] === 'pending')); ?>
<?= admin_head('Profils et CV à valider', $waiting ? $waiting . ' en attente' : 'Rien en attente', $reviews ? admin_search('Rechercher un nom ou un métier') : '') ?>
<?php if (! $reviews): ?>
<?= admin_empty('Aucune demande', 'Les Profils Carrière terminés et les CV adaptés à une offre arrivent ici pour validation.') ?>
<?php else: ?>
<table class="a-table">
  <thead><tr><th>Client</th><th>À relire</th><th>Métier ou titre du CV</th><th>Reçu</th><th>Statut</th><th></th></tr></thead>
  <tbody data-rows>
  <?php foreach ($reviews as $r): ?>
    <tr>
      <td class="a-main-cell"><?= esc($r['name']) ?></td>
      <td data-label="À relire"><?= $r['kind'] === 'cv' ? 'CV adapté' : 'Profil et plan' ?></td>
      <td data-label="Métier ou titre" dir="auto"><?= esc($r['subject'] ?: '—') ?></td>
      <td data-label="Reçu"><?= admin_date($r['created_at']) ?></td>
      <td><?= ['pending' => admin_badge('À valider', 'hot'), 'returned' => admin_badge('Complément demandé'), 'approved' => admin_badge('Validé', 'ok')][$r['status']] ?><?= $r['edited'] ? ' ' . admin_badge('Modifié depuis') : '' ?></td>
      <td><div class="a-row-actions"><?= admin_link(base_url('admin/validations/' . $r['id']), $r['status'] === 'pending' ? 'Relire' : 'Ouvrir') ?></div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
