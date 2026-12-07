<?php
/**
 * Page affichée dans le modal après l'enregistrement d'une question
 *
 * @author Arthur
 */
?>
<div class="sio-admin" id="question-enregistree" data-question="<?= esc(json_encode($question), 'attr') ?>">
    <p role="status">Question enregistrée.</p>
</div>
