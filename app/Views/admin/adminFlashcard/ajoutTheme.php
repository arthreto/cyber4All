<?php
/**
 * PAGE : création d'un thème.
 *
 * Aucune variable obligatoire.
 * Helpers : form, url
 *
 * Envoie en POST vers  floribondant/flashcard/creer :
 *   titre (obligatoire), libelle (description)
 */

$message = session()->getFlashdata('message');
$erreur  = session()->getFlashdata('erreur');
?>

<section class="adm adm-ajout">

    <!-- ===================== EN-TÊTE ===================== -->
    <header class="adm-ajout__entete">

        <span class="adm-ajout__icone" aria-hidden="true">📖</span>

        <div class="adm-ajout__intitule">
            <p class="adm-ajout__etiquette">Nouvel élément</p>
            <h1 class="adm-ajout__titre">Créer un thème</h1>
        </div>

        <?= anchor(base_url('floribondant/flashcard'), '✕', ['class' => 'adm-ajout__fermer', 'title' => 'Fermer', 'aria-label' => 'Fermer et revenir aux thèmes']) ?>

    </header>

    <?php if ($message): ?><p class="adm__flash"><?= esc($message) ?></p><?php endif; ?>
    <?php if ($erreur): ?><p class="adm__flash adm__flash--erreur"><?= esc($erreur) ?></p><?php endif; ?>

    <!-- ===================== FORMULAIRE ===================== -->
    <?= form_open(base_url('floribondant/flashcard/creer'), ['class' => 'adm-ajout__form']) ?>

    <div class="adm-champ">
        <label class="adm-champ__titre" for="theme-titre">Nom du thème</label>
        <?= form_input([
            'name'         => 'titre',
            'id'           => 'theme-titre',
            'value'        => old('titre', '', false),
            'placeholder'  => 'Ex. Gestionnaires de mots de passe',
            'maxlength'    => '100',
            'required'     => 'required',
            'autofocus'    => 'autofocus',
            'autocomplete' => 'off',
            'class'        => 'adm-champ__saisie',
        ]) ?>
    </div>

    <div class="adm-champ">
        <label class="adm-champ__titre" for="theme-libelle">Description</label>
        <?= form_textarea([
            'name'        => 'libelle',
            'id'          => 'theme-libelle',
            'value'       => old('libelle', '', false),
            'placeholder' => 'Décrivez brièvement le sujet…',
            'rows'        => '4',
            'maxlength'   => '255',
            'class'       => 'adm-champ__saisie',
        ]) ?>
    </div>

    <footer class="adm-ajout__pied">
        <?= anchor(base_url('floribondant/flashcard'), 'Annuler', ['class' => 'adm-ajout__annuler']) ?>
        <?= form_button(['type' => 'submit', 'class' => 'adm-ajout__valider'], 'Créer le thème') ?>
    </footer>

    <?= form_close() ?>

</section>