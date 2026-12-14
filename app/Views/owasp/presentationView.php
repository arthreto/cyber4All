<?php
session();
$utilisateur = session()->get("utilisateur");
?>

<main class="container mot-seul-page">
    <?php if(isset($contenu) && $contenu === "mot_seul"): ?>

        <?php if(!isset($mot) || $mot == null): ?>
            <!-- Message d'erreur si aucun mot trouvé -->
            <div class="mot-seul-error">
                <div class="error-icon">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h2 class="error-title">Aucun résultat trouvé</h2>
                <p class="error-message">
                    Désolé, aucun terme ne correspond à votre recherche.
                </p>
                <a href="<?= base_url('glossaire') ?>" class="btn-retour">
                    <i class="fa-solid fa-arrow-left"></i> Retour au glossaire
                </a>
            </div>

        <?php else: ?>
            <!-- Affichage du mot -->
            <article class="mot-seul-article">

                <!-- En-tête avec titre et vote -->
                <header class="mot-seul-header">
                    <div class="mot-seul-title-wrapper">
                        <h1 class="mot-seul-title"><?= esc($mot->mot) ?></h1>

                        <!-- Date de publication -->
                        <?php $time = \CodeIgniter\I18n\Time::parse($mot->date_ajout, 'Europe/Paris', 'fr_FR'); ?>
                        <p class="mot-seul-date">
                            <i class="fa-regular fa-calendar"></i>
                            Publié le <?= $time->toLocalizedString('d MMMM yyyy') ?>
                        </p>
                    </div>

                    <?php if(isset($utilisateur) && $utilisateur->role === "contributeur"): ?>
                        <!-- Bouton de vote (si contributeur) -->
                        <div class="mot-seul-vote">
                            <?= view('vote/form_vote', [
                                'mot' => $mot,
                                'tab_id_mots' => $tab_id_mots ?? [],
                                'nb_votes' => $nb_votes ?? 0,
                                'from' => $from ?? base_url('glossaire')
                            ]); ?>
                            <!-- Bouton de signalement (si contributeur) -->
                            <?= view('signalement/bouton_signalement', [
                                    'mot' => $mot,
                                    'from' => $from ?? base_url('glossaire')
                            ]); ?>
                        </div>
                    <?php endif; ?>
                </header>


                <!-- Définition courte -->
                <section class="mot-seul-section">
                    <h2 class="section-title">
                        <i class="fa-solid fa-book"></i> Définition
                    </h2>
                    <p class="mot-seul-definition">
                        <?= nl2br(esc($mot->definition)) ?>
                    </p>
                </section>

                <!-- Définition complète -->
                <?php if (! empty($mot->definition_complete)): ?>
                    <section class="mot-seul-section">
                        <h2 class="section-title">
                            <i class="fa-solid fa-align-left"></i> Explication détaillée
                        </h2>
                        <div class="mot-seul-definition-complete">
                            <?= nl2br(esc($mot->definition_complete)) ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if ($mot->id == 72): ?>
                    <section class="mot-seul-section top10-choix">
                        <p class="top10-eyebrow">Consulter les classements</p>

                        <div class="top10-cards">
                            <a href="<?= base_url('top10/WEB') ?>" class="top10-card top10-card--web">
                                <span class="top10-tag">Web · 2025</span>
                                <h3>Top 10 Vulnérabilités Web</h3>
                            </a>

                            <a href="<?= base_url('top10/API') ?>" class="top10-card top10-card--api">
                                <span class="top10-tag">API · 2023</span>
                                <h3>Top 10 Vulnérabilités API</h3>
                            </a>
                        </div>

                        <?php if (isset($utilisateur) && $utilisateur->role === 'contributeur'): ?>
                            <?= view('owasp/choixQuizView') ?>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>

            </article>

        <?php endif; ?>

    <?php endif; ?>
</main>
<?php if(isset($utilisateur) && $utilisateur->role === "contributeur"):
    echo view('signalement/modal_signalement', ['mot'=>$mot]);
endif; ?>
<script>
    function copyToClipboard() {
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => {
            // Feedback visuel
            const btn = event.currentTarget;
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-check"></i>';
            btn.classList.add('copied');

            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.classList.remove('copied');
            }, 2000);
        }).catch(err => {
            console.error('Erreur lors de la copie:', err);
        });
    }
</script>