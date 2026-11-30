<?php
/**
 * Page d'une leçon
 */

$dateMaj  = $lecon->date_modif ?? $lecon->date_ajout;
$nbLecons = count($leconsTheme);

// Couleur du thème (1 à 6)
$couleurTheme = ((max(1, (int) $idTheme) - 1) % 6) + 1;
?>

<?= link_tag(base_url('/css/lecon/lecon.css') . '?v=' . filemtime(FCPATH . 'css/lecon/lecon.css')) ?>

<?= script_tag('https://cdn.jsdelivr.net/npm/marked@18/lib/marked.umd.js') ?>
<?= script_tag('https://cdn.jsdelivr.net/npm/dompurify@3/dist/purify.min.js') ?>
<?= script_tag('https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js') ?>

<div class="lecon-page lecon-theme-<?= $couleurTheme ?>">

    <!-- Fil d'Ariane -->
    <nav class="lecon-ariane" aria-label="Fil d'Ariane">
        <ol class="lecon-ariane__liste">
            <li class="lecon-ariane__item">Comprendre les accès</li>
            <li class="lecon-ariane__item">
                <?= anchor(url_to('lecon', $idTheme, 1), esc($theme->nom), ['class' => 'lecon-ariane__lien']) ?>
            </li>
            <li class="lecon-ariane__item" aria-current="page"><?= esc($lecon->titre) ?></li>
        </ol>
    </nav>

    <div class="lecon-page__grille">

        <!-- ===== Contenu de la leçon ===== -->
        <article class="lecon">

            <header class="lecon__entete">
                <p class="lecon__theme">Thème : <?= esc($theme->nom) ?></p>
                <h1 class="lecon__titre"><?= esc($lecon->titre) ?></h1>
                <p class="lecon__meta">
                    <?php if ($auteur !== null): ?>
                        Rédigé par <span class="lecon__auteur"><?= esc($auteur->pseudo) ?></span> ·
                    <?php endif ?>
                    <?php if ($dateMaj !== null): ?>
                        Mise à jour le <time datetime="<?= esc($dateMaj->toDateString(), 'attr') ?>"><?= $dateMaj->format('d/m/Y') ?></time>
                    <?php endif ?>
                </p>
            </header>

            <!-- Pas d'espace autour du PHP (Markdown) -->
            <div class="lecon__contenu"><?= esc($lecon->contenu) ?></div>


            <!-- Doit rester après les scripts ci-dessus -->
            <script>
                const bloc = document.querySelector('.lecon__contenu');

                // Si une bibliothèque n'a pas chargé, on garde le Markdown brut
                if (window.marked && window.DOMPurify) {
                    const markdown = bloc.textContent;
                    // Conversion en HTML, puis suppression de tout code dangereux
                    const html = DOMPurify.sanitize(marked.parse(markdown));

                    bloc.innerHTML = html;
                    decorerEncadres(bloc);
                    decorerBlocsCode(bloc);
                } else {
                    console.error('marked ou DOMPurify non chargé : Markdown affiché brut');
                }

                /**
                 * Encadrés typés (info, astuce, attention, danger)
                 */
                function decorerEncadres(conteneur) {
                    const types = ['info', 'astuce', 'attention', 'danger'];

                    conteneur.querySelectorAll('blockquote').forEach((citation) => {
                        const motCle = citation.querySelector('p:first-child > strong:first-child');
                        if (!motCle) return;

                        // Mot-clé sans ponctuation, accents ni majuscules
                        const cle = motCle.textContent.trim().replace(/[\s:!.]+$/, '')
                            .normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();

                        if (types.includes(cle)) {
                            citation.classList.add('lecon-encadre', 'lecon-encadre--' + cle);
                            motCle.classList.add('lecon-encadre__titre');
                        }
                    });
                }

                /**
                 * Blocs de code : coloration, langage et aspect « terminal »
                 */
                function decorerBlocsCode(conteneur) {
                    const terminaux = ['bash', 'sh', 'shell', 'console', 'zsh', 'powershell', 'ps', 'cmd'];

                    conteneur.querySelectorAll('pre > code').forEach((code) => {
                        const pre = code.parentElement;
                        // Langage indiqué après ```
                        const classe = Array.from(code.classList).find((c) => c.startsWith('language-'));
                        if (!classe) return;

                        const langage = classe.slice('language-'.length).toLowerCase();
                        pre.dataset.langage = langage;

                        if (terminaux.includes(langage)) {
                            pre.classList.add('lecon-code--terminal');
                        }

                        // Coloration syntaxique si le langage est connu
                        if (window.hljs && hljs.getLanguage(langage)) {
                            hljs.highlightElement(code);
                        }
                    });
                }
            </script>


            <!-- Leçon suivante du thème -->
            <?php if ($leconSuivante !== null): ?>
                <nav class="lecon-suite" aria-label="Leçon suivante">
                    <?= anchor(
                            url_to('lecon', $idTheme, $leconSuivante->position),
                            'Leçon suivante : ' . esc($leconSuivante->titre) . ' →',
                            ['class' => 'lecon-suite__lien']
                    ) ?>
                </nav>
            <?php endif ?>
        </article>

        <!-- ===== Leçons du thème ===== -->
        <aside class="lecon-sommaire" aria-labelledby="lecon-sommaire-titre">
            <h2 id="lecon-sommaire-titre" class="lecon-sommaire__titre">
                Thème <?= esc($theme->nom) ?> · <?= $nbLecons ?> leçon<?= $nbLecons > 1 ? 's' : '' ?>
            </h2>
            <ol class="lecon-sommaire__liste">
                <?php foreach ($leconsTheme as $i => $l): ?>
                <?php
                $estActive = $l->position === $numero;

                $attributs = ['class' => 'lecon-sommaire__lien' . ($estActive ? ' lecon-sommaire__lien--actif' : '')];
                if ($estActive) {
                    $attributs['aria-current'] = 'page';
                }
                ?>
                <li>
                    <?= anchor(url_to('lecon', $idTheme, $l->position), esc($l->titre), $attributs) ?>
                </li>
                <?php endforeach ?>
            </ol>
        </aside>

    </div>
</div>