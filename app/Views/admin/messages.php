<?= admin_head('Messages', $unread ? $unread . ' non lu' . ($unread > 1 ? 's' : '') . ' sur ' . count($messages) : '', $messages ? admin_search('Rechercher un message') : '') ?>
<?php if (empty($messages)): ?>
<?= admin_empty('Aucun message', 'Les messages envoyés depuis la page Contact arrivent ici.') ?>
<?php else: ?>
<div class="a-messages" data-rows>
  <?php foreach ($messages as $m): $new = empty($m['is_read']); $url = base_url('admin/messages/' . $m['id']); $subject = trim((string) ($m['sujet'] ?? '')); ?>
  <article class="a-message<?= $new ? ' is-new' : '' ?>" id="message-<?= (int) $m['id'] ?>">
    <header>
      <strong><?= esc($m['nom']) ?></strong><a href="mailto:<?= esc($m['email']) ?>"><?= esc($m['email']) ?></a>
      <?= $new ? admin_badge('Non lu', 'hot') : '' ?>
      <time><?= admin_date($m['created_at'], 'd/m/Y à H:i') ?></time>
    </header>
    <p><?php if ($subject !== ''): ?><b><?= esc($subject) ?></b>
<?php endif; ?><?= esc($m['message']) ?></p>
    <div class="a-actions">
      <?= admin_link('mailto:' . $m['email'] . '?subject=' . rawurlencode('Re : ' . ($subject ?: 'votre message')), 'Répondre par email') ?>
      <?= admin_post($url . '/toggle', $new ? 'Marquer comme lu' : 'Marquer comme non lu') ?>
      <?= admin_post($url . '/delete', 'Supprimer', 'Supprimer le message de ' . $m['nom'] . ' ?') ?>
    </div>
  </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>
