<h1>Cours</h1>
<div class="conteneur">
    <!--    --><?php //foreach ($cours as $unCours): ?>
    <!--        <p>--><?php //= esc($unCours['titre']) ?><!--</p>-->
    <!--    --><?php //endforeach; ?>

    <?php foreach ($cours as $unCours): ?>
        <?= anchor(
                'ingeSociale/cours/' . $unCours['id_cours'],
                esc($unCours['titre']),
                ['class' => 'btn btn-primary']
        ) ?>
    <?php endforeach; ?>
</div>


