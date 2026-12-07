<?php
//$menu = [
//        ['titre' => 'Test',
//                'texte' => "Petit test pour tester vos connaissances sur les différents types d'ingénierie sociale",
//                'lien' => 'quizIngeSociale.php',],
//        ['titre' => 'Explications',
//                'texte' => "Pour que vous puissiez comprendre ce qu'est l'ingénierie sociale et ses différents types.",
//                'lien' => 'coursIngeSociale.php',],
//];
//?>
<!--<div class="conteneur">-->
<!--    --><?php //foreach ($menu as $m): ?>
<!--        <a class="carte" href="--><?php //= htmlspecialchars($m['lien']) ?><!--">-->
<!--            <h2>--><?php //= htmlspecialchars($m['titre']) ?><!--</h2>-->
<!--            <p>--><?php //= htmlspecialchars($m['texte']) ?><!--</p>-->
<!--        </a>-->
<!--    --><?php //endforeach; ?>
<!--</div>-->
<!---->
<?php ////= anchor(
////        base_url('choix'),
////        'Quiz',
////        [
////                'title'=>"Accéder à la page de choix des quiz",
////                'class'=>"btn-connexion btn-quiz"
////        ]
////) ?>


<div class="conteneur">
<!--    Gestion de la connexion pas encore mise en place.-->
<!--    Bouton sera à faire disparaitre si utilisateur pas co en admin.-->
    <?= anchor(
            base_url('adminIngeSocial'),
            'Espace admin',
            [
                    'class' => 'btn-connexion btn-quiz'
            ]
    ) ?>


    <?= anchor(
            base_url('quizIngeSociale'),
            'Test',
            [
                    'title' => "Tester vos connaissances sur les différents types d'ingénierie sociale",
                    'class' => "btn-connexion btn-quiz"
            ]
    ) ?>

    <?= anchor(
            base_url('coursIngeSociale'),
            'Explications',
            [
                    'title' => "Comprendre ce qu'est l'ingénierie sociale et ses différents types",
                    'class' => "btn-connexion btn-quiz"
            ]
    ) ?>
</div>
