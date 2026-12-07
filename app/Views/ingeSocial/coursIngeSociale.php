<h1>Cours</h1>
<div class="conteneur">
    <?php foreach ($cours as $unCours): ?>
        <?= anchor(
                'ingeSociale/cours/' . $unCours['id_cours'],
                esc($unCours['titre']),
                ['class' => 'btn-connexion btn-quiz']
        ) ?>
    <?php endforeach; ?>
</div>


