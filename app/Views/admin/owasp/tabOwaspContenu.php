<main class="detail-preview admin-wide theme-<?= esc(strtolower($top->id_top), 'attr') ?>">

    <article class="detail-page">
        <?= anchor(base_url('floribondant/contenu'), '← Retour aux tops', ['class' => 'back-button']) ?>

        <header class="detail-header">
            <div class="release-title-row">
                <span class="release-mark"><?= esc(strtoupper($top->id_top)) ?></span>
                <div>
                    <p class="eyebrow">Administration OWASP</p>
                    <h1><?= esc($top->nom_top) ?></h1>
                    <p class="detail-intro"><?= count($menaces) ?> menaces</p>
                </div>
            </div>
        </header>

        <!-- Liste les menaces du top sélectionné et donne accès à leurs actions. -->
        <section class="top-ten">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom de la menace</th>
                    <th class="col-action">Modifier</th>
                    <th class="col-action">Supprimer</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($menaces as $menace): ?>
                    <tr>
                        <td class="col-id"><?= esc($menace->id_menace) ?></td>
                        <td class="col-nom"><?= esc($menace->nom_menace) ?></td>
                        <td class="col-action">
                            <a class="icon-btn edit" title="Modifier"
                               href="<?= esc(site_url('floribondant/owasp/contenu/' . $top->id_top . '/modifier/' . $menace->id_menace), 'attr') ?>">✏️</a>
                        </td>
                        <td class="col-action">
                            <a class="icon-btn delete" title="Supprimer"
                               href="<?= esc(site_url('floribondant/owasp/menace/delete/' . $menace->id_menace)) ?>"
                               onclick="return confirm('Supprimer cette menace et toutes ses contre-mesures ?');">🗑️</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <div class="detail-footer-actions">
            <a href="<?= esc(site_url('floribondant/menace/create/' . $top->id_top), 'attr') ?>"
               class="back-button">➕ Ajouter une menace</a>
        </div>

    </article>
</main>