<?= link_tag(base_url('css/admin/tableMenaces.css')) ?>

<main class="detail-preview admin-wide theme-<?= esc(strtolower($top->id_top), 'attr') ?>">
    <article class="detail-page">

        <header class="detail-header">
            <div class="release-title-row">
                <span class="release-mark"><?= esc(strtoupper($top->id_top)) ?></span>
                <div>
                    <p class="eyebrow">Administration OWASP</p>
                    <h1>Ajouter une menace</h1>
                    <p class="detail-intro"><?= esc($top->nom_top) ?></p>
                </div>
            </div>
        </header>

        <?php if (session()->getFlashdata('erreur')): ?>
            <p class="admin-alert admin-alert--error"><?= esc(session()->getFlashdata('erreur')) ?></p>
        <?php endif; ?>

        <!-- Les erreurs de validation et les valeurs saisies sont réaffichées après un envoi invalide. -->
        <section class="top-ten">
            <?= form_open('floribondant/menace/create/' . $top->id_top, ['class' => 'admin-form']) ?>

            <div class="admin-field">
                <?= form_label('Nom de la menace', 'nom_menace') ?>
                <?= form_input([
                    'name' => 'nom_menace',
                    'id'   => 'nom_menace',
                    'type' => 'text',
                ], set_value('nom_menace')) ?>
                <?php if (validation_show_error('nom_menace')): ?>
                    <small class="admin-error"><?= validation_show_error('nom_menace') ?></small>
                <?php endif; ?>
            </div>

            <div class="admin-field">
                <?= form_label('Exemple de code', 'prog_menace') ?>
                <?= form_input([
                    'name' => 'prog_menace',
                    'id'   => 'prog_menace',
                    'type' => 'text',
                ], set_value('prog_menace')) ?>
                <?php if (validation_show_error('prog_menace')): ?>
                    <small class="admin-error"><?= validation_show_error('prog_menace') ?></small>
                <?php endif; ?>
            </div>

            <div class="admin-field">
                <?= form_label('Description', 'desc_menace') ?>
                <?= form_textarea([
                    'name' => 'desc_menace',
                    'id'   => 'desc_menace',
                    'rows' => 6,
                ], set_value('desc_menace')) ?>
                <?php if (validation_show_error('desc_menace')): ?>
                    <small class="admin-error"><?= validation_show_error('desc_menace') ?></small>
                <?php endif; ?>
            </div>

            <div class="admin-form-actions">
                <?= anchor('floribondant/owasp/contenu/' . $top->id_top, 'Annuler', ['class' => 'admin-cancel']) ?>
                <?= form_button([
                    'type'    => 'submit',
                    'class'   => 'back-button',
                    'content' => 'Enregistrer',
                ]) ?>
            </div>

            <?= form_close() ?>
        </section>

    </article>
</main>