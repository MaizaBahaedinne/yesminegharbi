<?php $demo = lang('Career.demo'); ?>
<figure class="v-demo">
  <div>
    <small><?= esc($demo['label']) ?></small>
    <p class="v-demo-q"><?= esc(lang('Career.q.w3')) ?></p>
    <small><?= esc($demo['answer']) ?></small>
    <p><?= esc($demo['answer_text']) ?></p>
  </div>
  <div class="v-demo-cv">
    <small><?= esc($demo['result']) ?></small>
    <p><?= esc($demo['result_text']) ?></p>
  </div>
</figure>
