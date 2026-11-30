<?php
/**
 * VUE ADMIN (sans JavaScript) : thèmes, cartes (questions) et mots-clés attendus.
 *
 * Variables fournies par le contrôleur Admin\Themes :
 *   $themes       : tous les thèmes : objets (id, titre, libelle, nb_cartes)
 *   $themesListe  : thèmes proposés dans la liste déroulante (filtrés par la recherche de thème)
 *   $rechercheTheme : texte saisi dans la recherche de thème
 *   $theme        : thème sélectionné (objet) ou null
 *   $cartes       : cartes du thème : ->id, ->question, ->expication, ->nb_mots_mini, ->ex_temps,
 *                   ->motsCles (objets : id, libelle)  = les bons mots de la carte
 *   $carteEdition : la carte à modifier (?carte=ID) ou null
 *   $recherche    : texte recherché
 *
 * Helpers à charger : form, url
 */
$message = session()->getFlashdata('message');
$erreur  = session()->getFlashdata('erreur');

// Pas de colonne icône/couleur en base : on les déduit de l'id du thème.
$couleurs = ['violet', 'coral', 'green', 'blue'];
$icones   = ['🔑', '✉️', '📱', '🛡️'];
$couleurDe = static fn($t) => $couleurs[(int) $t->id % count($couleurs)];
$iconeDe   = static fn($t) => $icones[(int) $t->id % count($icones)];

$urlTheme = $theme ? base_url('floribondant/flashcard/' . $theme->id) : base_url('floribondant/flashcard');

// Options de la liste déroulante : thèmes filtrés + le thème affiché (même s'il ne correspond pas à la recherche)
$options = [];
foreach ($themesListe as $t) {
    $options[$t->id] = $t->titre . ' (' . (int) $t->nb_cartes . ')';
}
if ($theme && ! isset($options[$theme->id])) {
    $options[$theme->id] = $theme->titre . ' (' . (int) $theme->nb_cartes . ')';
}
if (! $options) {
    $options[''] = 'Aucun thème';
}

?>

