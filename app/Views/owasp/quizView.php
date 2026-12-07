<main class="detail-preview">
    <article class="detail-page">

        <header class="detail-header">
                    <h1>Quiz <?= esc(strtoupper($nom_top)) ?></h1>
                    <p class="detail-intro">
                        <?= count($questions) ?> questions. Sélectionnez toutes les réponses correctes pour chaque question.
                    </p>

            <!-- Le résultat n'est affiché qu'après la correction côté serveur. -->
            <?php if (!empty($resultat)): ?>
                <div class="quiz-score" role="status">
                    <?= esc($resultat['score']) ?> / <?= esc($resultat['total']) ?>
                    <span>bonnes réponses</span>
                </div>
            <?php endif; ?>
        </header>

        <?php if (! empty($erreur)): ?>
            <p class="quiz-empty" role="alert"><?= esc($erreur) ?></p>
        <?php endif; ?>

        <?php if (empty($questions)): ?>
            <p class="quiz-empty">Aucune question n’est disponible pour ce quiz pour le moment.</p>
        <?php else: ?>

            <!-- Chaque question regroupe ses choix ; après validation, les choix et leur correction sont affichés. -->
            <?= form_open('top10/quiz/' . $nom_top, ['class' => 'quiz-form']) ?>
            <?php if (empty($resultat)): ?>
                <?= form_hidden('attempt_token', $attemptToken) ?>
            <?php endif; ?>

            <?php foreach ($questions as $i => $q):
                $detail = $resultat['details'][$q['id_question']] ?? null; ?>

                <?= form_fieldset(
                    '<span class="quiz-num">' . ($i + 1) . '</span> ' . esc($q['texte_question']),
                    ['class' => 'quiz-question']
            ) ?>

                <?php if (!empty($q['code_question'])): ?>
                <pre class="quiz-code"><code><?= esc(trim($q['code_question'])) ?></code></pre>
            <?php endif; ?>

                <?php foreach ($q['reponses'] as $j => $r):
                $estChoisie = $detail && in_array((int) $r['id_reponse'], $detail['choisies'], true);
                $classe = '';
                if ($detail) {
                    if (in_array((int) $r['id_reponse'], $detail['bonnes'], true)) {
                        $classe = ' is-correct';
                    } elseif ($estChoisie) {
                        $classe = ' is-wrong';
                    }
                } ?>
                <label class="quiz-option<?= $classe ?>">
                    <?= form_checkbox(
                            'reponse[' . $q['id_question'] . '][]',
                            $r['id_reponse'],
                            $estChoisie,
                            $detail ? 'disabled' : ''
                    ) ?>
                    <span class="quiz-letter"><?= chr(65 + $j) ?></span>
                    <span><?= esc($r['libelle_reponse']) ?></span>
                </label>
            <?php endforeach; ?>

                <?php if ($detail && !empty($q['explication_question'])): ?>
                <p class="quiz-explication"><?= esc($q['explication_question']) ?></p>
            <?php endif; ?>

                <?= form_fieldset_close() ?>
            <?php endforeach; ?>

            <!-- Le formulaire n'est plus soumis une fois les réponses corrigées. -->
            <?php if (empty($resultat)): ?>
                <?= form_submit('valider', 'Valider mes réponses', ['class' => 'back-button quiz-submit']) ?>
            <?php endif; ?>

            <?= form_close() ?>

        <?php endif; ?>

        <div class="detail-footer-actions">
            <?php if (!empty($resultat)): ?>
                <?= anchor('top10/quiz/' . $nom_top, 'Recommencer', ['class' => 'back-button quiz-button']) ?>
            <?php endif; ?>
            <?php $autreQuiz = ['api' => 'web', 'web' => 'api'][strtolower($nom_top)] ?? null; ?>
            <?php if ($autreQuiz !== null): ?>
                <?= anchor('top10/quiz/' . $autreQuiz, 'Changer de quiz', ['class' => 'text-button']) ?>
            <?php endif; ?>
        </div>

    </article>
</main>