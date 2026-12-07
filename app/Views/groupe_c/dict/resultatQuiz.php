<?php
/**
 * Vue : page de résultats de fin de quiz DICT.
 *
 * Affiche un titre et un message selon le pourcentage de réussite, un
 * cercle de progression, les statistiques (bonnes réponses / erreurs), un
 * lien vers l'accueil et un panneau dépliable « Rejouer » permettant de
 * relancer un quiz en choisissant le nombre de questions.
 *
 * Variables attendues du contrôleur :
 * @var int $score Nombre de bonnes réponses
 * @var int $total Nombre total de questions
 *
 * Formulaire de rejeu : POST vers quiz/start avec le champ « duree » (5, 10 ou 15).
 */
?>
<?= link_tag(base_url('/css/groupe_c_css/quiz.css')) ?>

<?php
/**
 * Calcule le pourcentage de réussite (0 si aucune question).
 *
 * @var int $pourcentage Score arrondi à l'entier le plus proche, en %
 */
$pourcentage = $total > 0 ? (int)round($score / $total * 100) : 0;

/**
 * Choisit le titre et le message d'encouragement selon le pourcentage :
 * 100 % → Parfait, >= 70 % → Très bien, >= 40 % → Pas mal, sinon → Continue.
 *
 * @var string $titre
 * @var string $message
 */
if ($pourcentage === 100) {
    $titre = 'Parfait !';
    $message = 'Aucune erreur, tu maîtrises les piliers du DICT.';
} elseif ($pourcentage >= 70) {
    $titre = 'Très bien !';
    $message = 'Tu as de solides bases en cybersécurité.';
} elseif ($pourcentage >= 40) {
    ;
    $titre = 'Pas mal !';
    $message = 'Encore un petit effort pour tout retenir.';
} else {
    ;
    $titre = 'Continue !';
    $message = 'Rejoue pour t\'entraîner, tu vas progresser.';
}
?>

<main>
    <div class="resultat-ligne">
        <div class="panneau resultat">

            <p class="nom_train">Entraînement DICT terminé</p>
            <h1 class="resultat-titre"><?= esc($titre) ?></h1>
            <p class="resultat-message"><?= esc($message) ?></p>

            <div class="resultat-cercle" style="--pct: <?= $pourcentage ?>">
                <div class="resultat-cercle-interieur">
                    <span class="resultat-score"><?= esc($score) ?><small>/<?= esc($total) ?></small></span>
                    <span class="resultat-pct"><?= $pourcentage ?> %</span>
                </div>
            </div>

            <div class="resultat-stats">
                <div class="stat stat-ok">
                    <strong><?= esc($score) ?></strong>
                    <span>Bonne<?= $score > 1 ? 's' : '' ?> réponse<?= $score > 1 ? 's' : '' ?></span>
                </div>
                <div class="stat stat-ko">
                    <strong><?= esc($total - $score) ?></strong>
                    <span>Erreurs<?= ($total - $score) > 1 ? 's' : '' ?></span>
                </div>
            </div>

            <div class="resultat-boutons">
                <?= anchor('/', 'Accueil', ['class' => 'btn-secondaire']) ?>
            </div>

            <?php
            /**
             * Panneau dépliable « Rejouer » : formulaire de relance du quiz
             * avec choix du nombre de questions (5, 10 ou 15).
             */
            ?>
            <details class="rejouer">
                <summary class="btn-secondaire">Rejouer ↻</summary>

                <?= form_open('quiz/start', ['class' => 'rejouer-form']) ?>

                <div class="rejouer-ligne">
                    <div class="panneau resultat">
                        <div class="ligne-duree">
                            <div class="rejouer-duree">
                                <div class="rejouer-texte">
                                    <h2>Nombre de questions</h2>
                                    <p>Combien de questions voulez-vous ?</p>
                                </div>

                                <div class="rejouer-choix">
                                    <!--form_radio() génère un <input type="radio">, $bloque ajoute des attributs (ex. disabled) si verrouillé -->
                                    <?= form_radio(array_merge(['name' => 'duree', 'id' => 'duree5', 'value' => '5', 'checked' => true])) ?>
                                    <!-- form_label() génère un <label> relié au radio via son id -->
                                    <?= form_label('5', 'duree5') ?>

                                    <?= form_radio(array_merge(['name' => 'duree', 'id' => 'duree10', 'value' => '10', 'checked' => false])) ?>
                                    <?= form_label('10', 'duree10') ?>

                                    <?= form_radio(array_merge(['name' => 'duree', 'id' => 'duree15', 'value' => '15', 'checked' => false])) ?>
                                    <?= form_label('15', 'duree15') ?>
                                </div>
                            </div>

                            <div class="rejouer-separateur"></div>

                            <div class="rejouer-bouton">
                                <?= form_button([
                                        'type'    => 'submit',
                                        'content' => 'Lancer le quiz →',
                                        'class'   => 'btn-lancer',
                                ]) ?>
                            </div>

                        </div>

                        <?= form_close() ?>
            </details>
        </div>
    </div>
</main>