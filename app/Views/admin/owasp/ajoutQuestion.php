<main class="quiz-admin-form mots-table">
    <h1 class="mots-table__header quiz-admin-form__header">Ajouter une question</h1>
    <div class="quiz-admin-form__content">
    <?php foreach ($erreurs as $erreur): ?>
        <p class="quiz-admin-form__error"><?= esc($erreur) ?></p>
    <?php endforeach; ?>
    <!-- Une question doit être rattachée à une menace ; une bonne réponse peut être associée ici. -->
    <?php if ($menaces === []): ?>
        <p>Aucune menace disponible pour associer une question.</p>
    <?php else: ?>
        <?= form_open('floribondant/owasp/quiz/ajouter', ['class' => 'quiz-admin-form__fields']) ?>
        <?= form_label('Question', 'libelle-ques', ['class' => 'glossary-form__label']) ?>
        <?= form_input(['name' => 'libelle_ques', 'id' => 'libelle-ques', 'class' => 'glossary-form__input', 'value' => set_value('libelle_ques'), 'maxlength' => 50, 'required' => true]) ?>
        <?= form_label('Menace', 'menace-id', ['class' => 'glossary-form__label']) ?>
        <?php $options = ['' => 'Choisir une menace']; ?>
        <?php foreach ($menaces as $menace): ?>
            <?php $options[$menace->id_menace] = esc($menace->nom_menace . ' (' . $menace->tops_id . ')'); ?>
        <?php endforeach; ?>
        <?= form_dropdown('menace_id', $options, set_value('menace_id'), ['id' => 'menace-id', 'class' => 'glossary-form__input', 'required' => true]) ?>
        <?= form_label('Bonne réponse (facultatif)', 'proposition-id', ['class' => 'glossary-form__label']) ?>
        <?php $optionsReponses = ['' => 'Aucune réponse']; ?>
        <?php foreach ($propositions as $proposition): ?>
            <?php $optionsReponses[$proposition['id_prop']] = esc($proposition['libelle_prop']); ?>
        <?php endforeach; ?>
        <?= form_dropdown('proposition_id', $optionsReponses, set_value('proposition_id'), ['id' => 'proposition-id', 'class' => 'glossary-form__input']) ?>
        <?= form_submit(['name' => 'ajouter', 'class' => 'glossary-form__submit'], 'Ajouter') ?>
        <?= form_close() ?>
    <?php endif; ?>
    <?= anchor('floribondant/owasp/quiz', 'Retour aux quiz', ['class' => 'mots-table__link']) ?>
    </div>
</main>