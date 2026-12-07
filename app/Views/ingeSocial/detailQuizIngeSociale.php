<?php if (!empty($cours)): ?>
    <h2><?= esc($cours['titre']) ?></h2>
    <div class="explication">
        <?= esc($cours['explication']) ?>
    </div>
<?php endif; ?>