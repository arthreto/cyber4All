<main class="quiz-admin-form mots-table">
    <h1 class="mots-table__header quiz-admin-form__header"><?= isset($question) ? 'Question' : 'Réponse' ?></h1>
    <div class="quiz-admin-form__content">
    <?php if (session()->getFlashdata('erreur')): ?>
        <p class="quiz-admin-form__error"><?= esc(session()->getFlashdata('erreur')) ?></p>
    <?php endif; ?>
    <?php if (session()->getFlashdata('succes')): ?>
        <p class="quiz-admin-form__success"><?= esc(session()->getFlashdata('succes')) ?></p>
    <?php endif; ?>
    <!-- Les détails sont consultables ici ; seule la suppression est actuellement proposée. -->
    <?php if (isset($question)): ?>
        <?= form_open('floribondant/owasp/quiz/question/' . $question['id_ques'] . '/modifier', ['class' => 'quiz-admin-form__fields']) ?>
        <?= form_label('Libellé', 'libelle-ques', ['class' => 'glossary-form__label']) ?>
        <?= form_input(['name' => 'libelle_ques', 'id' => 'libelle-ques', 'class' => 'glossary-form__input', 'value' => old('libelle_ques', $question['libelle_ques']), 'maxlength' => 50, 'required' => true]) ?>
        <?= form_label('Menace', 'menace-id', ['class' => 'glossary-form__label']) ?>
        <?php $optionsMenaces = ['' => 'Choisir une menace']; ?>
        <?php foreach ($menaces as $menace): ?>
            <?php $optionsMenaces[$menace->id_menace] = esc($menace->nom_menace . ' (' . $menace->tops_id . ')'); ?>
        <?php endforeach; ?>
        <?= form_dropdown('menace_id', $optionsMenaces, old('menace_id', $question['menace_id']), ['id' => 'menace-id', 'required' => true]) ?>
        <?= form_submit(['class' => 'glossary-form__submit'], 'Enregistrer') ?>
        <?= form_close() ?>
        <h2>Bonnes réponses</h2>
        <?php if ($reponses === []): ?>
            <p>Aucune bonne réponse associée.</p>
        <?php endif; ?>
        <?php $idsAssocies = array_map('intval', array_column($reponses, 'id_prop')); ?>
        <ul>
            <?php foreach ($reponses as $reponse): ?>
                <li>
                    <?= anchor('floribondant/owasp/quiz/reponse/' . $reponse['id_prop'], esc($reponse['libelle_prop']), ['class' => 'mots-table__link']) ?>
                    <?= form_open('floribondant/owasp/quiz/question/' . $question['id_ques'] . '/reponse/' . $reponse['id_prop'] . '/retirer', ['onsubmit' => "return confirm('Retirer cette bonne réponse de la question ? Sans bonne réponse, la question ne sera plus proposée dans le quiz.')"]) ?>
                    <?= form_submit(['class' => 'glossary-form__submit'], 'Retirer') ?>
                    <?= form_close() ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php $optionsPropositions = ['' => 'Choisir une réponse']; ?>
        <?php foreach ($propositions as $proposition): ?>
            <?php if (! in_array((int) $proposition['id_prop'], $idsAssocies, true)): ?>
                <?php $optionsPropositions[$proposition['id_prop']] = esc($proposition['libelle_prop']); ?>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if (count($optionsPropositions) > 1): ?>
            <?= form_open('floribondant/owasp/quiz/question/' . $question['id_ques'] . '/associer', ['class' => 'quiz-admin-form__fields']) ?>
            <?= form_label('Associer une bonne réponse', 'proposition-id', ['class' => 'glossary-form__label']) ?>
            <?= form_dropdown('proposition_id', $optionsPropositions, old('proposition_id'), ['id' => 'proposition-id', 'required' => true]) ?>
            <?= form_submit(['class' => 'glossary-form__submit'], 'Associer') ?>
            <?= form_close() ?>
        <?php endif; ?>
    <?php else: ?>
        <?= form_open('floribondant/owasp/quiz/reponse/' . $proposition['id_prop'] . '/modifier', ['class' => 'quiz-admin-form__fields']) ?>
        <?= form_label('Libellé', 'libelle-prop', ['class' => 'glossary-form__label']) ?>
        <?= form_input(['name' => 'libelle_prop', 'id' => 'libelle-prop', 'class' => 'glossary-form__input', 'value' => old('libelle_prop', $proposition['libelle_prop']), 'maxlength' => 250, 'required' => true]) ?>
        <p>La modification s’appliquera à toutes les questions utilisant cette réponse.</p>
        <?= form_submit(['class' => 'glossary-form__submit'], 'Enregistrer') ?>
        <?= form_close() ?>
        <h2>Questions affectées par la suppression</h2>
        <?php if ($questionsAffectees === []): ?>
            <p>Aucune question affectée.</p>
        <?php else: ?>
            <?php if ($questionsDerniereBonneReponse !== []): ?>
                <p class="quiz-admin-form__warning">La suppression retirera leur dernière bonne réponse aux questions suivantes ; elles ne seront plus proposées dans le quiz.</p>
            <?php endif; ?>
            <ul>
                <?php foreach ($questionsAffectees as $questionAffectee): ?>
                    <li>
                        <?= anchor('floribondant/owasp/quiz/question/' . $questionAffectee['id_ques'], esc($questionAffectee['libelle_ques']), ['class' => 'mots-table__link']) ?>
                        <?php if (in_array((int) $questionAffectee['id_ques'], array_map('intval', array_column($questionsDerniereBonneReponse, 'id_ques')), true)): ?>
                            — dernière bonne réponse
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php endif; ?>
    <?php $suppression = isset($question) ? 'question/' . $question['id_ques'] : 'reponse/' . $proposition['id_prop']; ?>
    <?= form_open('floribondant/owasp/quiz/' . $suppression . '/supprimer', ['class' => 'quiz-admin-form__fields', 'onsubmit' => "return confirm('Confirmer la suppression et celle des associations ?')"]) ?>
    <?= form_submit(['class' => 'glossary-form__submit'], 'Supprimer') ?>
    <?= form_close() ?>
    <?= anchor('floribondant/owasp/quiz', 'Retour aux quiz', ['class' => 'mots-table__link']) ?>
    </div>
</main>
