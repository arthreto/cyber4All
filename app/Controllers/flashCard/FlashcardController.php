<?php

namespace App\Controllers\FlashCard;

use App\Controllers\BaseController;
use App\Models\FlashCard\ThemeModel;

/**
 * Contrôleur de gestion des FlashCards.
 * Gère la sélection des thèmes, le mode entraînement et le mode exercice.
 */
class FlashcardController extends BaseController
{
    // Affiche la page de sélection du mode de jeu.
    public function selection(): string
    {
        return view('header')
            . view('flashcard/selectionMode')
            . view('footer');
    }

    // Enregistre le mode choisi par l'utilisateur.
    public function choisirMode($mode)
    {
        session()->set('mode', $mode);

        return redirect()->to(base_url('selectionTheme'));
    }

    // Affiche tous les thèmes et réinitialise les cartes déjà vues.
    public function theme(): string
    {
        foreach (array_keys(session()->get() ?? []) as $cle) {
            if (str_starts_with($cle, 'cartes_vues_')) {
                session()->remove($cle);
            }
        }

        $model_theme = new ThemeModel();

        $data['themes'] = $model_theme->getThemes();
        $data['mode'] = session()->get('mode');

        return view('header')
            . view('flashcard/selectionTheme', $data)
            . view('footer');
    }

    // Affiche uniquement les thèmes contenant des questions.
    public function themes(): string
    {
        foreach (array_keys(session()->get() ?? []) as $cle) {
            if (str_starts_with($cle, 'cartes_vues_')) {
                session()->remove($cle);
            }
        }

        $model_theme = new ThemeModel();

        $data['themes'] = $model_theme->getThemesAvecQuestions();
        $data['mode'] = session()->get('mode');

        return view('header')
            . view('flashcard/selectionTheme', $data)
            . view('footer');
    }

    // Réinitialise la progression d'un exercice et retourne à la sélection des thèmes.
    public function retourExercice($idTheme)
    {
        session()->remove([
            'exo_etat_' . $idTheme,
            'exo_vues_' . $idTheme
        ]);

        return redirect()->to(base_url('selectionTheme'));
    }

