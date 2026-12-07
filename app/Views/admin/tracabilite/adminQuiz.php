<?php
/**
 * Liste des quiz
 *
 * @author Arthur
 */
// Liens du filtre par thème et de la pagination
$liensThemes = [];
foreach ($filtreThemes as $lien) {
    $attributs = ['class' => 'sio-admin__theme-lien'];
    if ($lien['actif']) {
        $attributs['aria-current'] = 'true';
    }
    $liensThemes[] = anchor($lien['url'], esc($lien['nom']), $attributs);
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

    <!-- Nombre de quiz, filtre par thème et bouton d'ajout -->
    <div class="sio-admin__barre-liste">
        <h2 class="sio-admin__titre sio-admin__titre--section">
            <?php if ($totalQuiz === 0): ?>
                Aucun quiz
            <?php else: ?>
                <?= $totalQuiz ?> quiz
            <?php endif; ?>
        </h2>

        <nav class="sio-admin__themes" aria-label="Filtrer les quiz par thème">
            <span class="sio-admin__themes-titre">Thème</span>
            <?= ul($liensThemes, ['class' => 'sio-admin__themes-liste']) ?>
        </nav>

        <?= anchor('floribondant/theme/quiz/ajouter', 'Ajouter un quiz', ['class' => 'glossary-form__trigger']) ?>
    </div>

    <?php if ($totalQuiz === 0): ?>

        <!-- Aucun quiz à afficher -->
        <div class="sio-admin__vide">
            <?php if ($themeSelect > 0): ?>
                <p>Ce thème n'a encore aucun quiz.</p>
            <?php else: ?>
                <p>Aucun quiz n'a encore été créé.</p>
            <?php endif; ?>
            <?= anchor('floribondant/theme/quiz/ajouter', 'Ajouter un quiz', ['class' => 'sio-admin__btn-secondaire']) ?>
        </div>

    <?php else: ?>

        <!-- Rappel du tri en cours -->
        <?php if ($messageTri !== null): ?>
            <p class="sio-admin__etat">
                <?= $messageTri ?>
                <?= anchor($urlSansTri, 'Revenir à l\'ordre par défaut') ?>
            </p>
        <?php endif; ?>

        <!-- Tableau des quiz -->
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
                    <?php foreach ($quizList as $quiz): ?>
                        <?php
                        $urlModifier = 'floribondant/theme/quiz/modifier/' . $quiz['id'];
                        $nbQuestions = (int) $quiz['nb_questions'];
                        $nbPrevu = (int) ($quiz['nb_prevu'] ?? 0);

                        $estActif = (int) ($quiz['actif'] ?? 1) === 1;
                        ?>
                        <?php
                        $classesLigne = 'mots-table__body-row';
                        if (! $estActif) {
                            $classesLigne .= ' sio-admin__ligne--inactive';
                        }
                        if ((int) $quiz['id'] === $idNouveau) {
                            $classesLigne .= ' sio-admin__ligne--nouvelle';
                        }
                        ?>
                        <tr class="<?= $classesLigne ?>">
                            <td class="mots-table__cell">
                                <?= anchor($urlModifier, esc($quiz['titre']), ['class' => 'mots-table__link mots-table__titre', 'title' => $quiz['titre']]) ?>
                            </td>
                            <td class="mots-table__cell">
                                <span class="sio-admin__badge"><?= esc($quiz['theme_nom'] ?? '--') ?></span>
                            </td>
                            <td class="mots-table__cell">
                                <?php if ($nbQuestions === 0): ?>
                                    <!-- Quiz vide -->
                                    <span class="sio-admin__badge sio-admin__badge--faux">Aucune question</span>
                                <?php elseif ($nbPrevu > 0 && $nbQuestions !== $nbPrevu): ?>
                                    <!-- Quiz incomplet -->
                                    <?= $nbQuestions ?> / <?= $nbPrevu ?> questions
                                    <span class="sio-admin__badge sio-admin__badge--faux" title="Une question du quiz a été désactivée : modifiez le quiz pour la remplacer.">Incomplet</span>
                                <?php elseif ($nbQuestions === 1): ?>
                                    1 question
                                <?php else: ?>
                                    <?= $nbQuestions ?> questions
                                <?php endif; ?>
                            </td>
                            <td class="mots-table__cell">
                                <?php if ($estActif): ?>
                                    Oui
                                <?php else: ?>
                                    <span class="mots-table__author--na">Non</span>
                                <?php endif; ?>
                            </td>
                            <td class="mots-table__cell">
                                <div class="sio-admin__ligne-actions">
                                    <?= anchor($urlModifier, 'Modifier', ['class' => 'sio-admin__btn-secondaire sio-admin__btn--petit']) ?>

                                    <!-- Désactiver le quiz -->
                                    <?php if ($estActif): ?>
                                        <?= form_open('floribondant/theme/quiz/desactiver/' . $quiz['id'], [
                                            'class'    => 'mots-table__delete-form',
                                            'onsubmit' => "return confirm('Désactiver le quiz « " . esc($quiz['titre'], 'js') . " » ? Il ne sera plus proposé sur la page des quiz. Vous pourrez le réactiver depuis cette liste.');",
                                        ]) ?>
                                        <?= form_hidden('id_quiz', (string) $quiz['id']) ?>
                                        <?= form_button(['type' => 'submit', 'content' => 'Désactiver', 'class' => 'sio-admin__btn-supprimer']) ?>
                                        <?= form_close() ?>
                                    <?php else: ?>
                                        <!-- Réactiver le quiz -->
                                        <?= view('admin/tracabilite/boutonReactiver', [
                                            'url'    => 'floribondant/theme/quiz/reactiver/' . $quiz['id'],
                                            'raison' => $raisonsReactivation[(int) $quiz['id']] ?? null,
                                        ]) ?>
                                        <!-- Supprimer définitivement le quiz -->
                                        <?= view('admin/tracabilite/boutonSupprimer', [
                                            'url'     => 'floribondant/theme/quiz/supprimer/' . $quiz['id'],
                                            'libelle' => (string) $quiz['titre'],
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
                <nav class="pagination" aria-label="Pages de la liste des quiz">
                    <?= ul($liensPages) ?>
                </nav>
            <?php endif; ?>
        </div>

    <?php endif; ?>

</div>

