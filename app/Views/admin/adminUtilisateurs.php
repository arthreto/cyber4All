<?php
?>
    <div class="admin__pannel">
        <div id="admin__pannel-child-1" class="admin__pannel-child">
            <?php
            // Recherche dans les utilisateurs (pseudo, email, date de création, ID)
            echo view('recherche', [
                'actionRecherche'  => 'floribondant/utilisateurs',
                'placeholderAdmin' => 'Rechercher un utilisateur',
                'recherche'        => $recherche ?? '',
            ]);
            ?>
        </div>
        <div id="admin__pannel-child-2" class="admin__pannel-child">
            <?= view('admin/tabUtilisateurs', ['utilisateurs' => $utilisateurs ?? [], 'pager' => $pager ?? null]) ?>
        </div>

        <div id="admin__pannel-child-3" class="admin__pannel-child">
            <?= view('signalement/listeSignalements'); ?>
        </div>


    </div>

<?php
