<?php
/**
 * Bouton « Réactiver » d'un élément désactivé
 *
 * @author Raphael Bierlaire
 */
?>
<?php if ($raison === null): ?>
    <?= form_open($url, ['class' => 'mots-table__delete-form']) ?>
    <?= form_button(['type' => 'submit', 'content' => 'Réactiver', 'class' => 'sio-admin__btn-reactiver']) ?>
    <?= form_close() ?>
<?php else: ?>
    <span class="sio-admin__reactiver-bloque" title="<?= esc('Réactivation impossible : ' . $raison, 'attr') ?>">
        <?= form_button([
            'type'       => 'button',
            'content'    => 'Réactiver',
            'class'      => 'sio-admin__btn-reactiver',
            'disabled'   => true,
            'aria-label' => esc('Réactiver (impossible : ' . $raison . ')', 'attr'),
        ]) ?>
    </span>
<?php endif; ?>
