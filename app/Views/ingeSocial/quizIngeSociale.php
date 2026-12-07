<div class="quiz-container">

    <!-- Indices -->
    <div class="indices-container">

        <p id="indice1">
            Indice 1 : <?= esc($premierIndice) ?>
        </p>

        <div id="indicesSuivants"></div>

        <p class="progression">
            Indice <span id="numeroIndice">1</span> sur <?= esc($totalIndices) ?>
        </p>

    </div>

    <!-- Propositions -->
    <div class="propositions-container">

        <?php foreach ($propositions as $proposition): ?>
            <button
                    type="button"
                    class="proposition"
                    data-id="<?= esc($proposition['id_rep']) ?>"
            >
                <?= esc($proposition['libelle']) ?>
            </button>
        <?php endforeach; ?>

    </div>

    <!-- Message -->
    <p id="message"></p>

</div>

<!-- Token CSRF -->
<input
        type="hidden"
        id="csrfToken"
        name="<?= csrf_token() ?>"
        value="<?= csrf_hash() ?>"
>

<!-- URLs transmises au JavaScript -->
<div
        id="quizConfig"
        data-url-repondre="<?= base_url('ingeSocial/repondre') ?>"
        data-url-correction="<?= base_url('ingeSocial/detailQuizIngeSociale') ?>"
        hidden
></div>

<!-- Fichier JS -->
<script src="<?= base_url('js/quizIngeSociale.js') ?>"></script>
