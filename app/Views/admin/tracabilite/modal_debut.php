<?php
/**
 * Début d'une page affichée dans un modal
 *
 * @author Arthur
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber4All</title>
    <?= link_tag(base_url('/css/style.css')) ?>
    <?= link_tag(base_url('/css/sio/adminSio.css') . '?v=' . filemtime(FCPATH . 'css/sio/adminSio.css')) ?>
    <?= script_tag(['src' => 'js/sio-admin-modal-question.js?v=' . filemtime(FCPATH . 'js/sio-admin-modal-question.js'), 'defer' => null]) ?>
</head>
<body class="sio-admin-modal" data-csrf-nom="<?= esc(csrf_token(), 'attr') ?>" data-csrf-valeur="<?= esc(csrf_hash(), 'attr') ?>">
