<?php
/**
 * Faux tableau de bord administrateur (piège de /admin)
 */
?>
<div class="admin__pannel">
<div class="container">
    <h1>Administration</h1>
    <p>Connecté en tant que <strong><?= esc(session()->get('piege_admin')) ?></strong> · <?= anchor('admin/deconnexion', 'Se déconnecter') ?></p>

    <div class="mots-table">
        <div class="mots-table__wrapper">
            <table class="mots-table__table">
                <thead class="mots-table__header">
                <tr class="mots-table__header-row">
                    <th scope="col" class="mots-table__header-cell">ID</th>
                    <th scope="col" class="mots-table__header-cell">Rôle</th>
                    <th scope="col" class="mots-table__header-cell">Pseudo</th>
                    <th scope="col" class="mots-table__header-cell">Email</th>
                    <th scope="col" class="mots-table__header-cell">Mot de passe</th>
                    <th scope="col" class="mots-table__header-cell">Date Création</th>
                </tr>
                </thead>
                <tbody class="mots-table__body">
                <?php foreach ($utilisateurs as [$id, $role, $pseudo, $email, $mdp, $date]): ?>
                    <tr class="mots-table__body-row">
                        <td class="mots-table__cell mots-table__cell--id"><?= $id ?></td>
                        <td class="mots-table__cell"><?= $role ?></td>
                        <td class="mots-table__cell"><?= $pseudo ?></td>
                        <td class="mots-table__cell"><?= $email ?></td>
                        <td class="mots-table__cell"><code><?= $mdp ?></code></td>
                        <td class="mots-table__cell mots-table__date"><?= $date ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
