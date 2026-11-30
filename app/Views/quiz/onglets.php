<?php
/**
 * Barre des onglets de l'espace quiz : un onglet par thème + « Aléatoire » + « Mes erreurs ».
 *
 * Variables :
 * - $themeList   : thèmes (objets avec id et nom)
 * - $ongletActif : id du thème affiché (int), 'aleatoire' ou 'erreurs'
 * - $nbErreurs   : nombre de questions ratées par l'utilisateur
 */
$nbErreurs = (int) ($nbErreurs ?? 0);
$erreursActif = $ongletActif === 'erreurs';
$aleatoireActif = $ongletActif === 'aleatoire';
?>
<nav class="quiz-onglets" aria-label="Thèmes des quiz">
    <?php foreach ($themeList as $theme): ?>
        <?php $estActif = ! $erreursActif && (int) $theme->id === (int) $ongletActif; ?>
        <a href="<?= site_url('quiz-tracabilite/' . $theme->id) ?>"
           class="quiz-onglets__lien<?= $estActif ? ' quiz-onglets__lien--actif' : '' ?>"
           <?= $estActif ? 'aria-current="page"' : '' ?>><?= esc($theme->nom) ?></a>
    <?php endforeach; ?>

    <a href="<?= site_url('quiz-tracabilite/aleatoire') ?>"
       class="quiz-onglets__lien quiz-onglets__lien--aleatoire<?= $aleatoireActif ? ' quiz-onglets__lien--actif' : '' ?>"
       <?= $aleatoireActif ? 'aria-current="page"' : '' ?>>Aléatoire</a>

    <a href="<?= site_url('quiz-tracabilite/erreurs') ?>"
       class="quiz-onglets__lien quiz-onglets__lien--erreurs<?= $erreursActif ? ' quiz-onglets__lien--actif' : '' ?>"
       <?= $erreursActif ? 'aria-current="page"' : '' ?>
       aria-label="Mes erreurs, <?= $nbErreurs ?> question<?= $nbErreurs > 1 ? 's' : '' ?> à revoir">
        Mes erreurs
        <span class="quiz-onglets__pastille<?= $nbErreurs > 0 ? ' quiz-onglets__pastille--active' : '' ?>" aria-hidden="true"><?= $nbErreurs ?></span>
    </a>
</nav>
