<?php
// Récupère l'ordre actuel depuis l'URL, ex: ida, idd, moa, mod, ...
$ordre = $_GET['ordre'] ?? 'ida';

// Fonction qui switch le sens pour une colonne donnée
function getSortLink(string $col, string $ordreActuel): string
{
    $prefix = substr($col, 0, 2); // 2 premières lettres pour le champ
    $currentDir = (substr($ordreActuel, 0, 2) === $prefix) ? substr($ordreActuel, 2, 1) : 'd';
    $newDir = ($currentDir === 'a') ? 'd' : 'a';
    return "?ordre={$prefix}{$newDir}";
}

?>
<div class="container">
    <p><?= $indication ?? "" ?></p>

    <div class="mots-table">
        <?php if (empty($utilisateurs)): ?>
            <div class="signalement-empty">
                <div class="signalement-empty__icon">📭</div>
                <div class="signalement-empty__text">Aucun utilisateur</div>
            </div>

        <?php else: ?>
            <div class="mots-table__wrapper">
                <table class="mots-table__table">
                    <thead class="mots-table__header">
                    <tr class="mots-table__header-row">
                        <th scope="col" class="mots-table__header-cell"><a
                                    href="<?= getSortLink('id', $ordre) ?>">ID</a></th>
                        <th scope="col" class="mots-table__header-cell"><a
                                    href="<?= getSortLink('ro', $ordre) ?>">Rôle</a></th>
                        <?php if (empty($actionAdmin)): ?>
                            <th scope="col" class="mots-table__header-cell"><a href="<?= getSortLink('ps', $ordre) ?>">Pseudo</a>
                            </th>
                        <?php endif; ?>
                        <th scope="col" class="mots-table__header-cell"><a
                                    href="<?= getSortLink('em', $ordre) ?>">Email</a></th>
                        <th scope="col" class="mots-table__header-cell"><a href="<?= getSortLink('dc', $ordre) ?>">Date
                                Création</a></th>
                        <th scope="col" class="mots-table__header-cell"><a href="<?= getSortLink('dm', $ordre) ?>">Dernière
                                Modification</a></th>
                        <?php if (empty($actionAdmin)): ?>
                            <th scope="col" class="mots-table__header-cell">Action</th>
                        <?php endif; ?>
                    </tr>
                    </thead>
                    <tbody class="mots-table__body">
                    <?php foreach ($utilisateurs as $utilisateur): ?>
                        <tr class="mots-table__body-row">
                            <td class="mots-table__cell mots-table__cell--id"><?= $utilisateur->id ?></td>
                            <td class="mots-table__cell"><?= $utilisateur->role ?></td>
                            <td class="mots-table__cell">
                                <?php if (empty($actionAdmin)): ?>
                                    <?php // Pas encore de page de modification d'un utilisateur : pseudo sans lien ?>
                                    <?= esc($utilisateur->pseudo) ?>
                                <?php else: ?>
                                    <a href="<?= base_url($actionAdmin . $utilisateur->id) ?>" class="mots-table__link">
                                        <?= esc($utilisateur->pseudo) ?>
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td class="mots-table__cell"><?= esc($utilisateur->email ?? '--') ?></td>

                            <td class="mots-table__cell mots-table__date"><?= $utilisateur->date_creation ?></td>
                            <td class="mots-table__cell mots-table__date"><?= $utilisateur->date_modif ?? '--' ?></td>
                            <?php if (empty($actionAdmin)): ?>
                                <td class="mots-table__cell">
                                    <?php
                                    // Pas de suppression d'un compte administrateur (refusée aussi côté serveur)
                                    if ($utilisateur->role !== 'admin'):
                                    // Confirmation du navigateur ; le pseudo est lu dans data-pseudo (pas dans le code JavaScript)
                                    $attributs = [
                                            'method' => 'POST',
                                            'class' => 'mots-table__delete-form',
                                            'data-pseudo' => $utilisateur->pseudo,
                                            'onsubmit' => "return confirm('Supprimer l\\'utilisateur « ' + this.dataset.pseudo + ' » ? Cette action est irréversible.')"
                                    ];
                                    echo form_open(base_url('floribondant/utilisateurs/supprimer'), $attributs);
                                    echo form_hidden('id_utilisateur', (string)$utilisateur->id);

                                    $buttonAttributes = [
                                            'name' => 'supprimer',
                                            'class' => 'mots-table__delete-btn',
                                            'title' => 'Supprimer l\'utilisateur',
                                            'aria-label' => 'Supprimer l\'utilisateur ' . $utilisateur->pseudo
                                    ];
                                    echo form_submit($buttonAttributes, '🗑️');
                                    echo form_close();
                                    endif;
                                    ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        <?php if (!empty($pager)): ?>
            <!-- Pagination -->
            <div class="pagination">
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
