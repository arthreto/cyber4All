<?php
$nom = $Top->nom_top;
$edition = $Top->edition_top;
$libelle = $Top->libelle_top;
if(isset($Top)): ?>
<body class="<?= esc(strtolower($nom)) ?>">
<article class="detail-preview">

    <header class="detail-header">
        <div class="release-title-row">
            <?php if ($navigationEnHaut ?? false): ?>
                <?= anchor('glossaire/mot/21', 'Retour à OWASP', ['class' => 'detail-header__back']) ?>
            <?php endif; ?>
            <div>
                <h1>OWASP Top 10 <?= esc($nom) ?> : <?= esc($edition) ?></h1>
                <p class="detail-intro"><?= esc($libelle) ?></p>
            </div>
        </div>
    </header>

<?php endif;?>