<div class="container">

    <?= form_open('choix/traitement') ?>

    <div class="choix">
<!--    Utilisateur choisit quelle action il veut effectuer-->
<!--    quand rediriger sur la deuxième page, il sélectionnera sur quel objet il veut-->
<!--    effectuer son action  -->
        <label>
            <?= form_radio('action', '1') ?>
            Insertion
        </label>

        <label>
            <?= form_radio('action', '2') ?>
            Suppression
        </label>

        <label>
            <?= form_radio('action', '3') ?>
            Modification
        </label>

    </div>

    <div class="btn-container">

        <?= form_submit('envoyer', 'Bouton') ?>

    </div>

    <?= form_close() ?>

</div>