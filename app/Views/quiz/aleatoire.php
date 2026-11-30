<?php
/**
 * Onglet « Aléatoire » - Espace compréhension SIO
 * Choix du thème (ou « Aléatoire » : tous les thèmes) et du nombre de questions,
 * puis lancement du quiz (QuizController::jouerAleatoire()).
 *
 * Variables :
 * - $themeList      : thèmes (onglets et choix)
 * - $nbParTheme     : [id_theme => nombre de questions jouables]
 * - $choixNb        : nombres de questions proposés
 * - $nbDefaut       : nombre coché par défaut
 * - $themeAleatoire : valeur du choix « tous les thèmes »
 * - $nbErreurs      : nombre total de questions ratées (onglet « Mes erreurs »)
 */
$nbTotal = array_sum($nbParTheme);
?>
<div class="quiz-page">

    <!-- Fil d'Ariane -->
    <nav class="quiz-ariane" aria-label="Fil d'Ariane">
        <ol class="quiz-ariane__liste">
            <li class="quiz-ariane__item">Comprendre les accès</li>
            <li class="quiz-ariane__item"><a href="<?= site_url('quiz-tracabilite') ?>" class="quiz-ariane__lien">Quiz Vrai / Faux</a></li>
            <li class="quiz-ariane__item" aria-current="page">Aléatoire</li>
        </ol>
    </nav>

    <header class="quiz-page__entete">
        <h1 class="quiz-page__titre">Quiz Vrai / Faux</h1>
        <p class="quiz-page__intro">Chaque réponse est corrigée avec son explication.</p>
    </header>

    <?= view('quiz/onglets', [
        'themeList'   => $themeList,
        'ongletActif' => 'aleatoire',
        'nbErreurs'   => $nbErreurs,
    ]) ?>

    <section class="quiz-liste" aria-labelledby="quiz-aleatoire-titre">
        <div class="quiz-liste__entete">
            <h2 id="quiz-aleatoire-titre" class="quiz-liste__titre">Quiz aléatoire</h2>
            <p class="quiz-erreurs__intro">Des questions tirées au hasard. Les mauvaises réponses sont ajoutées à « Mes erreurs ».</p>
        </div>

        <?php if ($nbTotal === 0): ?>
            <div class="quiz-erreurs__vide">
                <p class="quiz-erreurs__vide-titre">Aucune question disponible</p>
                <p>Aucun thème ne contient de question pour l'instant.</p>
            </div>
        <?php else: ?>
            <!-- GET : l'adresse du quiz garde les choix (bouton « Nouveau tirage ») -->
            <form action="<?= site_url('quiz-tracabilite/aleatoire/jouer') ?>" method="get" class="quiz-aleatoire">

                <fieldset class="quiz-aleatoire__groupe">
                    <legend class="quiz-aleatoire__legende">Thème</legend>
                    <div class="quiz-aleatoire__choix">
                        <label class="quiz-choix quiz-aleatoire__option">
                            <input type="radio" name="theme" value="<?= esc($themeAleatoire) ?>" checked>
                            <span>Aléatoire <span class="quiz-aleatoire__detail">tous les thèmes · <?= $nbTotal ?></span></span>
                        </label>

                        <?php foreach ($themeList as $theme):
                            $nb = (int) ($nbParTheme[(int) $theme->id] ?? 0);
                        ?>
                            <label class="quiz-choix quiz-aleatoire__option">
                                <input type="radio" name="theme" value="<?= (int) $theme->id ?>" <?= $nb === 0 ? 'disabled' : '' ?>>
                                <span><?= esc($theme->nom) ?> <span class="quiz-aleatoire__detail"><?= $nb ?> question<?= $nb > 1 ? 's' : '' ?></span></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <fieldset class="quiz-aleatoire__groupe">
                    <legend class="quiz-aleatoire__legende">Nombre de questions</legend>
                    <div class="quiz-aleatoire__choix">
                        <?php foreach ($choixNb as $nb): ?>
                            <label class="quiz-choix quiz-aleatoire__option quiz-aleatoire__option--nombre">
                                <input type="radio" name="nb" value="<?= (int) $nb ?>" <?= $nb === $nbDefaut ? 'checked' : '' ?>>
                                <?= (int) $nb ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <p class="quiz-aleatoire__aide">Si le thème contient moins de questions, toutes ses questions sont posées.</p>
                </fieldset>

                <div class="quiz-aleatoire__pied">
                    <button type="submit" class="quiz-bouton">Lancer le quiz <span aria-hidden="true">→</span></button>
                </div>
            </form>
        <?php endif; ?>
    </section>
</div>
