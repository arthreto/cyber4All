<?php
/**
 * Liste des extraits
 *
 * @author Arthur
 */
// Liens du filtre par type et de la pagination
$liensTypes = [];
foreach ($filtreTypes as $lien) {
    $attributs = ['class' => 'sio-admin__theme-lien'];
    if ($lien['actif']) {
        $attributs['aria-current'] = 'true';
    }
    $liensTypes[] = anchor($lien['url'], esc($lien['nom']), $attributs);
}

$liensPages = [];
foreach ($pages as $p) {
    if ($p['actuelle']) {
        $liensPages[] = '<span aria-current="page">' . $p['numero'] . '</span>';
    } else {
        $liensPages[] = anchor($p['url'], (string) $p['numero']);
    }
}
?>

<div class="sio-admin__section">

    <!-- Message de succès ou d'erreur -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="notification notification--success" role="status">
            <h3><?= esc(session()->getFlashdata('success')) ?></h3>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="notification notification--error" role="alert">
            <h3><?= esc(session()->getFlashdata('error')) ?></h3>
        </div>
    <?php endif; ?>

    <!-- Nombre d'extraits, filtre par type et bouton d'ajout -->
    <div class="sio-admin__barre-liste">
        <h2 class="sio-admin__titre sio-admin__titre--section">
            <?php if ($totalExtraits === 0): ?>
                Aucun extrait
            <?php else: ?>
                <?= $totalExtraits ?> extrait<?= $totalExtraits > 1 ? 's' : '' ?>
            <?php endif; ?>
        </h2>

        <nav class="sio-admin__themes" aria-label="Filtrer les extraits par type">
            <span class="sio-admin__themes-titre">Type</span>
            <?= ul($liensTypes, ['class' => 'sio-admin__themes-liste']) ?>
        </nav>

        <?= anchor('floribondant/theme/extrait/ajouter', 'Ajouter un extrait', ['class' => 'glossary-form__trigger']) ?>
    </div>

    <?php if ($totalExtraits === 0): ?>

        <!-- Aucun extrait à afficher -->
        <div class="sio-admin__vide">
            <?php if ($typeSelect !== null): ?>
                <p>Aucun extrait de type « <?= esc($typesExtrait[$typeSelect]) ?> » pour l'instant.</p>
            <?php else: ?>
                <p>Aucun extrait n'a encore été créé.</p>
            <?php endif; ?>
            <?= anchor('floribondant/theme/extrait/ajouter', 'Ajouter un extrait', ['class' => 'sio-admin__btn-secondaire']) ?>
        </div>

    <?php else: ?>

        <!-- Rappel du tri en cours -->
        <?php if ($messageTri !== null): ?>
            <p class="sio-admin__etat">
                <?= $messageTri ?>
                <?= anchor($urlSansTri, 'Revenir à l\'ordre par défaut') ?>
            </p>
        <?php endif; ?>

        <!-- Tableau des extraits -->
        <div class="mots-table">
            <div class="mots-table__wrapper">
                <table class="mots-table__table">
                    <thead class="mots-table__header">
                    <tr class="mots-table__header-row">
                        <!-- En-têtes triables -->
                        <?php foreach ($colonnes as $colonne): ?>
                            <?php if ($colonne['url'] === null): ?>
                                <th scope="col" class="mots-table__header-cell"><?= $colonne['texte'] ?></th>
                            <?php else: ?>
                                <th scope="col" class="mots-table__header-cell mots-table__header-cell--tri" aria-sort="<?= $colonne['aria_sort'] ?>">
                                    <?= anchor($colonne['url'], $colonne['texte'], ['class' => 'mots-table__tri', 'title' => $colonne['infobulle']]) ?>
                                </th>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <th scope="col" class="mots-table__header-cell">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="mots-table__body">
                    <?php foreach ($extraitList as $extrait): ?>
                        <?php
                        $urlModifier = 'floribondant/theme/extrait/modifier/' . $extrait['id'];
                        $nbQuestions = (int) $extrait['nb_questions'];

                        // Extrait désactivé
                        $estActif = (int) ($extrait['actif'] ?? 1) === 1;

                        $classesLigne = 'mots-table__body-row';
                        if (! $estActif) {
                            $classesLigne .= ' sio-admin__ligne--inactive';
                        }
                        if ((int) $extrait['id'] === $idNouveau) {
                            $classesLigne .= ' sio-admin__ligne--nouvelle';
                        }

                        // Message de confirmation de la désactivation
                        $confirmation = 'Désactiver l\'extrait « ' . $extrait['titre'] . ' » ?';
                        if ($nbQuestions > 0) {
                            $confirmation .= ' Les ' . $nbQuestions . ' question(s) qui l\'utilisent seront désactivées, et les quiz qui n\'ont plus assez de questions aussi.';
                        }
                        $confirmation .= ' Vous pourrez le réactiver depuis cette liste.';
                        $confirmation = esc($confirmation, 'js');
                        ?>
                        <tr class="<?= $classesLigne ?>">
                            <td class="mots-table__cell">
                                <?= anchor($urlModifier, esc($extrait['titre']), ['class' => 'mots-table__link']) ?>
                                <?php if (! $estActif): ?>
                                    <span class="sio-admin__badge sio-admin__badge--faux">Inactif</span>
                                <?php endif; ?>
                            </td>
                            <td class="mots-table__cell">
                                <span class="sio-admin__badge"><?= esc($typesExtrait[$extrait['type']] ?? $extrait['type']) ?></span>
                            </td>
                            <td class="mots-table__cell">
                                <!-- Début du contenu -->
                                <code class="sio-admin__extrait-debut" title="<?= esc((string) $extrait['contenu'], 'attr') ?>"><?= esc($extrait['debut']) ?></code>
                            </td>
                            <td class="mots-table__cell">
                                <?php if ($nbQuestions === 0): ?>
                                    <span class="mots-table__author--na">Aucune</span>
                                <?php elseif ($nbQuestions === 1): ?>
                                    1 question
                                <?php else: ?>
                                    <?= $nbQuestions ?> questions
                                <?php endif; ?>
                            </td>
                            <td class="mots-table__cell">
                                <div class="sio-admin__ligne-actions">
                                    <?= anchor($urlModifier, 'Modifier', ['class' => 'sio-admin__btn-secondaire sio-admin__btn--petit']) ?>

                                    <!-- Désactiver l'extrait -->
                                    <?php if ($estActif): ?>
                                    <?= form_open('floribondant/theme/extrait/desactiver/' . $extrait['id'], [
                                        'class'    => 'mots-table__delete-form',
                                        'onsubmit' => 'return confirm(\'' . $confirmation . '\');',
                                    ]) ?>
                                    <?= form_button(['type' => 'submit', 'content' => 'Désactiver', 'class' => 'sio-admin__btn-supprimer']) ?>
                                    <?= form_close() ?>
                                    <?php else: ?>
                                    <!-- Réactiver l'extrait -->
                                    <?= view('admin/tracabilite/boutonReactiver', [
                                        'url'    => 'floribondant/theme/extrait/reactiver/' . $extrait['id'],
                                        'raison' => $raisonsReactivation[(int) $extrait['id']] ?? null,
                                    ]) ?>
                                    <!-- Supprimer définitivement l'extrait (ses questions sont gardées, sans extrait) -->
                                    <?= view('admin/tracabilite/boutonSupprimer', [
                                        'url'           => 'floribondant/theme/extrait/supprimer/' . $extrait['id'],
                                        'libelle'       => (string) $extrait['titre'],
                                        'avertissement' => $nbQuestions > 0
                                            ? $nbQuestions . ' question(s) qui l\'utilisent seront gardées, mais sans extrait.'
                                            : '',
                                    ]) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if (count($liensPages) > 1): ?>
                <nav class="pagination" aria-label="Pages de la liste des extraits">
                    <?= ul($liensPages) ?>
                </nav>
            <?php endif; ?>
        </div>

    <?php endif; ?>

</div>


