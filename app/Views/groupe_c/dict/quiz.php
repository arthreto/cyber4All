<?php
/**
 * Vue : page d'accueil du quiz « Entraînement DICT ».
 *
 * Affiche la présentation des 4 piliers du DICT (Disponibilité, Intégrité,
 * Confidentialité, Traçabilité) avec, pour chacun, un lien vers le glossaire
 * (toute la carte est cliquable)
 * indiquant le nombre de termes associés. Contient aussi le formulaire de
 * lancement du quiz (choix du nombre de questions : 5, 10 ou 15).
 * Si l'utilisateur n'est pas connecté, le choix est verrouillé et un message
 * l'invite à se connecter.
 *
 * Variables attendues du contrôleur :
 * @var int $nbD Nombre de termes du glossaire liés à la Disponibilité
 * @var int $nbI Nombre de termes liés à l'Intégrité
 * @var int $nbC Nombre de termes liés à la Confidentialité
 * @var int $nbT Nombre de termes liés à la Traçabilité
 *
 * Données de session utilisées : « utilisateur » (présence = utilisateur connecté).
 *
 * Formulaire : POST vers quiz/start avec le champ « duree » (5, 10 ou 15).
 */
?>
<?= link_tag(base_url('/css/groupe_c_css/quiz.css')) ?>


