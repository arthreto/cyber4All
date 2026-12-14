
<?php

/**
 * RÔLE DE CETTE VUE
 * -----------------
 * Elle ne fait QU'AFFICHER. Elle ne lit pas la base et ne traite aucun formulaire :
 *   - le contrôleur Dict_Concept_Admin_controller::GroupeC_Admin() lui envoie les données ;
 *   - les formulaires envoient leurs données vers les routes correspondantes ;
 *   - le style vient de public/css/groupe_c_css/groupe_c_css.css.
 *
 * LAYOUT
 * ------
 * La vue étend groupe_c/admin/layoutAdmin.
 *
 * LES 3 AFFICHAGES POSSIBLES
 * --------------------------
 *   1. ?modifier=ID  -> $edition rempli
 *   2. ?creer=1      -> $creation = true
 *   3. sinon         -> écran vide
 */

helper('form');

$this->extend('groupe_c/admin/layoutAdmin');
$this->section('contenu');

$optionsFiltre = ['' => 'Toutes les catégories'] + array_map('esc', $categories);
?>

<div class="quiz-concept">

    <!-- EN-TÊTE -->
    <div class="entete">
        <div>
            <p class="petit-titre">Administration · Quiz Concept</p>
            <h1 class="titre">Gestion des termes</h1>
            <p class="sous-titre">Ajoute, modifie et classe les termes utilisés dans le quiz DICT.</p>
        </div>
    </div>

    <div class="colonnes">

        <!-- COLONNE GAUCHE : liste des termes -->
        <div class="carte">

            <?= form_open('', ['method' => 'get', 'class' => 'barre-outils']) ?>

            <?= form_input([
                    'type'        => 'search',
                    'name'        => 'recherche',
                    'value'       => $recherche,
                    'class'       => 'saisie recherche',
                    'placeholder' => 'Rechercher un terme…',
            ]) ?>

            <?= form_dropdown('concept', $optionsFiltre, (string) $conceptFiltre, [
                    'class'    => 'filtre',
                    'onchange' => 'this.form.submit()',
            ]) ?>

            <?= form_close() ?>

            <!-- Tableau des termes -->
            <div class="tableau-defilant">
                <table class="tableau">
                    <thead>
                    <tr>
                        <th>Terme et définition</th>
                        <th>Catégories</th>
                        <th>Actions</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($mots as $motCle): ?>
                        <tr>

                            <!-- Terme et définition -->
                            <td>
                                <p class="nom-terme"><?= esc($motCle['mot']) ?></p>
                                <p class="definition-terme"><?= esc($motCle['definition']) ?></p>
                            </td>

                            <!-- Catégories -->
                            <td>
                                <div class="puces">
                                    <?php foreach (array_keys($categories) as $cle): ?>
                                        <?php if ((int) $concept[$motCle['id']][$cle] === 1): ?>
                                            <?php $lettre = strtoupper($cle[0]); ?>

                                            <span class="puce puce-<?= strtolower($lettre) ?>">
                                                <?= $lettre ?>
                                            </span>

                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td>
                                <div class="actions" style="flex-direction: column;">

                                    <?= anchor(
                                            current_url() . '?modifier=' . (int) $motCle['id'],
                                            'Modifier',
                                            ['class' => 'bouton bouton-modifier']
                                    ) ?>

                                    <?= form_open(
                                            'floribondant/groupe_c/admin/supprimer',
                                            [],
                                            ['id_mot_cle' => $motCle['id']]
                                    ) ?>

                                    <?= csrf_field() ?>

                                    <?= form_button([
                                            'type'    => 'submit',
                                            'class'   => 'bouton bouton-supprimer',
                                            'onclick' => "return confirm('Supprimer le terme : " . esc($motCle['mot'], 'js') . " ?')",
                                            'content' => 'Supprimer',
                                    ]) ?>

                                    <?= form_close() ?>

                                </div>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>


        <!-- COLONNE DROITE : carte + message de succès -->
        <div class="colonne-droite">

            <?php if (! empty($edition)): ?>

                <!-- MODE 1 : MODIFICATION -->
                <div class="carte" id="formulaire">

                    <div class="carte-titre">
                        <h2>Modifier les concepts cyber</h2>
                        <p><?= esc($edition['mot']) ?></p>
                    </div>

                    <?= form_open(
                            'floribondant/groupe_c/admin/modifier',
                            ['class' => 'formulaire', 'id' => 'form-concepts'],
                            ['id_mot_cle' => $edition['id']]
                    ) ?>

                    <?= csrf_field() ?>

                    <div class="champ">
                        <div class="choix">

                            <?php foreach ($categories as $cle => $libelle): ?>
                                <?php $lettre = strtoupper($cle[0]); ?>

                                <label class="choix-case choix-<?= strtolower($lettre) ?>">

                                    <?= form_checkbox([
                                            'name'    => $cle,
                                            'value'   => '1',
                                            'checked' => (int) ($conceptEdition[$cle] ?? 0) === 1,
                                    ]) ?>

                                    <span class="choix-contenu">
                                        <span class="lettre"><?= $lettre ?></span>
                                        <?= esc($libelle) ?>
                                    </span>

                                </label>

                            <?php endforeach; ?>

                        </div>

                        <p class="aide">Coche au moins un concept.</p>
                    </div>

                    <?php if (session()->has('erreur')): ?>
                        <div class="popup-erreur">
                            ✖ <?= esc(session('erreur')) ?>
                        </div>
                    <?php endif; ?>

                    <div class="boutons-formulaire">

                        <?= anchor(
                                current_url(),
                                'Annuler',
                                ['class' => 'bouton bouton-annuler']
                        ) ?>

                        <?= form_button([
                                'type'    => 'submit',
                                'class'   => 'bouton bouton-principal',
                                'content' => 'Enregistrer',
                                'id'      => 'btn-concepts',
                        ]) ?>

                    </div>

                    <?= form_close() ?>

                </div>


            <?php elseif (! empty($creation)): ?>

                <!-- MODE 2 : AJOUT D'UN TERME -->
                <div class="carte" id="formulaire">

                    <div class="carte-titre">
                        <h2>Ajouter un terme</h2>
                        <p>Termes pas encore classés</p>
                    </div>

                    <?php if (empty($motsDisponibles)): ?>

                        <div class="formulaire">
                            <p class="aide">Tous les termes sont déjà ajoutés.</p>

                            <div class="boutons-formulaire">
                                <?= anchor(
                                        current_url(),
                                        'Retour',
                                        ['class' => 'bouton bouton-annuler']
                                ) ?>
                            </div>
                        </div>

                    <?php else: ?>

                        <?php
                        $optionsMots = ['' => 'Choisir un terme…']
                                + array_map('esc', array_column($motsDisponibles, 'mot', 'id'));
                        ?>

                        <?= form_open(
                                'floribondant/groupe_c/admin/ajouter',
                                ['class' => 'formulaire', 'id' => 'form-concepts']
                        ) ?>

                        <?= csrf_field() ?>

                        <div class="champ">

                            <?= form_label(
                                    'Terme à ajouter',
                                    'id_mot_cle',
                                    ['class' => 'etiquette']
                            ) ?>

                            <?= form_dropdown('id_mot_cle', $optionsMots, '', [
                                    'id'       => 'id_mot_cle',
                                    'class'    => 'filtre',
                                    'required' => 'required',
                            ]) ?>

                        </div>

                        <!-- Concepts cyber du terme : au moins une case obligatoire -->
                        <div class="champ">
                            <p class="etiquette">Concepts cyber</p>

                            <div class="choix">

                                <?php foreach ($categories as $cle => $libelle): ?>
                                    <?php $lettre = strtoupper($cle[0]); ?>

                                    <label class="choix-case choix-<?= strtolower($lettre) ?>">

                                        <?= form_checkbox(['name' => $cle, 'value' => '1']) ?>

                                        <span class="choix-contenu">
                                            <span class="lettre"><?= $lettre ?></span>
                                            <?= esc($libelle) ?>
                                        </span>

                                    </label>

                                <?php endforeach; ?>

                            </div>

                            <p class="aide">Coche au moins un concept.</p>
                        </div>

                        <?php if (session()->has('erreur')): ?>
                            <div class="popup-erreur">
                                ✖ <?= esc(session('erreur')) ?>
                            </div>
                        <?php endif; ?>

                        <div class="boutons-formulaire">

                            <?= anchor(
                                    current_url(),
                                    'Annuler',
                                    ['class' => 'bouton bouton-annuler']
                            ) ?>

                            <?= form_button([
                                    'type'    => 'submit',
                                    'class'   => 'bouton bouton-principal',
                                    'content' => 'Ajouter',
                                    'id'      => 'btn-concepts',
                            ]) ?>

                        </div>

                        <?= form_close() ?>

                    <?php endif; ?>

                </div>


            <?php else: ?>

                <!-- MODE 3 : ÉCRAN VIDE -->
                <div class="carte" id="formulaire">

                    <div class="vide">

                        <div class="vide-icone">+</div>

                        <h2>Sélectionne un terme</h2>

                        <p>
                            Choisis une ligne à modifier ou ajoute un terme
                            existant au classement.
                        </p>

                        <?= anchor(
                                current_url() . '?creer=1',
                                'Ajouter un terme',
                                ['class' => 'bouton bouton-principal']
                        ) ?>

                    </div>

                </div>

            <?php endif; ?>


            <!-- MESSAGE DE SUCCÈS : SOUS LA CARTE DE DROITE -->
            <?php if (session()->has('succes')): ?>

                <div class="popup-succes">
                    ✔ <?= esc(session('succes')) ?>
                </div>

            <?php endif; ?>

        </div>
        <!-- FIN COLONNE DROITE -->

    </div>

