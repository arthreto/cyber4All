<?= link_tag(base_url('/css/groupe_c_css/quiz.css')) ?>

<?php
$pourcentage = $total > 0 ? (int) round($score / $total * 100) : 0;

if ($pourcentage === 100) {
    $titre = 'Parfait !';           $message = 'Aucune erreur, tu maîtrises les piliers du DICT.';
} elseif ($pourcentage >= 70) {
     $titre = 'Très bien !';         $message = 'Tu as de solides bases en cybersécurité.';
} elseif ($pourcentage >= 40) {
    ; $titre = 'Pas mal !';           $message = 'Encore un petit effort pour tout retenir.';
} else {
    ; $titre = 'Continue !';          $message = 'Rejoue pour t\'entraîner, tu vas progresser.';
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
                <?= form_open('quiz/start') ?>
                <?= form_hidden('duree', (string)$total) ?>
                <?= form_button([
                        'type' => 'submit',
                        'content' => 'Rejouer (' . $total . ' questions) ↻',
                        'class' => 'btn-lancer',
                ]) ?>
                <?= form_close() ?>

            </div>

        </div>
    </div>
</main>