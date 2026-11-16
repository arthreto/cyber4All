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
    public function sexercer(): string
    {

        return view('header')
            . view('flashcard/exerce')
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

