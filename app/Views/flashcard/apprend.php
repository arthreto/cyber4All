
<section class="memo-page">

    <!-- 1) En-tête -->
    <div class="memo-page__entete">

        <div>
            <p class="intro__surtitre">Carte mémo</p>

            <?php if ($theme): ?>
                <h1 class="memo-page__titre">
                    <?= esc($theme->titre) ?>
                </h1>
            <?php endif; ?>

            <?= anchor(
                    base_url('selectionTheme'),
                    '<span>←</span> Retour aux thèmes',
                    [
                            'title' => 'Retour aux thèmes',
                            'class' => 'memo-page__retour'
                    ]
            ) ?>

        </div>

        <p class="memo-page__aide">
            Cliquez sur la carte pour découvrir la réponse.
        </p>

    </div>


    <?php if ($carte): ?>

        <!-- 2) Carte mémo avec le helper form_button() -->

        <?= form_button([
                'type' => 'button',
                'name' => 'memo',
                'id' => 'memo',
                'class' => 'memo',
                'aria-live' => 'polite',
                'content' => '
                <span class="memo__haut">
                    <span class="memo__num">
                        ' . str_pad($numero, 2, '0', STR_PAD_LEFT) . ' / ' . str_pad($total, 2, '0', STR_PAD_LEFT) . '
                    </span>
                    <span class="memo__face" id="memo-face">Question</span>
                </span>

                <span class="memo__corps">
                    <span class="memo__texte" id="memo-texte">' . esc($carte->question) . '</span>
                </span>

                <span class="memo__bas">
                    <span id="memo-action">Voir la réponse</span>
                    <span>→</span>
                </span>
            '
        ]) ?>


        <div class="memo-page__actions">

            <?php if (! empty($derniere)): ?>

                <?= form_open(base_url('apprend/' . $idTheme)) ?>

                <?= form_button([
                        'type'    => 'submit',
                        'name'    => 'action',
                        'value'   => 'recommencer',
                        'class'   => 'memo-page__suivant',
                        'content' => 'Recommencer <span>↻</span>'
                ]) ?>

                <?= form_close() ?>

                <?= anchor(
                        base_url('selectionTheme'),
                        '<span>←</span> Retour aux thèmes',
                        ['class' => 'memo-page__suivant']
                ) ?>

            <?php else: ?>

                <?= form_open(base_url('apprend/' . $idTheme)) ?>

                <?= form_button([
                        'type'    => 'submit',
                        'name'    => 'suivant',
                        'class'   => 'memo-page__suivant',
                        'content' => 'Question suivante <span>→</span>'
                ]) ?>

                <?= form_close() ?>

            <?php endif; ?>

        </div>

    <?php else: ?>

        <p class="memo-page__aide">
            Aucune flashcard pour ce thème.
        </p>

    <?php endif; ?>

</section>


<?php if ($carte): ?>

    <script>
        const question = <?= json_encode(
                $carte->question,
                JSON_UNESCAPED_UNICODE |
                JSON_HEX_TAG |
                JSON_HEX_AMP |
                JSON_HEX_APOS |
                JSON_HEX_QUOT
        ) ?>;

        const reponse = <?= json_encode(
                $carte->expication,
                JSON_UNESCAPED_UNICODE |
                JSON_HEX_TAG |
                JSON_HEX_AMP |
                JSON_HEX_APOS |
                JSON_HEX_QUOT
        ) ?>;

        const carte = document.getElementById('memo');
        const texte = document.getElementById('memo-texte');
        const face = document.getElementById('memo-face');
        const action = document.getElementById('memo-action');

        let visible = false;

        carte.addEventListener('click', function () {

            visible = !visible;

            texte.textContent = visible ? reponse : question;
            face.textContent = visible ? 'Réponse' : 'Question';
            action.textContent = visible ? 'Voir la question' : 'Voir la réponse';

            carte.classList.toggle('memo--reponse', visible);

        });
    </script>

<?php endif; ?>
