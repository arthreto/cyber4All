<?php
// Prépare une carte navigable par menace en conservant sa position dans le classement.
$liens = [];
foreach ($menaces as $position => $item) {
    $contenu = '<span class="risk-rank">' . $position . '</span>'
            . '<div class="risk-content"><strong>' . esc($item->nom_menace) . '</strong></div>';

    $liens[] = anchor(
            'top10/api/menace/' . $Top->id_top . '/' . $item->id_menace,
            $contenu,
            ['class' => 'risk-card']
    );
}
?>
<main class="detail-preview">
    <article class="detail-page">
        <p class="eyebrow">Classement officiel</p>
        <section class="top-ten">
            <?= ol($liens, ['class' => 'risk-list']) ?>
        </section>

        <?php if (! empty($autresTops)): ?>
            <?php foreach ($autresTops as $autre):
                $carte = '<span class="owasp-page-navigation__eyebrow">Consulter l’autre classement · '
                        . esc($autre->id_top) . ' · ' . esc($autre->edition_top) . '</span>'
                        . '<span class="owasp-page-navigation__title">' . esc($autre->libelle_top) . '</span>';
                echo anchor(
                        'top10/' . $autre->id_top,
                        $carte,
                        ['class' => 'owasp-page-navigation__other']
                );
            endforeach; ?>
        <?php endif; ?>
    </article>
</main>
<?php
if($quizAutorise ?? false):
    echo view('owasp/choixQuizView');
endif;
?>


