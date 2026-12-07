<?= link_tag(base_url('css/admin/topsOwasp.css')) ?>
<main class="tops-admin">
    <?= anchor(base_url('floribondant/owasp'), '← Retour à OWASP', ['class' => 'tops-admin__back']) ?>
    <header class="tops-admin__heading">
        <p>Administration OWASP</p>
        <h1>Gestion des tops</h1>
        <span>Consultez et gérez les classements OWASP.</span>
    </header>
    <?php if ($message = session()->getFlashdata('succes')): ?>
        <p class="tops-admin__notice" role="status"><?= esc($message) ?></p>
    <?php endif; ?>
    <?php if ($message = session()->getFlashdata('erreur')): ?>
        <p class="tops-admin__notice tops-admin__notice--error" role="alert"><?= esc($message) ?></p>
    <?php endif; ?>

    <section class="tops-admin__card" aria-label="Liste des tops">
        <div class="tops-admin__table-wrap">
            <table class="tops-admin__table">
                <thead><tr><th scope="col">Top</th><th scope="col">Modifier</th><th scope="col">Supprimer</th></tr></thead>
                <!-- Chaque ligne relie un top à ses actions de gestion. -->
                <tbody>
                <?php foreach ($tops as $top): ?>
                    <tr>
                        <td><?= anchor(base_url('floribondant/owasp/contenu/' . $top->id_top), esc($top->nom_top), ['class' => 'tops-admin__link']) ?><br><small><?= esc($top->id_top) ?> · <?= esc($top->edition_top) ?></small></td>
                        <td>
                            <details>
                                <summary class="tops-admin__button tops-admin__button--secondary">Modifier</summary>
                                <?= form_open('floribondant/owasp/tops/' . $top->id_top . '/modifier', ['class' => 'tops-admin__form']) ?>
                                    <?= form_label('Nom ' . form_input(['name' => 'nom_top', 'value' => $top->nom_top, 'required' => 'required', 'maxlength' => 12])) ?>
                                    <?= form_label('Édition ' . form_input(['name' => 'edition_top', 'value' => $top->edition_top, 'required' => 'required', 'maxlength' => 12])) ?>
                                    <?= form_label('Libellé ' . form_input(['name' => 'libelle_top', 'value' => $top->libelle_top, 'required' => 'required', 'maxlength' => 255])) ?>
                                    <?= form_submit('enregistrer', 'Enregistrer', ['class' => 'tops-admin__button']) ?>
                                <?= form_close() ?>
                            </details>
                        </td>
                        <td>
                            <?= form_open('floribondant/owasp/tops/' . $top->id_top . '/supprimer', ['onsubmit' => "return confirm('Supprimer ce top ?');"]) ?>
                                <?= form_submit('supprimer', 'Supprimer', ['class' => 'tops-admin__button tops-admin__button--delete']) ?>
                            <?= form_close() ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($tops === []): ?><tr><td colspan="3">Aucun top disponible.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <!-- Formulaire repliable de création d'un top. -->
        <details class="tops-admin__add" <?= session()->getFlashdata('ajout_top_ouvert') ? 'open' : '' ?>>
            <summary class="tops-admin__button tops-admin__button--add">+ Ajouter un top</summary>
            <?= form_open('floribondant/owasp/tops/ajouter', ['class' => 'tops-admin__form']) ?>
                <?= form_label('Identifiant ' . form_input(['name' => 'id_top', 'value' => old('id_top'), 'required' => 'required', 'maxlength' => 4, 'placeholder' => 'Ex. API'])) ?>
                <?= form_label('Nom ' . form_input(['name' => 'nom_top', 'value' => old('nom_top'), 'required' => 'required', 'maxlength' => 12])) ?>
                <?= form_label('Édition ' . form_input(['name' => 'edition_top', 'value' => old('edition_top'), 'required' => 'required', 'maxlength' => 12])) ?>
                <?= form_label('Libellé ' . form_input(['name' => 'libelle_top', 'value' => old('libelle_top'), 'required' => 'required', 'maxlength' => 255])) ?>
                <?= form_submit('ajouter', 'Enregistrer le top', ['class' => 'tops-admin__button']) ?>
            <?= form_close() ?>
        </details>
    </section>
</main>