</div>

<!-- Formulaire d'ajout ou de modification (un seul des deux est affiché à la fois) :
     le bouton reste grisé tant qu'aucune case D/I/C/T n'est cochée.
     Ce n'est qu'un confort : le contrôleur refait la vérification côté serveur. -->
<script>
    const formConcepts = document.getElementById('form-concepts');
    const btnConcepts  = document.getElementById('btn-concepts');

    // Le script ne fait rien si aucun des deux formulaires n'est affiché (écran vide)
    if (formConcepts && btnConcepts) {

        // Les 4 cases à cocher D, I, C, T du formulaire
        const casesConcepts = formConcepts.querySelectorAll('input[type="checkbox"]');

        /**
         * Active le bouton si au moins une case est cochée, le grise sinon.
         */
        function majBoutonConcepts() {
            let auMoinsUne = false;

            for (let i = 0; i < casesConcepts.length; i++) {
                if (casesConcepts[i].checked) {
                    auMoinsUne = true;
                }
            }

            btnConcepts.disabled = !auMoinsUne;
        }

        // À chaque clic sur une case, on remet le bouton à jour
        for (let i = 0; i < casesConcepts.length; i++) {
            casesConcepts[i].addEventListener('change', majBoutonConcepts);
        }

        // Et une première fois au chargement de la page
        majBoutonConcepts();
    }
</script>

<?php $this->endSection() ?>