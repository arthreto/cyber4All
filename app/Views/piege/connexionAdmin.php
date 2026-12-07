<?php
/**
 * Fausse connexion à l'espace administrateur (piège de /admin)
 */
?>
<?php if ($erreurSql !== null): ?>
    <pre><?= esc($erreurSql) ?></pre>
<?php endif; ?>

<?= form_open('admin', ['method' => 'POST', 'class' => 'form-connexion']) ?>
    <h1>Espace administrateur</h1>

    <?php if ($erreur !== null): ?>
        <h2><?= esc($erreur) ?></h2>
    <?php endif; ?>

    <div class="input-wrapper">
        <?= form_label('Identifiant', 'identifiant', ['class' => 'form-label--required']) ?>
        <div class="input-container">
            <?= form_input([
                    'type' => 'text',
                    'placeholder' => 'Identifiant administrateur',
                    'class' => 'input-box-connexion',
                    'name' => 'identifiant',
                    'id' => 'identifiant',
                    'autocomplete' => 'username',
                    'required' => 'required'
            ]) ?>
            <i class='fa-solid fa-user-shield input-icon'></i>
        </div>
    </div>

    <div class="input-wrapper">
        <?= form_label('Mot de passe', 'mdp', ['class' => 'form-label--required']) ?>
        <div class="input-container">
            <?= form_input([
                    'type' => 'password',
                    'id' => 'mdp',
                    'name' => 'mdp',
                    'class' => 'input-box-connexion',
                    'placeholder' => 'Mot de passe',
                    'autocomplete' => 'current-password',
                    'required' => 'required'
            ]) ?>
            <i class="fa-solid fa-lock input-icon"></i>
        </div>
    </div>

    <?= form_button(['type' => 'submit', 'class' => 'btn-submit-connexion'], "Se connecter <i class='fa-solid fa-right-to-bracket'></i>") ?>
<?= form_close() ?>
