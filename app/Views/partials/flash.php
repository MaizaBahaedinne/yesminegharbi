<?php foreach (['success', 'error'] as $kind): if (session()->getFlashdata($kind)): ?>
<div class="alert alert-<?= $kind ?>" role="<?= $kind === 'error' ? 'alert' : 'status' ?>"><?= esc(session()->getFlashdata($kind)) ?></div>
<?php endif; endforeach; ?>
