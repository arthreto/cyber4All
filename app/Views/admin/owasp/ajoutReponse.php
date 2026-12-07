<main class="quiz-admin-form mots-table">
    <h1 class="mots-table__header quiz-admin-form__header">Ajouter une réponse</h1>
    <div class="quiz-admin-form__content">
        <?php foreach ($erreurs as $erreur): ?>
            <p class="quiz-admin-form__error"><?= esc($erreur) ?></p>
        <?php endforeach; ?>
        <!-- Enregistre une proposition qui pourra ensuite être associée à une question. -->
        <?= form_open('floribondant/owasp/quiz/ajouter-reponse', ['class' => 'quiz-admin-form__fields']) ?>
        <?= form_label('Réponse', 'libelle-prop', ['class' => 'glossary-form__label']) ?>
        <?= form_input(['name' => 'libelle_prop', 'id' => 'libelle-prop', 'class' => 'glossary-form__input', 'value' => set_value('libelle_prop'), 'maxlength' => 250, 'required' => true]) ?>
        <?= form_submit(['name' => 'ajouter', 'class' => 'glossary-form__submit'], 'Ajouter') ?>
        <?= form_close() ?>
        <?= anchor('floribondant/owasp/quiz', 'Retour aux quiz', ['class' => 'mots-table__link']) ?>
    </div>
</main>