<body>
<main>

    <div class="presentation">
        <div class="nom_train">
            <p>Entrainement DICT</p>
        </div>

        <div class="titre_quiz">
            <h1>
                Le bon terme, la bonne
                <span class="span_titre">Catégorie.</span>
            </h1>
        </div>


    </div>
    <div class="image_dict">
        <?php
        /**
         * Image du schéma DICT affichée sous le titre.
         * Le tableau est passé au helper img() qui génère la balise <img>.
         */
        ?>
        <?php $image = ['src' => '/images/quiz/dict.png',
                'alt' => 'schema dict',
                'class' => 'img-dict'
        ];
        echo img($image)
        ?>
    </div>


    <div class="panneau">
        <h2>Les 4 Piliers du DICT</h2>


        <div class="cartes">
            <!-- DISPONIBILITÉ -->
            <a href="<?= site_url('glossaire/concept/disponibilite') ?>" class="carte carte--d" style="text-decoration: none;">
                <span class="lettre">D</span>
                <div class="contenu-carte">
                    <strong>Disponibilité</strong>

                    <p>
                        Assurer que les données et les services sont accessibles
                        et utilisables au moment voulu par les personnes autorisées.
                    </p>

                    <small>
                        <strong>Exemple :</strong>
                        <br>Un site de banque reste accessible
                        à ses clients 24h/24 pour consulter leurs comptes et effectuer
                        des virements.
                    </small>
                </div>

                <span class="termes">

                <span class="lien-termes" ><?= esc($nbD) ?> termes</span>
                </span>
            </a>


            <!-- INTÉGRITÉ -->
            <a href="<?= site_url('glossaire/concept/integrite') ?>" class="carte carte--i" style="text-decoration: none;">
                <span class="lettre">I</span>

                <div class="contenu-carte">
                    <strong>Intégrité</strong>

                    <p>
                        Garantir que les données sont exactes, complètes et qu'elles
                        n'ont pas été modifiées ou détruites de façon non autorisée.
                    </p>

                    <small>
                        <strong>Exemple :</strong>
                        <br>Les notes d'un élève ne peuvent pas
                        être modifiées par une personne non autorisée.
                    </small>
                </div>

                <span class="termes">
                    <span class="lien-termes" ><?= esc($nbI) ?> termes</span>
                </span>
            <!-- COnfidentialite -->
            <a href="<?= site_url('glossaire/concept/confidentialite') ?>" class="carte carte--c" style="text-decoration: none;">
                <span class="lettre">C</span>
                <div class="contenu-carte">
                    <strong>Confidentialité</strong>

                    <p>
                        Empêcher que les informations ne soient divulguées à des
                        personnes, entités ou processus non autorisés.
                    </p>

                    <small>
                        <strong>Exemple :</strong>
                        <br>Seul le médecin autorisé peut
                        consulter le dossier médical d'un patient.
                    </small>
                </div>
                <span class="termes">
                    <span class="lien-termes" ><?= esc($nbC) ?> termes</span>
                </span>
            </a>


            <!-- Tracabilite -->
            <a href="<?= site_url('glossaire/concept/tracabilite') ?>" class="carte carte--t" style="text-decoration: none;">
                <span class="lettre">T</span>
                <div class="contenu-carte">
                    <strong>Traçabilité</strong>

                    <p>
                        Enregistrer et journaliser les actions et événements pour
                        pouvoir identifier qui a fait quoi et quand sur le système.
                    </p>

                    <small>
                        <strong>Exemple :</strong>
                        <br>Une entreprise conserve un historique
                        des connexions pour savoir quel employé s'est connecté et à
                        quelle heure.
                    </small>
                </div>
                <span class="termes">
                    <span class="lien-termes" ><?= esc($nbT) ?> termes</span>
                </span>
            </a>
        </div>
    </div>
    <?php
    /**
     * Première initialisation de $verrouille à partir de $utilisateur.
     * Elle est écrasée juste en dessous par le calcul basé sur la session.
     */
    ?>
    <?php $verrouille = empty($utilisateur); ?>

    <?php
    /**
     * Détermine si l'utilisateur est connecté (clé « utilisateur » en session).
     * - $connecte  : true si l'utilisateur est connecté
     * - $verrouille: true si le choix du nombre de questions doit être bloqué
     * - $bloque    : attributs HTML ajoutés aux boutons radio (disabled si verrouillé)
     */
    $connecte = session()->has('utilisateur');
    $verrouille = !$connecte;

    // l'attribut n'existe que si l'utilisateur n'est pas connecté
    $bloque = $verrouille ? ['disabled' => 'disabled'] : [];
    ?>

    <!--Ouvre le formulaire : action = quiz/start, méthode POST par défaut.
 Ajoute automatiquement le jeton CSRF si le filtre est activé. -->
    <?= form_open('quiz/start', ['class' => 'quiz-form']) ?>







        <?php
        /**
         * Zone du bouton d'action :
         * - non connecté : message + lien vers la page de connexion
         * - connecté     : bouton de soumission « Lancer le quiz »
         */
        ?>
        <?php if ($verrouille): ?>
            <div class="quiz-form-corps">
                <div class="intro-quiz">
                    <p class="sous_titre">Testez votre compréhension des piliers de la sécurité.</p>
                    <p class="sous_titre">Connectez vous pour faire le quiz.</p>
                </div>


            </div>
    <div class="ligne-bouton">
            <div class="msg-connexion">
                <span class="msg-connexion-icone">🔒</span>
                <p>Connectez-vous pour faire le quiz →</p>
                <?= anchor('connexion', 'Connexion', [
                        'title' => "Se connecter ou s'inscrire",
                        'class' => 'btn-connex-quiz',
                ]) ?>


            </div>
        <?php else: ?>
            <div class="quiz-form-corps">
                <div class="intro-quiz">
                    <p class="sous_titre">Teste ta compréhension des piliers de la sécurité.</p>


                    <p class="sous_titre">Plusieurs réponses peuvent être justes.</p>
                    <p class="sous_titre">Une réponse partielle ne donne pas de points</p>
                </div>

                <div class="ligne-duree">
                    <div class="texte-duree">
                        <h2>Nombre de questions</h2>
                        <p>Combien de questions voulez-vous ?</p>
                    </div>

                    <!-- La classe --verrouillee est ajoutée si l'utilisateur n'est pas connecté -->
                    <div class="duree <?= $verrouille ? 'duree--verrouillee' : '' ?>">
                        <!--form_radio() génère un <input type="radio">, $bloque ajoute des attributs (ex. disabled) si verrouillé -->
                        <?= form_radio(array_merge(['name' => 'duree', 'id' => 'duree5', 'value' => '5', 'checked' => true], $bloque)) ?>
                        <!-- form_label() génère un <label> relié au radio via son id -->
                        <?= form_label('5', 'duree5') ?>

                        <?= form_radio(array_merge(['name' => 'duree', 'id' => 'duree10', 'value' => '10', 'checked' => false], $bloque)) ?>
                        <?= form_label('10', 'duree10') ?>

                        <?= form_radio(array_merge(['name' => 'duree', 'id' => 'duree15', 'value' => '15', 'checked' => false], $bloque)) ?>
                        <?= form_label('15', 'duree15') ?>
                    </div>
                </div>
            </div>
            <?= form_button([
                    'type'    => 'submit',
                    'content' => 'Lancer le quiz →',
                    'class'   => 'btn-lancer',
            ]) ?>
        <?php endif; ?>
    </div>
    <?= form_close() ?>

</main>