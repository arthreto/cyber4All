<?php
/**
 * app/Views/admin/formQuestion.php
 *
 * Variables attendues (déjà envoyées par AdminFlashcardController::index) :
 *   $themes       : liste des thèmes
 *   $theme        : thème affiché (objet ou null)
 *   $carteEdition : carte à modifier (objet ou null) -> ?carte=ID
 */

$edition   = ! empty($carteEdition);
$motsCles  = $edition ? array_column($carteEdition->motsCles ?? [], 'libelle') : [];
$nbMots    = $edition ? max(1, count($motsCles)) : 1;
$idTheme   = $theme->id ?? 0;
?>

<section class="form-question">

    <header class="form-question__entete">
        <span class="form-question__numero">01</span>
        <div>
            <h2 class="form-question__titre">Question et rattachement</h2>
            <p class="form-question__aide">La question sera enregistrée dans le thème choisi.</p>
        </div>
    </header>

    <hr>

    <?= form_open(base_url('floribondant/flashcard/carte/enregistrer'), ['id' => 'form-carte']) ?>

    <input type="hidden" name="carte_id" id="carte_id" value="<?= $edition ? (int) $carteEdition->id : 0 ?>">

    <!-- Thème associé : fixe, non modifiable -->
    <input type="hidden" name="theme_id" value="<?= (int) $idTheme ?>">

    <div class="champ">
        <label for="theme_titre">Thème associé</label>
        <input type="text" id="theme_titre" value="<?= esc($theme->titre ?? '') ?>" readonly disabled>
    </div>

    <!-- Question -->
    <div class="champ">
        <label for="question">Question</label>
        <textarea name="question" id="question" rows="4" maxlength="2000"
                  placeholder="Saisissez votre question…" required><?= esc($edition ? $carteEdition->question : '') ?></textarea>
    </div>

    <!-- Réponse (colonne "expication" en base) -->
    <div class="champ">
        <label for="explication">Réponse</label>
        <textarea name="explication" id="explication" rows="4" maxlength="5000"
                  placeholder="Saisissez la bonne réponse…"><?= esc($edition ? ($carteEdition->expication ?? '') : '') ?></textarea>
    </div>

    <!-- Temps + nombre de mots-clés -->
    <div class="champs-ligne">
        <div class="champ">
            <label for="ex_temps">Temps de réponse</label>
            <input type="number" name="ex_temps" id="ex_temps" min="0"
                   value="<?= $edition ? (int) $carteEdition->ex_temps : 30 ?>">
            <span>secondes</span>
        </div>

        <div class="champ">
            <label for="nb_mots_mini">Nombre de mots-clés</label>
            <input type="number" name="nb_mots_mini" id="nb_mots_mini" min="1" max="20"
                   value="<?= $nbMots ?>">
        </div>
    </div>

    <!-- Mots-clés attendus (champs générés selon le nombre ci-dessus) -->
    <fieldset class="champ">
        <legend>Mots-clés attendus</legend>

        <div id="zone-mots">
            <?php for ($i = 0; $i < $nbMots; $i++): ?>
                <div class="champ-mot">
                    <label for="mot-<?= $i + 1 ?>">Mot-clé <?= $i + 1 ?></label>
                    <input type="text" name="mots[]" id="mot-<?= $i + 1 ?>" maxlength="50"
                           placeholder="Ex. 12 caractères"
                           value="<?= esc($motsCles[$i] ?? '') ?>">
                </div>
            <?php endfor; ?>
        </div>

        <p class="form-question__aide">Renseignez chaque mot-clé ou expression attendu dans un champ distinct.</p>
    </fieldset>

    <hr>

    <footer class="form-question__pied">
        <a href="<?= base_url('floribondant/flashcard/' . $idTheme) ?>" id="btn-annuler">Annuler</a>
        <button type="submit" id="btn-valider">
            <?= $edition ? 'Modifier la question' : 'Ajouter la question' ?>
        </button>
    </footer>

    <?= form_close() ?>

</section>

<script>
    (function () {
        const nbInput  = document.getElementById('nb_mots_mini');
        const zoneMots = document.getElementById('zone-mots');

        // Recrée N champs "Mot-clé" en conservant ce qui est déjà saisi
        function genererChamps() {
            const n = Math.min(20, Math.max(1, parseInt(nbInput.value, 10) || 1));
            const valeurs = [...zoneMots.querySelectorAll('input')].map(i => i.value);

            zoneMots.innerHTML = '';
            for (let i = 0; i < n; i++) {
                const bloc = document.createElement('div');
                bloc.className = 'champ-mot';
                bloc.innerHTML =
                    '<label for="mot-' + (i + 1) + '">Mot-clé ' + (i + 1) + '</label>' +
                    '<input type="text" name="mots[]" id="mot-' + (i + 1) + '" maxlength="50" placeholder="Ex. 12 caractères">';
                bloc.querySelector('input').value = valeurs[i] || '';
                zoneMots.appendChild(bloc);
            }
        }

        nbInput.addEventListener('input', genererChamps);
    })();
</script>