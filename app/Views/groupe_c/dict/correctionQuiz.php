<?php
/**
 * Vue : correction d'une question du quiz DICT.
 *
 * Affichée après la validation d'une réponse. Indique si la réponse est
 * correcte, partiellement correcte ou fausse, puis réaffiche les 4 cartes
 * en marquant celles cochées correctement (ok), cochées à tort (ko) et
 * celles oubliées (oubli). Propose une explication dépliable et un bouton
 * vers la question suivante ou les résultats.
 *
 * Variables attendues du contrôleur :
 * @var int   $numero     Numéro de la question corrigée
 * @var int   $total      Nombre total de questions
 * @var int   $score      Score actuel
 * @var bool  $fini       true s'il s'agissait de la dernière question
 * @var array $correction Détail de la correction, clés utilisées :
 *                        - 'mot'         (string) terme de la question
 *                        - 'question'    (string) énoncé
 *                        - 'coches'      (int[])  ids cochés par l'utilisateur
 *                        - 'bonnes'      (int[])  ids des bonnes réponses
 *                        - 'juste'       (bool)   réponse entièrement correcte
 *                        - 'explication' (string) texte d'explication (optionnel)
 */
?>
<?= link_tag(base_url('/css/groupe_c_css/quiz.css')) ?>

<?php
/**
 * Liste des 4 concepts du DICT, indexés par leur identifiant (1 à 4).
 * Chaque entrée : [classe CSS, lettre, nom, sous-titre (question à se poser)].
 *
 * @var array<int, array{0:string,1:string,2:string,3:string}> $concepts
 */
$concepts = [
        1 => ['d', 'D', 'Disponibilité',   'Est-ce accessible ?'],
        2 => ['i', 'I', 'Intégrité',       'Est-ce intact ?'],
        3 => ['c', 'C', 'Confidentialité', 'Qui peut voir ?'],
        4 => ['t', 'T', 'Traçabilité',     'Qui a fait quoi ?'],
];
/**
 * Ids cochés par l'utilisateur qui font aussi partie des bonnes réponses.
 * Sert à distinguer une réponse partielle d'une réponse totalement fausse.
 *
 * @var int[] $bonnesCochees
 */
// Cases cochées qui sont aussi correctes
$bonnesCochees = array_intersect($correction['coches'], $correction['bonnes']);

/**
 * Détermine le statut de la réponse et les textes affichés :
 * - 'ok'      : réponse juste (1 point gagné)
 * - 'partiel' : au moins une bonne case cochée mais réponse incomplète/erronée (0 point)
 * - 'ko'      : aucune bonne case cochée (0 point)
 * $statut sert de suffixe à la classe CSS « msg-... ».
 */
// affichage apres avoir repondu varie en fonction des reponse
if ($correction['juste']) {
    $statut = 'ok';
    $texte  = 'Bonne réponse ✅';
    $message = '1 point gagné';
} elseif (count($bonnesCochees) > 0) {
    $statut = 'partiel';
    $texte  = 'Réponse partiellement correcte ⚠️';
    $message = 'Vous ne gagnez pas de point';
} else {
    $statut = 'ko';
    $texte  = 'Mauvaise réponse ❌';
    $message = 'Vous ne gagnez pas de point';
}
?>

<main>
    <div class="presentation">
        <div class="retour-question">
            <!-- bouton retour avec l image -->
            <?php
            /**
             * Image du bouton de retour vers la page d'accueil du quiz.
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
            <h1><?= esc($correction['mot']) ?></h1>
        </div>
        <p class="sous_titre">
        <p><?= esc($correction['question']) ?></p>
        <div class="ligne-message">
            <p class="msg-<?= $statut ?>">
                <?= $texte ?>
            </p>
            <p class="msgCorrection">
                <?= $message ?>
            </p>
        </div>

        <div class="cartes">
            <?php foreach ($concepts as $id => [$cls, $lettre, $nom, $sous]): ?>
                <?php
                /**
                 * Pour chaque carte :
                 * - $coche : l'utilisateur a coché cette case
                 * - $bonne : cette case fait partie des bonnes réponses
                 * - $etat  : classe CSS de la carte (ok, ko, oubli ou vide)
                 */
                $coche   = in_array($id, $correction['coches'], true);
                $bonne   = in_array($id, $correction['bonnes'], true);
                $etat    = '';
                if ($coche && $bonne)  $etat = 'ok';      // cochée et correcte
                elseif ($coche)        $etat = 'ko';      // cochée mais fausse
                elseif ($bonne)        $etat = 'oubli';   // correcte mais oubliée, cote de la carte en tiret
                ?>
                <label class="carte-question carte-correction carte--<?= $cls ?> <?= $etat ?>">
                    <input type="checkbox" disabled <?= $coche ? 'checked' : '' ?>>
                    <span class="lettre"><?= $lettre ?></span>
                    <span><strong><?= $nom ?></strong><br><small><?= $sous ?></small></span>
                </label>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($correction['explication'])): ?>
            <div class="explication">
                <details>
                    <summary>
                        <strong>Explication :</strong>
                    </summary>
                    <p><?= esc($correction['explication']) ?></p>
                </details>
            </div>
        <?php endif; ?>

        <div class="ligne-bouton">
            <a href="<?= base_url('quiz/question') ?>" class="btn-val">
                <?= $fini ? 'Voir les résultats →' : 'Question suivante →' ?>
            </a>
        </div>
    </div>
</main>