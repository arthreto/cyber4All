<?php

$valide = ($resultat !== null);

?>

<section class="exo-page">

    <div class="exo-page__entete">

        <p class="exo-page__surtitre">
            Exercice · <?= str_pad($numero, 2, '0', STR_PAD_LEFT) ?>
        </p>

        <?php if ($theme): ?>
            <h1 class="exo-page__titre"><?= esc($theme->titre) ?></h1>
        <?php endif; ?>

        <?= anchor(
                base_url('selectionTheme'),
                '<span>←</span> Retour aux thèmes',
                [
                        'title' => '',
                        'class' => 'exo-page__retour'
                ]
        ) ?>

        <p class="exo-page__consigne">
            Sélectionnez uniquement les bons mots-clés.<br> Attention, de faux mots se sont glissés dans la liste.
        </p>

    </div>

    <?php if ($carte): ?>

        <?= form_open(base_url('exerce/' . $idTheme), ['class' => 'exo']) ?>

        <p class="exo__etiquette">Question</p>

        <h2 class="exo__question"><?= esc($carte->question) ?></h2>



        <?php if (! $valide && ! empty($aChrono)): ?>
            <p class="exo__chrono">⏱Temps restant : <?= (int) $restant ?> s</p>
            <div class="exo__barre">
                <div class="exo__barre-fill" style="animation-duration: <?= (int) $restant ?>s"></div>
            </div>
        <?php endif; ?>



        <div class="exo__separateur"></div>

        <p class="exo__etiquette">Mots-clés</p>

        <div class="exo__mots">

            <?php foreach ($motsCles as $mot): ?>

                <?php
                $coche = in_array($mot->id, $selection)
                        || in_array((string) $mot->id, $selection);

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
                    <?= form_checkbox([
                                    'name'    => 'mots[]',
                                    'value'   => $mot->id,
                                    'class'   => 'exo__input',
                                    'checked' => $coche,
                            ] + ($valide ? ['disabled' => 'disabled'] : [])
                    ) ?>
                    <span><?= esc($mot->libelle) ?></span>
                </label>
            <?php endforeach; ?>

        </div>

        <?php if (!$valide): ?>

            <?= form_button(
                    [
                            'type'  => 'submit',
                            'name'  => 'action',
                            'value' => 'valider',
                            'class' => 'exo__valider'
                    ],
                    'Valider ma réponse <span>→</span>'
            ) ?>

        <?php else: ?>

            <p class="exo__message <?= $resultat ? 'exo__message--juste' : 'exo__message--faux' ?>">

                <?php if ($resultat): ?>
                    ✅ Tu as trouvé tous les bons mots.
                <?php else: ?>
                    ❌ Tu as au moins une erreur.
                <?php endif; ?>

            </p>

            <?php if (! empty($derniere)): ?>

                <div class="exo__fin-boutons">

                    <?= form_button(
                            [
                                    'type'  => 'submit',
                                    'name'  => 'action',
                                    'value' => 'recommencer',
                                    'class' => 'exo__valider exo__valider--actif'
                            ],
                            'Recommencer <span>↻</span>'
                    ) ?>

                    <?= anchor(
                            base_url('selectionTheme'),
                            '<span>←</span> Retour aux thèmes',
                            ['class' => 'exo__valider exo__valider--lien']
                    ) ?>

                </div>

            <?php else: ?>

                <?= form_button(
                        [
                                'type'  => 'submit',
                                'name'  => 'action',
                                'value' => 'suivante',
                                'class' => 'exo__valider exo__valider--actif'
                        ],
                        'Question suivante <span>→</span>'
                ) ?>

            <?php endif; ?>

        <?php endif; ?>

        <?= form_close() ?>

    <?php else: ?>

        <p class="exo-page__consigne">Aucun exercice pour ce thème.</p>

    <?php endif; ?>

</section>