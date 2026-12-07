<?php
/**
 * Bouton « poubelle » : supprime définitivement un élément désactivé
 *
 * @var string $url           Adresse de suppression (POST)
 * @var string $libelle       Nom de l'élément, affiché dans la confirmation
 * @var string $avertissement Phrase ajoutée à la confirmation (facultative)
 *
 * @author Raphael Bierlaire
 */

$avertissement = $avertissement ?? '';

// Message de confirmation
$confirmation = 'Supprimer définitivement « ' . $libelle . ' » ?';
if ($avertissement !== '') {
    $confirmation .= ' ' . $avertissement;
}
$confirmation .= ' Cette action est irréversible.';

// Icône de poubelle (décorative : le bouton porte son propre aria-label)
$icone = '<svg class="sio-admin__icone-poubelle" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
    . '<path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>'
    . '<path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>'
    . '<path d="M10 11v6"/><path d="M14 11v6"/></svg>';
?>
<?= form_open($url, [
    'class'    => 'mots-table__delete-form',
    'onsubmit' => "return confirm('" . esc($confirmation, 'js') . "');",
]) ?>
<?= form_button([
    'type'       => 'submit',
    'content'    => $icone,
    'class'      => 'sio-admin__btn-poubelle',
    'title'      => 'Supprimer définitivement',
    'aria-label' => esc('Supprimer définitivement « ' . $libelle . ' »', 'attr'),
]) ?>
<?= form_close() ?>
