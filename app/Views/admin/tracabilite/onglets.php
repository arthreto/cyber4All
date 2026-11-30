<?php
/**
 * Onglets de l'administration de l'Espace compréhension SIO
 */



$onglets = [
    'lecons'    => ['libelle' => 'Leçons',    'url' => 'floribondant/theme/lecons'],
    'quiz'      => ['libelle' => 'Quiz',      'url' => 'floribondant/theme/quiz'],
    'questions' => ['libelle' => 'Questions', 'url' => 'floribondant/theme'],
    'extrait'   => ['libelle' => 'Extrait', 'url' => 'floribondant/theme/extrait'],
];

$ongletActif = $onglet;
?>

<div class="sio-admin">
    <div class="sio-admin" style="padding-bottom: 0">
    <header class="sio-admin__entete">
        <p class="sio-admin__ariane">Administration</p>
        <h1 class="sio-admin__titre">Espace Traçabilité</h1>
    </header>

<nav class="sio-admin__onglets" aria-label="Sections de l'Espace compréhension SIO">
        <?php foreach ($onglets as $cle => $infos): ?>
            <?php
            $estActif  = ($cle === $ongletActif);
            $attributs = ['class' => 'sio-admin__onglet' . ($estActif ? ' sio-admin__onglet--actif' : '')];
            if ($estActif) {
                $attributs['aria-current'] = 'page';
            }
            ?>
            <?= anchor(base_url($infos['url']), esc($infos['libelle']), $attributs) ?>
        <?php endforeach; ?>
    </nav>
</div>
