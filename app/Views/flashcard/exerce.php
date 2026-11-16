<?php
/*
 * Variables attendues (envoyées par le contrôleur) :
 *   $theme      objet  : ->titre                       (getThemes($idTheme))
 *   $carte      objet  : ->question                    (getQuestionParId($idCarte))
 *   $motsCles   array  : objets avec ->id, ->libelle, ->correct (1 ou 0)
 *   $idTheme    int    : id du thème (pour les formulaires)
 *   $numero     int    : position de la question (1, 2, 3…)
 *   $selection  array  : ids cochés par l'utilisateur (vide avant validation)
 *   $resultat   bool|null : null = pas encore validé, true = réussi, false = raté
 */
$valide = ($resultat !== null);
?>
<section class="exo-page">

    <?= anchor(
        base_url('selectionTheme'),
        '<span>←</span> Retour aux thèmes',
        [
            'title' => "",
            'class' => "exo-page__retour"
        ]
    ) ?>

    <div class="exo-page__entete">
        <p class="exo-page__surtitre">Exercice · <?= str_pad($numero, 2, '0', STR_PAD_LEFT) ?></p>

        <?php if ($theme): ?>
            <h1 class="exo-page__titre"><?= esc($theme->titre) ?></h1>
        <?php endif; ?>

        <p class="exo-page__consigne">
            Sélectionnez uniquement les bons mots-clés. Attention, de faux mots se sont glissés dans la liste.
        </p>
    </div>

    <?php if ($carte): ?>

        <?= form_open(base_url('exerce/' . $idTheme), ['class' => 'exo']) ?>


        <p class="exo__etiquette">Question</p>
        <h2 class="exo__question"><?= esc($carte->question) ?></h2>

        <div class="exo__separateur"></div>

        <p class="exo__etiquette">Mots-clés</p>

        <div class="exo__mots">
            <?php foreach ($motsCles as $mot): ?>

                <?php
                $coche = in_array($mot->id, $selection)
                        || in_array((string)$mot->id, $selection);

                $classe = 'exo__mot';

                if ($resultat !== null) {

                    if ($coche && $mot->correct == 1) {

                        $classe .= ' exo__mot--juste';

                    } elseif ($coche && $mot->correct == 0) {

                        $classe .= ' exo__mot--faux';

                    } elseif (!$coche && $mot->correct == 1) {

                        $classe .= ' exo__mot--manque';
                    }
                }
                ?>
                <label class="<?= $classe ?>">
                    <input type="checkbox"
                           class="exo__input"
                           name="mots[]"
                           value="<?= esc($mot->id) ?>"
                        <?= $coche ? 'checked' : '' ?>
                        <?= $valide ? 'disabled' : '' ?>>
                    <span><?= esc($mot->libelle) ?></span>
                </label>
            <?php endforeach; ?>
        </div>

        <?php if (! $valide): ?>

            <button type="submit" name="action" value="valider" class="exo__valider">
                Valider ma réponse <span>→</span>
            </button>

        <?php else: ?>

            <p class="exo__message <?= $resultat ? 'exo__message--juste' : 'exo__message--faux' ?>">

                <?php if ($resultat): ?>

                    ✅ Tu as trouvé tous les bons mots.

                <?php else: ?>

                    ❌ Tu as au moins une erreur.

                <?php endif; ?>

            </p>

            <button type="submit" name="action" value="suivante" class="exo__valider exo__valider--actif">
                Question suivante <span>→</span>
            </button>

        <?php endif; ?>

        <?= form_close() ?>

    <?php else: ?>

        <p class="exo-page__consigne">Aucun exercice pour ce thème.</p>

    <?php endif; ?>

</section>