<section class="adm">

    <div class="adm__entete">
        <h1 class="adm__titre">Thèmes et questions</h1>
        <p class="adm__consigne">Organisez simplement vos exercices de mots-clés.</p>
    </div>

    <?php if ($message): ?><p class="adm__flash"><?= esc($message) ?></p><?php endif; ?>
    <?php if ($erreur): ?><p class="adm__flash adm__flash--erreur"><?= esc($erreur) ?></p><?php endif; ?>

    <!-- ===================== BARRE DES THÈMES ===================== -->
    <div id="themes" class="adm-barre">

        <?= form_open(base_url('floribondant/flashcard'), ['method' => 'get', 'class' => 'adm-barre__form']) ?>

        <label class="adm-barre__champ">
            <span class="adm__etiquette">Rechercher un thème</span>
            <?= form_input([
                'type'        => 'search',
                'name'        => 'qt',
                'value'       => $rechercheTheme,
                'placeholder' => 'Rechercher un thème…',
                'class'       => 'adm__recherche',
            ]) ?>
        </label>

        <?= form_button(['type' => 'submit', 'name' => 'action', 'value' => 'rechercher', 'class' => 'adm__bouton'], 'Rechercher') ?>

        <label class="adm-barre__champ">
            <span class="adm__etiquette">Thème (<?= count($themes) ?>)</span>
            <?= form_dropdown('theme', $options, $theme ? (string) $theme->id : '', ['class' => 'adm__select']) ?>
        </label>

        <?= form_button(['type' => 'submit', 'name' => 'action', 'value' => 'afficher', 'class' => 'adm__bouton adm__bouton--plein'], 'Afficher') ?>

        <?= form_close() ?>

        <div class="adm-barre__actions">
            <?php if ($theme): ?>
                <details class="adm-suppr adm-suppr--barre">
                    <summary title="Supprimer le thème affiché">Supprimer</summary>
                    <div class="adm-suppr__boite">
                        <p>Supprimer le thème « <?= esc($theme->titre) ?> » et ses questions ?</p>
                        <?= form_open(base_url('floribondant/flashcard/supprimer/' . $theme->id)) ?>
                        <?= form_button(['type' => 'submit', 'class' => 'adm__bouton adm__bouton--danger adm__bouton--petit'], 'Oui, supprimer') ?>
                        <?= form_close() ?>
                    </div>
                </details>
            <?php endif; ?>

            <?= anchor(base_url('floribondant/flashcard/ajoutTheme'), '+ Ajouter un thème', ['class' => 'adm__bouton adm__bouton--plein']) ?>
        </div>

    </div>

    <!-- ===================== QUESTIONS DU THÈME ===================== -->
    <div id="questions" class="adm-panneau<?= $theme ? ' adm-theme--' . $couleurDe($theme) : '' ?>">

        <?php if ($theme): ?>

            <div class="adm-panneau__entete">
                <div class="adm-panneau__titre">
                    <p class="adm__etiquette">Questions du thème</p>
                    <h2 class="adm__soustitre"><?= esc($theme->titre) ?></h2>
                    <?php if (! empty($theme->libelle)): ?><p class="adm__texte-theme"><?= esc($theme->libelle) ?></p><?php endif; ?>
                </div>

                <div class="adm-outils">
                    <?= form_open($urlTheme, ['method' => 'get', 'class' => 'adm-outils']) ?>
                    <?= form_input([
                        'type'        => 'search',
                        'name'        => 'q',
                        'value'       => $recherche,
                        'placeholder' => 'Rechercher…',
                        'class'       => 'adm__recherche',
                    ]) ?>
                    <?= form_button(['type' => 'submit', 'class' => 'adm__bouton'], 'Rechercher') ?>
                    <?= form_close() ?>

                    <?= anchor(base_url('floribondant/flashcard/ajoutQuestion/' . $theme->id), '+ Ajouter une question', ['class' => 'adm__bouton']) ?>
                </div>
            </div>

            <?php if (empty($cartes)): ?>
                <p class="adm__vide">
                    <?= $recherche !== '' ? 'Aucune question ne correspond.' : 'Aucune question dans ce thème pour l’instant.' ?>
                </p>
            <?php endif; ?>

            <ol class="adm-liste">
                <?php foreach ($cartes as $i => $carte): ?>
                    <li class="adm-liste__item">
                        <span class="adm-liste__num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>

                        <?= anchor(
                            base_url('floribondant/flashcard/ajoutQuestion/' . $theme->id) . '?carte=' . $carte->id,
                            esc($carte->question)
                            . '<small>' . count($carte->motsCles) . ' bon' . (count($carte->motsCles) > 1 ? 's' : '') . ' mot'
                            . (count($carte->motsCles) > 1 ? 's' : '') . ' · minimum ' . (int) $carte->nb_mots_mini
                            . ' · ' . ((int) $carte->ex_temps > 0 ? (int) $carte->ex_temps . ' s' : 'sans chrono') . '</small>',
                            ['class' => 'adm-liste__texte', 'title' => 'Modifier cette question']
                        ) ?>

                        <details class="adm-suppr">
                            <summary title="Supprimer la question" aria-label="Supprimer la question">🗑</summary>
                            <div class="adm-suppr__boite">
                                <p>Supprimer cette question ?</p>
                                <?= form_open(base_url('floribondant/flashcard/carte/supprimer/' . $carte->id)) ?>
                                <?= form_hidden('theme_id', (string) $theme->id) ?>
                                <?= form_button(['type' => 'submit', 'class' => 'adm__bouton adm__bouton--danger adm__bouton--petit'], 'Oui, supprimer') ?>
                                <?= form_close() ?>
                            </div>
                        </details>
                    </li>
                <?php endforeach; ?>
            </ol>

        <?php else: ?>
            <p class="adm__vide"><?= $rechercheTheme !== '' ? 'Aucun thème ne correspond à votre recherche.' : 'Créez d’abord un thème pour ajouter des questions.' ?></p>
        <?php endif; ?>

    </div>

</section>