    /**
     * Gère le mode exercice :
     * - Sélectionne les cartes aléatoirement sans répétition.
     * - Propose les mots-clés corrects et des mots pièges.
     * - Vérifie les réponses de l'utilisateur.
     * - Gère le chronomètre et la progression.
     */
    public function sexercer($idTheme)
    {
        $model = new ThemeModel();

        $theme  = $model->getTheme($idTheme);
        $cartes = $model->getClassificationCard($idTheme);

        // Clés de session permettant de conserver l'état de l'exercice.
        $cleEtat = 'exo_etat_' . $idTheme;
        $cleVues = 'exo_vues_' . $idTheme;
        $cleFini = 'exo_fini_' . $idTheme;

        // Affiche une page vide si le thème ne contient aucune carte.
        if (! $cartes) {
            return view('header')
                . view('FlashCard/exerce', [
                    'theme'     => $theme,
                    'carte'     => null,
                    'motsCles'  => [],
                    'idTheme'   => $idTheme,
                    'numero'    => 1,
                    'selection' => [],
                    'resultat'  => null,
                    'dernier'   => false,
                    'aChrono'   => false,
                    'restant'   => 0,
                    'horsDelai' => false,
                ])
                . view('footer');
        }

        $action = $this->request->getPost('action');

        // Réinitialise la progression pour recommencer l'exercice.
        if ($this->request->is('post') && $action === 'recommencer') {
            session()->remove([$cleEtat, $cleVues, $cleFini]);

            return redirect()->to(base_url('exerce/' . $idTheme));
        }

        // Enregistre la question terminée et prépare la suivante.
        if ($this->request->is('post') && $action === 'suivante') {
            $etat = session()->get($cleEtat);

            if ($etat) {
                $vues   = session()->get($cleVues) ?? [];
                $vues[] = $etat['idCarte'];
                session()->set($cleVues, $vues);
            }

            session()->remove([$cleEtat, $cleFini]);

            return redirect()->to(base_url('exerce/' . $idTheme));
        }

        // Récupère l'état actuel de l'exercice.
        $etat = session()->get($cleEtat);
        $vues = session()->get($cleVues) ?? [];

        // Prépare une nouvelle question si aucune question n'est en cours.
        if (! $etat) {
            $restantes = [];

            foreach ($cartes as $c) {
                if (! in_array($c->id_card, $vues)) {
                    $restantes[] = $c->id_card;
                }
            }

            // Retourne à la sélection des thèmes lorsque toutes les cartes sont faites.
            if (empty($restantes)) {
                session()->remove([$cleVues, $cleFini]);

                return redirect()->to(base_url('selectionTheme'));
            }

            // Sélectionne une carte parmi celles qui n'ont pas encore été vues.
            $idCarte = $restantes[array_rand($restantes)];

            // Récupère les mots-clés corrects de la carte.
            $motsCles = [];

            foreach ($model->getVerifieMot($idCarte) as $mot) {
                $motsCles[] = [
                    'id' => $mot->id,
                    'libelle' => $mot->mot,
                    'correct' => 1
                ];
            }

            // Ajoute des mots pièges pour obtenir huit propositions.
            $tousLesMots = $model->getTousLesMots();
            shuffle($tousLesMots);

            foreach ($tousLesMots as $mot) {
                if (count($motsCles) >= 8) {
                    break;
                }

                $existe = false;

                foreach ($motsCles as $motCle) {
                    if ($motCle['id'] == $mot->id) {
                        $existe = true;
                    }
                }

                if (! $existe) {
                    $motsCles[] = [
                        'id' => $mot->id,
                        'libelle' => $mot->mot,
                        'correct' => 0
                    ];
                }
            }

            // Mélange les propositions pour varier leur ordre d'affichage.
            shuffle($motsCles);

            // Enregistre la carte, les mots et l'heure de début dans la session.
            $etat = [
                'idCarte' => $idCarte,
                'mots'    => $motsCles,
                'debut'   => time(),
            ];

            session()->set($cleEtat, $etat);
            session()->remove($cleFini);
        }

        // Initialise le chronomètre si la session ne possède pas encore d'heure de début.
        if (! isset($etat['debut'])) {
            $etat['debut'] = time();
            session()->set($cleEtat, $etat);
        }

        // Récupère la question et ses mots-clés.
        $carte    = $model->getQuestionParId($etat['idCarte']);
        $motsCles = array_map(fn($m) => (object) $m, $etat['mots']);

        // Détermine si la carte possède une durée limitée.
        $duree   = (int) ($carte->ex_temps ?? 0);
        $aChrono = $duree > 0;

        // Initialise les variables utilisées pour la validation de la réponse.
        $selection = [];
        $resultat  = null;
        $horsDelai = false;

        // Vérifie les mots sélectionnés par l'utilisateur.
        if ($this->request->is('post') && $action === 'valider') {
            $horsDelai = $aChrono && ((time() - $etat['debut']) > ($duree + 2));

            $selection = array_map('strval', $this->request->getPost('mots') ?? []);

            // Récupère les identifiants des mots corrects.
            $bonsIds = [];

            foreach ($motsCles as $mot) {
                if ($mot->correct == 1) {
                    $bonsIds[] = (string) $mot->id;
                }
            }

            // Trie les deux listes pour comparer les réponses sans tenir compte de l'ordre.
            sort($selection);
            sort($bonsIds);

            // La réponse est correcte si les sélections correspondent et que le temps n'est pas dépassé.
            $resultat = ($selection === $bonsIds) && ! $horsDelai;

            session()->set($cleFini, $horsDelai ? 'timeout' : 'valide');

        } elseif ($aChrono) {
            // Vérifie si le temps est écoulé lors de l'affichage de la page.
            $fini = session()->get($cleFini);

            if ($fini === 'timeout' || (time() - $etat['debut']) >= $duree) {
                $horsDelai = true;
                $resultat  = false;
                session()->set($cleFini, 'timeout');
            }
        }

        // Calcule le temps restant et programme le rafraîchissement de la page.
        $restant = 0;

        if ($aChrono && $resultat === null) {
            $restant = max(0, $duree - (time() - $etat['debut']));

            if ($restant > 0) {
                $this->response->setHeader(
                    'Refresh',
                    ($restant + 1) . ';url=' . base_url('exerce/' . $idTheme)
                );
            }
        }

        // Détermine si la question affichée est la dernière de l'exercice.
        $dernier = (count($vues) + 1) >= count($cartes);

        // Transmet les informations nécessaires à la vue de l'exercice.
        return view('header')
            . view('FlashCard/exerce', [
                'theme'     => $theme,
                'carte'     => $carte,
                'motsCles'  => $motsCles,
                'idTheme'   => $idTheme,
                'numero'    => count($vues) + 1,
                'selection' => $selection,
                'resultat'  => $resultat,
                'dernier'   => $dernier,
                'aChrono'   => $aChrono,
                'restant'   => $restant,
                'horsDelai' => $horsDelai,
            ])
            . view('footer');
    }

    /**
     * Gère le mode entraînement :
     * - Affiche les cartes du thème dans un ordre aléatoire.
     * - Évite de présenter plusieurs fois la même carte.
     * - Permet de recommencer la progression.
     */
    public function apprendre($idTheme)
    {
        $cle = 'cartes_vues_' . $idTheme;

        // Réinitialise les cartes déjà vues lorsque l'utilisateur recommence.
        if ($this->request->is('post') && $this->request->getPost('action') === 'recommencer') {
            session()->remove($cle);

            return redirect()->to(base_url('apprend/' . $idTheme));
        }

        $modele = new ThemeModel();

        // Récupère les cartes associées au thème.
        $classification = $modele->getClassificationCard($idTheme);

        $idsCartes = [];

        if ($classification) {
            foreach ($classification as $ligne) {
                $idsCartes[] = $ligne->id_card;
            }
        }

        // Compare les cartes du thème avec celles déjà consultées.
        $vues      = session()->get($cle) ?? [];
        $restantes = array_values(array_diff($idsCartes, $vues));

        // Affiche à nouveau la dernière carte si toutes les cartes ont été vues.
        if (empty($restantes)) {
            $idCarte = end($vues);
        } else {
            // Sélectionne une carte parmi celles qui n'ont pas encore été vues.
            $idCarte = $restantes[array_rand($restantes)];
            $vues[]  = $idCarte;

            session()->set($cle, $vues);
        }

        // Transmet les informations de la carte et du thème à la vue.
        return view('header')
            . view('flashcard/apprend', [
                'carte'    => $modele->getQuestionParId($idCarte),
                'theme'    => $modele->getTheme($idTheme),
                'idTheme'  => $idTheme,
                'numero'   => count($vues),
                'total'    => count($idsCartes),
                'derniere' => count($vues) >= count($idsCartes),
            ])
            . view('footer');
    }
}
