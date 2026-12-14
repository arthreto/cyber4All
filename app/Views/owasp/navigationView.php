<?php
$estApi = (($Top->id_top ?? 'WEB') === 'API');
?>
<nav class="owasp-page-navigation<?= ($navigationEnHaut ?? false) ? ' owasp-page-navigation--list' : '' ?>" aria-label="Navigation des classements OWASP">
    <?php if (! empty($autresTops)): ?>
        <?php foreach ($autresTops as $autre):
            $carte = '<span class="owasp-page-navigation__eyebrow">Consulter l’autre classement · '
                    . esc($autre->id_top) . ' · ' . esc($autre->edition_top) . '</span>'
                    . '<span class="owasp-page-navigation__title">' . esc($autre->libelle_top) . '</span>'
                    . '<span class="owasp-page-navigation__action">Consulter le classement <span aria-hidden="true">→</span></span>';

            echo anchor(
                    'top10/' . $autre->id_top,
                    $carte,
                    ['class' => 'owasp-page-navigation__other']
            );
        endforeach; ?>
    <?php endif; ?>

    <?php if (! ($navigationEnHaut ?? false)): ?>
        <?= anchor(
            'glossaire/mot/21',
            'Retour à OWASP',
            ['class' => 'owasp-page-navigation__back' . ($estApi ? ' owasp-page-navigation__back--api' : '')]
        ) ?>
    <?php endif; ?>
</nav>