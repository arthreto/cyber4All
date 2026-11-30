<?php
/**
 * Révision des erreurs - Espace compréhension SIO
 * Chaque question se valide seule, avec sa correction immédiate (public/js/quiz-revision.js).
 * Sans JavaScript : toutes les questions sont affichées, chacune avec son formulaire.
 *
 * Variables :
 * - $questions : questions ratées (ReponseModel::getErreurs())
 * - $idTheme   : thème filtré, null pour tous
 * - $sousTitre : texte sous le titre
 */
$nbQuestions = count($questions);
?>
<div class="quiz-page quiz-revision" data-quiz-revision data-csrf-nom="<?= esc(csrf_token(), 'attr') ?>">

    <?= anchor(base_url('quiz-tracabilite/erreurs'), '← Retour à mes erreurs', ['class' => 'quiz-page__retour']) ?>

    <header class="quiz-page__entete">
        <h1 class="quiz-page__titre">Retravailler mes erreurs</h1>
        <p class="quiz-page__intro"><?= esc($sousTitre) ?></p>
    </header>

    <div class="quiz-revision__progression" data-revision-progression hidden>
        <div class="quiz-revision__compteur">
            <span>Question <span data-revision-courante>1</span> / <?= $nbQuestions ?></span>
            <!-- Nombre de réponses justes / fausses, mis à jour par quiz-revision.js -->
            <span class="quiz-revision__score">
                <span class="quiz-revision__pastille quiz-revision__pastille--bonne">
                    <span aria-hidden="true">✓</span> <span data-revision-bonnes>0 juste</span>
                </span>
                <span class="quiz-revision__pastille quiz-revision__pastille--mauvaise">
                    <span aria-hidden="true">✗</span> <span data-revision-mauvaises>0 fausse</span>
                </span>
            </span>
        </div>
        <div class="quiz-nav__barre" role="progressbar" aria-label="Questions traitées"
             aria-valuemin="0" aria-valuemax="<?= $nbQuestions ?>" aria-valuenow="0" data-revision-barre>
            <span class="quiz-nav__barre-remplie"></span>
        </div>
    </div>

    <div class="quiz-revision__questions">
        <?php foreach ($questions as $index => $question):
            $num = $index + 1;
            $idQuestion = (int) $question['id_question'];
        ?>
            <?= form_open(site_url('quiz-tracabilite/erreurs/repondre'), [
                'class'       => 'quiz-question quiz-revision__question',
                'id'          => 'question-' . $num,
                'data-num'    => $num,
                'aria-labelledby' => 'enonce-' . $num,
            ]) ?>
                <?= form_hidden('id_question', (string) $idQuestion) ?>
                <?= form_hidden('id_theme', (string) ($idTheme ?? 0)) ?>

                <p class="quiz-question__numero">
                    Question <?= $num ?> sur <?= $nbQuestions ?>
                    <?php if (! empty($question['theme_nom'])): ?> · <?= esc($question['theme_nom']) ?><?php endif; ?>
                </p>

                <?php if (isset($question['titre'])): ?>
                    <figure class="quiz-question__exemple">
                        <figcaption class="quiz-question__legende"><?= esc($question['titre']) ?></figcaption>
                        <pre class="quiz-question__detail"><?= esc($question['contenu']) ?></pre>
                    </figure>
                <?php endif; ?>

                <?php if (! empty($question['image'])): ?>
                    <figure class="quiz-question__exemple">
                        <?= img([
                            'src'     => 'images/questions/' . esc($question['image']),
                            'class'   => 'quiz-question__image',
                            'loading' => 'lazy',
                        ]) ?>
                    </figure>
                <?php endif; ?>

                <p id="enonce-<?= $num ?>" class="quiz-question__enonce"><?= esc($question['libelle']) ?></p>

                <fieldset class="quiz-revision__choix">
                    <legend class="quiz-masque-visuel">Votre réponse</legend>
                    <div class="quiz-question__choix">
                        <?php foreach (['1' => 'VRAI', '0' => 'FAUX'] as $valeur => $texte): ?>
                            <label for="q<?= $num ?>-<?= $valeur ?>" class="quiz-choix" data-valeur="<?= $valeur ?>">
                                <input type="radio" id="q<?= $num ?>-<?= $valeur ?>" name="reponse" value="<?= $valeur ?>" required>
                                <?= $texte ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <!-- Correction affichée par quiz-revision.js après validation -->
                <div class="quiz-correction" data-revision-correction aria-live="polite" hidden>
                    <p class="quiz-correction__resume">
                        <span aria-hidden="true" data-revision-icone></span>
                        <span data-revision-titre></span>
                    </p>
                    <div class="quiz-correction__contenu">
                        <p data-revision-detail></p>
                        <p data-revision-explication hidden><strong>Pourquoi ?</strong> <span></span></p>
                    </div>
                </div>

                <p class="quiz-nav__alerte" data-revision-alerte role="alert" hidden></p>

                <div class="quiz-revision__pied">
                    <button type="submit" class="quiz-bouton quiz-bouton--valider" data-revision-valider>Valider ma réponse</button>
                    <button type="button" class="quiz-bouton" data-revision-suivant hidden>
                        <?= $num < $nbQuestions ? 'Question suivante <span aria-hidden="true">→</span>' : 'Voir le bilan <span aria-hidden="true">→</span>' ?>
                    </button>
                </div>
            <?= form_close() ?>
        <?php endforeach; ?>
    </div>

    <!-- Bilan affiché après la dernière question (rempli par quiz-revision.js) -->
    <section class="quiz-bilan" data-revision-bilan aria-labelledby="bilan-titre" hidden>
        <div class="quiz-bilan__entete">
            <p class="quiz-bilan__surtitre">Révision terminée</p>
            <h2 id="bilan-titre" class="quiz-bilan__score">
                <span data-bilan-bonnes>0</span> / <span data-bilan-total><?= $nbQuestions ?></span>
                <span class="quiz-bilan__score-texte">réponses justes</span>
            </h2>
            <p class="quiz-bilan__message" data-bilan-message></p>
        </div>

        <div class="quiz-bilan__actions">
            <a href="<?= site_url('quiz/erreurs') ?>" class="quiz-bouton quiz-bouton--secondaire">Retour à mes erreurs</a>
            <!-- Recharge la révision : seules les erreurs restantes sont reproposées -->
            <a href="<?= site_url('quiz/erreurs/jouer' . ($idTheme !== null ? '/' . (int) $idTheme : '')) ?>"
               class="quiz-bouton" data-bilan-rejouer hidden>Retravailler les erreurs restantes <span aria-hidden="true">→</span></a>
        </div>
        <a href="<?= site_url('quiz-tracabilite/erreurs') ?>" class="quiz-bouton quiz-resultat__action">Retour à mes erreurs <span aria-hidden="true">→</span></a>
    </section>
</div>
<script src="<?= base_url('/js/quiz-revision.js') . '?v=' . filemtime(FCPATH . 'js/quiz-revision.js') ?>" defer></script>
