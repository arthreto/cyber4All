<main class="owasp-admin-home">
    <header class="owasp-admin-home__heading">
        <h1>Administration OWASP</h1>
        <p>Choisissez l’espace d’administration à consulter.</p>
    </header>
    <!-- Raccourcis vers la gestion du contenu OWASP et celle des quiz. -->
    <nav class="owasp-admin-home__links" aria-label="Espaces d’administration OWASP">
        <?= anchor(base_url('floribondant/owasp/contenu'), 'Gérer le contenu', [
            'class' => 'glossary-form__trigger owasp-admin-home__link',
            'id' => 'contenu',
        ]) ?>
        <?= anchor(base_url('floribondant/owasp/quiz'), 'Gérer les quiz', [
            'class' => 'glossary-form__trigger owasp-admin-home__link',
            'id' => 'quiz',
        ]) ?>
    </nav>
</main>
