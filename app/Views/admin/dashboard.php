<?= admin_head('Tableau de bord', '', admin_link(base_url('admin/ressources/new'), 'Nouvelle ressource') . admin_link(base_url('admin/news/new'), 'Nouvel article', 'a-btn-main')) ?>

<ul class="a-counts">
  <?php foreach (['formations' => ['Formations', 'formations'], 'ressources' => ['Ressources', 'ressources'], 'abonnes' => ['Abonnés newsletter', 'newsletter'], 'users' => ['Utilisateurs', 'users']] as $key => [$label, $url]): ?>
  <li><a href="<?= base_url('admin/' . $url) ?>"><strong><?= (int) $counts[$key] ?></strong><?= $label ?></a></li>
  <?php endforeach; ?>
</ul>

<div class="a-dash">
  <section class="a-panel">
    <div class="a-panel-head"><h2>Derniers messages</h2><a href="<?= base_url('admin/messages') ?>">Tous les messages</a></div>
    <?php if (empty($last_messages)): ?>
    <p class="a-none">Aucun message reçu pour le moment.</p>
    <?php else: ?>
    <ul class="a-feed">
      <?php foreach ($last_messages as $m): ?>
      <li><a href="<?= base_url('admin/messages') ?>#message-<?= (int) $m['id'] ?>"<?= empty($m['is_read']) ? ' class="is-new"' : '' ?>>
        <strong><?= esc($m['nom']) ?></strong><time><?= admin_date($m['created_at'], 'd/m') ?></time>
        <span><?= esc(mb_strimwidth((string) $m['message'], 0, 110, '…')) ?></span>
      </a></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </section>

  <div>
    <section class="a-panel">
      <div class="a-panel-head"><h2>À compléter sur le site</h2></div>
      <?php if (empty($todo)): ?>
      <p class="a-none">Tout est en place.</p>
      <?php else: ?>
      <ul class="a-todo">
        <?php foreach ($todo as [$text, $url]): ?>
        <li><a href="<?= base_url('admin/' . $url) ?>"><?= esc($text) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </section>

    <section class="a-panel">
      <div class="a-panel-head"><h2>Derniers abonnés</h2><a href="<?= base_url('admin/newsletter') ?>">Tous les abonnés</a></div>
      <?php if (empty($last_abonnes)): ?>
      <p class="a-none">Aucun abonné pour le moment.</p>
      <?php else: ?>
      <ul class="a-feed">
        <?php foreach ($last_abonnes as $a): ?>
        <li><div><strong><?= esc($a['email']) ?></strong><time><?= admin_date($a['created_at'], 'd/m') ?></time></div></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </section>
  </div>
</div>
