<?php

namespace App\Controllers\FlashCard;

use App\Controllers\BaseController;
use App\Models\FlashCard\ThemeModel;

class FlashcardController extends BaseController
{

    public function selection(): string
    {

        return view('header')
            . view('flashcard/selectionMode')
            . view('footer');
    }
    public function choisirMode($mode)
    {
        session()->set('mode', $mode);

        return redirect()->to(base_url('selectionTheme'));
    }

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
            . view('flashcard/selectionTheme',$data)
            . view('footer');
    }
    // À mettre dans FlashcardController (propriété $helpers déjà déclarée en haut de la classe)

    public function sexercer($idTheme)
    {
        $model = new ThemeModel();

        $theme   = $model->getTheme($idTheme);
        $cartes  = $model->getClassificationCard($idTheme);

        $cleEtat = 'exo_etat_' . $idTheme;    // la question en cours + ses mots (figés)
        $cleVues = 'exo_vues_' . $idTheme;    // les questions déjà faites

        // Aucune carte dans ce thème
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
                ])
                . view('footer');
        }

        $action = $this->request->getPost('action');

        // ---- Bouton "Question suivante" : on passe à la carte d'après ----
        if ($this->request->is('post') && $action === 'suivante') {
            $etat = session()->get($cleEtat);

            if ($etat) {
                $vues   = session()->get($cleVues) ?? [];
                $vues[] = $etat['idCarte'];
                session()->set($cleVues, $vues);
            }

            session()->remove($cleEtat);

            return redirect()->to(base_url('exerce/' . $idTheme));
        }

        // ---- Pas de question en cours : on en prépare une ----
        $etat = session()->get($cleEtat);
        $vues = session()->get($cleVues) ?? [];

        if (! $etat) {
            // cartes pas encore faites
            $restantes = [];
            foreach ($cartes as $c) {
                if (! in_array($c->id_card, $vues)) {
                    $restantes[] = $c->id_card;
                }
            }

            // tout est fait : retour aux thèmes
            if (empty($restantes)) {
                session()->remove($cleVues);

                return redirect()->to(base_url('selectionTheme'));
            }

            $idCarte = $restantes[array_rand($restantes)];

            // bons mots
            $motsCles = [];
            foreach ($model->getVerifieMot($idCarte) as $mot) {
                $motsCles[] = ['id' => $mot->id, 'libelle' => $mot->mot, 'correct' => 1];
            }

            // on complète avec de faux mots jusqu'à 8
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
                    $motsCles[] = ['id' => $mot->id, 'libelle' => $mot->mot, 'correct' => 0];
                }
            }

            shuffle($motsCles);

            // IMPORTANT : on mémorise cette liste. Au moment de valider, on réutilise
            // EXACTEMENT les mêmes mots (sinon ils seraient mélangés à nouveau).
            $etat = ['idCarte' => $idCarte, 'mots' => $motsCles];
            session()->set($cleEtat, $etat);
        }

        $carte    = $model->getQuestionParId($etat['idCarte']);
        $motsCles = array_map(fn($m) => (object) $m, $etat['mots']);

        // ---- Validation de la réponse ----
        $selection = [];
        $resultat  = null;

        if ($this->request->is('post') && $action === 'valider') {
            $selection = array_map('strval', $this->request->getPost('mots') ?? []);

            $bonsIds = [];
            foreach ($motsCles as $mot) {
                if ($mot->correct == 1) {
                    $bonsIds[] = (string) $mot->id;
                }
            }

            sort($selection);
            sort($bonsIds);

            $resultat = ($selection === $bonsIds);
        }

        return view('header')
            . view('FlashCard/exerce', [
                'theme'     => $theme,
                'carte'     => $carte,
                'motsCles'  => $motsCles,
                'idTheme'   => $idTheme,
                'numero'    => count($vues) + 1,
                'selection' => $selection,
                'resultat'  => $resultat,
            ])
            . view('footer');
    }
    

    public function apprendre($idTheme)
    {
        if ($this->request->is('post')) {
            session()->remove('carte_courante_' . $idTheme);

            return redirect()->to(base_url('apprend/' . $idTheme));
        }

        $modele = new ThemeModel();   // le modèle qui contient tes fonctions

        // 1) Toutes les cartes de ce thème
        $classification = $modele->getClassificationCard($idTheme);

        $idsCartes = [];
        if ($classification) {
            foreach ($classification as $ligne) {
                $idsCartes[] = $ligne->id_card;
            }
        }

            $cle  = 'cartes_vues_' . $idTheme;
            $vues = session()->get($cle) ?? [];

            // 3) Les cartes qu'il reste à voir
            $restantes = array_values(array_diff($idsCartes, $vues));

            // 4) Plus aucune carte : on efface la mémoire et on retourne aux thèmes
            if (empty($restantes)) {
                session()->remove($cle);

                return redirect()->to(base_url('selectionTheme'));
            }

            // 5) On tire une carte au hasard parmi celles qui restent
            $idCarte = $restantes[array_rand($restantes)];
            $carte   = $modele->getQuestionParId($idCarte);

            // 6) On la note comme vue
            $vues[] = $idCarte;
            session()->set($cle, $vues);

            return view('header')
                . view('flashcard/apprend', [
                    'carte'   => $modele->getQuestionParId($idCarte),
                    'theme'   => $modele->getTheme($idTheme),    // <- celle qui manque
                    'idTheme' => $idTheme,
                    'numero'  => count($vues),
                    'total'   => count($idsCartes),
                ])
                . view('footer');
        }


}

