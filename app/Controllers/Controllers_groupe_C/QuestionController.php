<?php

namespace App\Controllers\Controllers_groupe_C;

use App\Controllers\BaseController;
use App\Models\Model_groupe_C\ModelQuiz;


class QuestionController extends BaseController
{
    private const CONCEPTS = [1, 2, 3, 4];

    private const NOMS = [
        1 => 'Disponibilité',
        2 => 'Intégrité',
        3 => 'Confidentialité',
        4 => 'Traçabilité',
    ];

    public function Demarrer()
    {
        $model = new \App\Models\Model_groupe_C\ModelQuiz();
        $total = $model->countAllResults();

        $duree = $this->request->getPost('duree');
        $nb    =  (int) $duree;
        $nb    = max(1, min($nb, $total));

        $ids = array_column($model->select('id')->orderBy('RAND()')->findAll($nb), 'id');

        session()->set('quiz', ['ids' => $ids, 'current' => 0, 'score' => 0]);

        return redirect()->to(base_url('quiz/question'));
    }

    // Les 4 id_concept possibles : 1 dispo, 2 inte, 3 conf, 4 Traca



    public function AfficherQuestion()
    {

        $quiz = session()->get('quiz');
        if (!$quiz) {
            return redirect()->to(base_url('quiz'));
        }

        // Quiz terminé : résultat
        if ($quiz['current'] >= count($quiz['ids'])) {
            session()->remove(['quiz', 'correction']);
            return view('header')
                . view('/groupe_c/dict/resultatQuiz', [
                    'score' => $quiz['score'],
                    'total' => count($quiz['ids']),
                ])
                . view('footer');
        }

        // 1. On crée les variables
        $model    = new ModelQuiz();
        $question = $model->questionAvecMot($quiz['ids'][$quiz['current']]);

        $total  = count($quiz['ids']);        // créé ici
        $numero = $quiz['current'] + 1;       // créé ici

        // 2. Puis on les utilise
        return view('header')
            . view('/groupe_c/dict/questionQuiz', [
                'question'  => $question,
                'numero'    => $numero,
                'total'     => $total,
                'restantes' => $total - $numero,
                'score'     => $quiz['score'],
            ])
            . view('footer');
    }

    public function Repondre()
    {


        $quiz = session()->get('quiz');
        if (!$quiz || $quiz['current'] >= count($quiz['ids'])) {
            return redirect()->to(base_url('quiz'));
        }

        $model    = new ModelQuiz();
        $idQ      = $quiz['ids'][$quiz['current']];
        $question = $model->questionAvecMot($idQ);
        $cc       = $model->conceptPourQuestion($idQ);

        $post = (array) $this->request->getPost('reponses');


// Aucune case cochée : on refuse et on revient à la question
        if (empty($post)) {
            return redirect()->to(base_url('quiz/question'));
        }
        // Mémorise la correction pour la page suivante
        $cochesIds = array_map('intval', $post);

        $bonnesIds = [];
        if ($cc) {
            if ((int) $cc['disponibilite'])   $bonnesIds[] = 1;
            if ((int) $cc['integrite'])       $bonnesIds[] = 2;
            if ((int) $cc['confidentialite']) $bonnesIds[] = 3;
            if ((int) $cc['tracabilite'])     $bonnesIds[] = 4;
        }

        #region Calcul des points
        $oublis  = array_diff($bonnesIds, $cochesIds);   //  réponses non cochées
        $erreurs = array_diff($cochesIds, $bonnesIds);   // mauvaises réponses cochées

        $points = 0.0;
        if ($cc && count($erreurs) === 0) {
            if (count($oublis) === 0) {
                $points = 1.0;          // parfait
            } elseif (count($oublis) === 1) {
                $points = 0.5;          // un seul oubli
            }
        }

        $quiz['score'] += $points;

// Pour l'affichage de la correction
        $partiel = ($points === 0.5);

        #endregion
        session()->set('correction', [
            'points'       => $points,
            'mot'         => $question['mot'],
            'question'    => $question['question'],
            'explication' => $question['explication'],
            'coches'      => $cochesIds,
            'bonnes'      => $bonnesIds,
            'partiel' => $partiel,
        ]);

        $quiz['current']++;
        session()->set('quiz', $quiz);

        return redirect()->to(base_url('quiz/correction'));
    }


    public function AfficherCorrection()
    {
        $quiz       = session()->get('quiz');          // crée $quiz
        $correction = session()->get('correction');    // crée $correction

        // Rien à corriger : retour à la question
        if (!$quiz || !$correction) {
            return redirect()->to(base_url('quiz/question'));
        }

        $total = count($quiz['ids']);
        $fait  = $quiz['current'];   // déjà incrémenté dans Repondre()

        return view('header')
            . view('/groupe_c/dict/correctionQuiz', [
                'correction' => $correction,
                'numero'     => $fait,
                'total'      => $total,
                'restantes'  => $total - $fait,
                'score'      => $quiz['score'],
                'fini'       => $fait >= $total,
            ])
            . view('footer');
    }
}