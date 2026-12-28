<?= admin_head('Utilisateurs', count($users) . ' compte' . (count($users) > 1 ? 's' : ''), $users ? admin_search('Rechercher un nom ou un email') : '') ?>
<?php if (empty($users)): ?>
<?= admin_empty('Aucun utilisateur', 'Les comptes créés depuis le site apparaîtront ici.') ?>
<?php else: ?>
<table class="a-table">
  <thead><tr><th>Nom</th><th>Email</th><th>Naissance</th><th>Inscription</th><th>Statut</th><th></th></tr></thead>
  <tbody data-rows>
  <?php foreach ($users as $u): $active = ! empty($u['is_active']); $name = trim(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '')) ?: $u['email']; ?>
    <tr>
      <td class="a-main-cell"><?= esc($name) ?></td>
      <td><a href="mailto:<?= esc($u['email']) ?>"><?= esc($u['email']) ?></a></td>
      <td data-label="Naissance"><?= admin_date($u['date_naissance'] ?? null) ?></td>
      <td data-label="Inscription"><?= admin_date($u['created_at'] ?? null) ?></td>
      <td><?= $active ? admin_badge('Actif', 'ok') : admin_badge('Désactivé') ?></td>
      <td><div class="a-row-actions"><?= admin_post(base_url('admin/users/' . $u['id'] . '/toggle'), $active ? 'Désactiver' : 'Activer', $active ? 'Désactiver le compte de ' . $name . ' ?' : '', '') ?></div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
