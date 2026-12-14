<?php
/**
 * Vue : affichage d'une question du quiz DICT.
 *
 * Montre la progression (numéro de question, score, barre), le mot à
 * classer et un formulaire de 4 cases à cocher (D, I, C, T). Plusieurs
 * réponses peuvent être justes. Le bouton « Valider » reste désactivé tant
 * qu'aucune case n'est cochée (script JavaScript en bas de page).
 *
 * Variables attendues du contrôleur :
 * @var int   $numero   Numéro de la question en cours
 * @var int   $total    Nombre total de questions du quiz
 * @var int   $score    Score actuel de l'utilisateur
 * @var array $question Question courante, clés utilisées : 'mot' (terme) et 'question' (énoncé)
 *
 * Formulaire : POST vers quiz/question avec le tableau « reponses[] »
 * (1 = Disponibilité, 2 = Intégrité, 3 = Confidentialité, 4 = Traçabilité).
 */
?>
<?= link_tag(base_url('/css/groupe_c_css/quiz.css')) ?>

<body>

<main>
    <div class="presentation presentation--retour">
        <div class="retour-question">
            <!-- bouton retour avec l image -->
            <?php
            /**
             * Image du bouton de retour vers la page d'accueil du quiz.
             * Passée au helper img() puis encadrée par un lien (anchor) vers /quiz.
             */
            $image = ['src' => '/images/quiz/dict_retour.png',
                    'alt' => 'Bouton retour',
                    'class' => 'btn-image_retour'];
            ?>

            <?= anchor(base_url() . 'quiz', img($image));
            ?>


        </div>
    </div>
    <div class="progression-ligne">
        <div class="progression">
            <div class="prog-infos">
                <span class="prog-question">Question <?= esc($numero) ?> / <?= esc($total) ?></span>
                <span class="prog-score">Score : <?= esc($score) ?></span>
            </div>

            <progress class="prog-barre" value="<?= esc($numero) ?>" max="<?= esc($total) ?>"></progress>
        </div>
    </div>


    <div class="panneau">
        <div class="titre_quiz">
            <h1><?= esc($question['mot']) ?></h1>
        </div>
        <div class="sous_titre">
            <p><?= esc($question['question']) ?></p>
            <p>Plusieurs réponses peuvent être justes</p>
        </div>
        <?php
        /**
         * Ouverture du formulaire de réponse (POST vers quiz/question).
         * Chaque carte ci-dessous contient une case à cocher (reponses[]) et
         * son label associé par l'attribut id.
         */
        ?>
        <?= form_open('quiz/question', ['id' => 'form-question']) ?>

        <div class="cartes">
            <div class="carte-question carte--d">
                <?= form_checkbox(['name' => 'reponses[]', 'id' => 'rep1', 'value' => '1']) ?>
                <?= form_label(
                        '<span class="lettre">D</span><span><strong>Disponibilité</strong></span>',
                        'rep1',
                        ['class' => 'carte-label']
                ) ?>
            </div>

            <div class="carte-question carte--i">
                <?= form_checkbox(['name' => 'reponses[]', 'id' => 'rep2', 'value' => '2']) ?>
                <?= form_label(
                        '<span class="lettre">I</span><span><strong>Intégrité</strong></span>',
                        'rep2',
                        ['class' => 'carte-label']
                ) ?>
            </div>

            <div class="carte-question carte--c">
                <?= form_checkbox(['name' => 'reponses[]', 'id' => 'rep3', 'value' => '3']) ?>
                <?= form_label(
                        '<span class="lettre">C</span><span><strong>Confidentialité</strong></span>',
                        'rep3',
                        ['class' => 'carte-label']
                ) ?>
            </div>

            <div class="carte-question carte--t">
                <?= form_checkbox(['name' => 'reponses[]', 'id' => 'rep4', 'value' => '4']) ?>
                <?= form_label(
                        '<span class="lettre">T</span><span><strong>Traçabilité</strong></span>',
                        'rep4',
                        ['class' => 'carte-label']
                ) ?>
            </div>
        </div>

        <div class="ligne-bouton">
            <?= form_submit('valider', 'Valider →', ['id' => 'btn-valider', 'class' => 'btn-val', 'disabled' => 'disabled']) ?>
        </div>

        <?= form_close() ?>
    </div>
    <!-- script en java pour desactivez le bouton si il n y a pas au moin une case coche -->
    <script>
        /**
         * Références DOM : le formulaire, le bouton de validation et les cases à cocher.
         */
        const form   = document.getElementById('form-question');
        const bouton = document.getElementById('btn-valider');
        const cases  = form.querySelectorAll('input[type="checkbox"]');

        /**
         * Active le bouton « Valider » si au moins une case est cochée,
         * le désactive sinon.
         *
         * @returns {void}
         */
        function majBouton() {
            const auMoinsUne = Array.from(cases).some(c => c.checked);
            bouton.disabled = !auMoinsUne;
        }

        cases.forEach(c => c.addEventListener('change', majBouton));
        majBouton();
    </script>
</main>