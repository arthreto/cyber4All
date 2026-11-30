<?php
/**
 * Onglet « Mes erreurs » - Espace compréhension SIO
 *
 * Variables :
 * - $themeList       : thèmes (onglets)
 * - $erreursParTheme : [id_theme => ['id', 'nom', 'questions' => [...]]]
 * - $nbErreurs       : nombre total de questions ratées
 */
?>
<div class="quiz-page">

    <!-- Fil d'Ariane -->
    <nav class="quiz-ariane" aria-label="Fil d'Ariane">
        <ol class="quiz-ariane__liste">
            <li class="quiz-ariane__item">Comprendre les accès</li>
            <li class="quiz-ariane__item"><a href="<?= site_url('quiz-tracabilite') ?>" class="quiz-ariane__lien">Quiz Vrai / Faux</a></li>
            <li class="quiz-ariane__item" aria-current="page">Mes erreurs</li>
        </ol>
    </nav>

    <header class="quiz-page__entete">
        <h1 class="quiz-page__titre">Quiz Vrai / Faux</h1>
        <p class="quiz-page__intro">Chaque réponse est corrigée avec son explication.</p>
    </header>

    <?= view('quiz/onglets', [
        'themeList'   => $themeList,
        'ongletActif' => 'erreurs',
        'nbErreurs'   => $nbErreurs,
    ]) ?>

    <section class="quiz-liste" aria-labelledby="quiz-erreurs-titre">
        <div class="quiz-erreurs__entete">
            <div class="quiz-liste__entete">
                <h2 id="quiz-erreurs-titre" class="quiz-liste__titre">Mes erreurs</h2>
                <p class="quiz-erreurs__intro">Une question disparaît de la liste dès que vous y répondez juste.</p>
            </div>
            <?php if ($nbErreurs > 0): ?>
                <a href="<?= site_url('quiz-tracabilite/erreurs/jouer') ?>" class="quiz-bouton">
                    Tout retravailler (<?= $nbErreurs ?>) <span aria-hidden="true">→</span>
                </a>
            <?php endif; ?>
        </div>

        <?php if ($erreursParTheme === []): ?>
            <div class="quiz-erreurs__vide">
                <p class="quiz-erreurs__vide-titre">Aucune erreur à revoir</p>
                <p>Toutes vos réponses sont justes pour l'instant. Continuez avec un nouveau quiz.</p>
                <a href="<?= site_url('quiz-tracabilite') ?>" class="quiz-page__lecon">Voir les quiz <span aria-hidden="true">→</span></a>
            </div>
        <?php else: ?>
            <div class="quiz-erreurs__themes">
                <?php foreach ($erreursParTheme as $theme):
                    $nb = count($theme['questions']);
                ?>
                    <article class="quiz-erreurs__theme" aria-labelledby="erreurs-theme-<?= (int) $theme['id'] ?>">
                        <div class="quiz-erreurs__theme-entete">
                            <div>
                                <h3 id="erreurs-theme-<?= (int) $theme['id'] ?>" class="quiz-carte__titre"><?= esc($theme['nom']) ?></h3>
                                <p class="quiz-carte__questions"><?= $nb ?> question<?= $nb > 1 ? 's' : '' ?> à revoir</p>
                            </div>
                            <?= anchor(
                                base_url('quiz-tracabilite/erreurs/jouer/' . (int) $theme['id']),
                                'Retravailler ce thème <span aria-hidden="true">→</span>',
                                [
                                    'class'      => 'quiz-carte__btn quiz-erreurs__btn',
                                    'aria-label' => 'Retravailler les ' . $nb . ' erreurs du thème ' . $theme['nom'],
                                ]
                            ) ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
