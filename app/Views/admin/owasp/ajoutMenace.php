<main class="owasp-edit">
    <h1>Ajouter une menace à <?= esc($top->nom_top) ?></h1>
    <?php if (session()->getFlashdata('erreur')): ?><p role="alert"><?= esc(session()->getFlashdata('erreur')) ?></p><?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <?php foreach (session()->getFlashdata('errors') as $erreur): ?><p role="alert"><?= esc($erreur) ?></p><?php endforeach; ?>
    <?php endif; ?>
    <?= form_open('floribondant/owasp/menace/create/' . $top->id_top, ['class' => 'owasp-edit__card']) ?>
        <?= form_label('Nom', 'nom-menace') ?>
        <?= form_input(['name' => 'nom_menace', 'id' => 'nom-menace', 'value' => old('nom_menace'), 'required' => 'required', 'maxlength' => 100]) ?>
        <?= form_label('Description', 'description-menace') ?>
        <?= form_textarea(['name' => 'desc_menace', 'id' => 'description-menace', 'required' => 'required'], old('desc_menace')) ?>
        <?= form_label('Code', 'code-menace') ?>
        <?= form_textarea(['name' => 'prog_menace', 'id' => 'code-menace'], old('prog_menace')) ?>
        <?= form_submit('ajouter', 'Ajouter la menace') ?>
    <?= form_close() ?>
    <a href="<?= esc(site_url('floribondant/owasp/contenu/' . $top->id_top), 'attr') ?>">Retour</a>
</main>