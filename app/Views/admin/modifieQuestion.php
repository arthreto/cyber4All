<?php
$message = session()->getFlashdata('message');
$erreur  = session()->getFlashdata('erreur');

/** @var object $theme */
/** @var object $carteEdition */

if (empty($carteEdition)) {
    throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
        'Aucune question à modifier.'
    );
}

$motsExistants = '';
if (! empty($carteEdition->motsCles)) {
    $motsExistants = implode(', ', array_map(
        static fn($mot) => $mot->libelle,
        $carteEdition->motsCles
    ));
}

// La colonne historique de la base semble s'appeler "expication".
$explicationExistante = (string) ($carteEdition->expication ?? '');
?>

<section class="adm adm-ajout">
    <header class="adm-ajout__entete">
        <span class="adm-ajout__icone" aria-hidden="true">❓</span>
        <div class="adm-ajout__intitule">
            <p class="adm-ajout__etiquette">Modification</p>
            <h1 class="adm-ajout__titre">Modifier une question</h1>
        </div>
        <?= anchor(
            base_url('floribondant/flashcard/' . $theme->id),
            '✕',
            [
                'class' => 'adm-ajout__fermer',
                'title' => 'Fermer',
                'aria-label' => 'Fermer'
            ]
        ) ?>
    </header>

    <?php if ($message): ?>
        <p class="adm__flash"><?= esc($message) ?></p>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <p class="adm__flash adm__flash--erreur"><?= esc($erreur) ?></p>
    <?php endif; ?>

    <?= form_open(
        base_url('floribondant/flashcard/carte/enregistrer'),
        ['class' => 'adm-ajout__form']
    ) ?>

    <?= form_hidden('theme_id', $theme->id) ?>
    <?= form_hidden('carte_id', $carteEdition->id) ?>

    <div class="adm-champ">
        <label class="adm-champ__titre" for="question">Question</label>
        <?= form_textarea([
            'name'      => 'question',
            'id'        => 'question',
            'value'     => old('question', $carteEdition->question, false),
            'rows'      => '3',
            'required'  => 'required',
            'maxlength' => '2000',
            'class'     => 'adm-champ__saisie',
        ]) ?>
    </div>

    <div class="adm-champ">
        <label class="adm-champ__titre" for="explication">Explication</label>
        <?= form_textarea([
            'name'        => 'explication',
            'id'          => 'explication',
            'value'       => old('explication', $explicationExistante, false),
            'rows'        => '5',
            'maxlength'   => '5000',
            'placeholder' => 'Texte affiché après la correction...',
            'class'       => 'adm-champ__saisie',
        ]) ?>
    </div>

    <div class="adm-champ">
        <label class="adm-champ__titre" for="nb_mots_mini">Nombre minimum de mots</label>
        <?= form_input([
            'type'  => 'number',
            'name'  => 'nb_mots_mini',
            'id'    => 'nb_mots_mini',
            'value' => old('nb_mots_mini', (string) $carteEdition->nb_mots_mini, false),
            'min'   => '0',
            'class' => 'adm-champ__saisie',
        ]) ?>
    </div>

    <div class="adm-champ">
        <label class="adm-champ__titre" for="ex_temps">Temps (secondes)</label>
        <?= form_input([
            'type'  => 'number',
            'name'  => 'ex_temps',
            'id'    => 'ex_temps',
            'value' => old('ex_temps', (string) $carteEdition->ex_temps, false),
            'min'   => '0',
            'class' => 'adm-champ__saisie',
        ]) ?>
        <small>0 = sans chrono</small>
    </div>

    <div class="adm-champ">
        <label class="adm-champ__titre" for="mots">Bons mots</label>
        <?= form_textarea([
            'name'        => 'mots',
            'id'          => 'mots',
            'value'       => old('mots', $motsExistants, false),
            'rows'        => '4',
            'placeholder' => 'mot1, mot2, mot3',
            'class'       => 'adm-champ__saisie',
        ]) ?>
        <small>Sépare les bons mots par des virgules ou des retours à la ligne.</small>
    </div>

    <footer class="adm-ajout__pied">
        <?= anchor(
            base_url('floribondant/flashcard/' . $theme->id),
            'Annuler',
            ['class' => 'adm-ajout__annuler']
        ) ?>

        <?= form_button(
            ['type' => 'submit', 'class' => 'adm-ajout__valider'],
            'Enregistrer les modifications'
        ) ?>
    </footer>

    <?= form_close() ?>
</section>
