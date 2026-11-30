<main class="quiz-admin-form mots-table">
    <h1 class="mots-table__header quiz-admin-form__header"><?= isset($question) ? 'Question' : 'Réponse' ?></h1>
    <div class="quiz-admin-form__content">
    <?php if (session()->getFlashdata('erreur')): ?>
        <p class="quiz-admin-form__error"><?= esc(session()->getFlashdata('erreur')) ?></p>
    <?php endif; ?>
    <?php if (isset($question)): ?>
        <?= form_label('Libellé', 'libelle-ques', ['class' => 'glossary-form__label']) ?>
        <?= form_input(['id' => 'libelle-ques', 'class' => 'glossary-form__input', 'value' => $question['libelle_ques'], 'readonly' => true]) ?>
        <h2>Bonnes réponses</h2>
        <?php if ($reponses === []): ?>
            <p>Aucune bonne réponse associée.</p>
        <?php endif; ?>
        <ul>
            <?php foreach ($reponses as $reponse): ?>
                <li><?= anchor('floribondant/owasp/quiz/reponse/' . $reponse['id_prop'], esc($reponse['libelle_prop']), ['class' => 'mots-table__link']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <?= form_label('Libellé', 'libelle-prop', ['class' => 'glossary-form__label']) ?>
        <?= form_input(['id' => 'libelle-prop', 'class' => 'glossary-form__input', 'value' => $proposition['libelle_prop'], 'readonly' => true]) ?>
    <?php endif; ?>
    <p>L’enregistrement des modifications n’est pas encore disponible.</p>
    <?php $suppression = isset($question) ? 'question/' . $question['id_ques'] : 'reponse/' . $proposition['id_prop']; ?>
    <?= form_open('floribondant/owasp/quiz/' . $suppression . '/supprimer', ['class' => 'quiz-admin-form__fields', 'onsubmit' => "return confirm('Confirmer la suppression et celle des associations ?')"]) ?>
    <?= form_submit(['class' => 'glossary-form__submit'], 'Supprimer') ?>
    <?= form_close() ?>
    <?= anchor('floribondant/owasp/quiz', 'Retour aux quiz', ['class' => 'mots-table__link']) ?>
    </div>
</main>
