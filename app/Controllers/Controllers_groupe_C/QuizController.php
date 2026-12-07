<?php

namespace App\Controllers\Controllers_groupe_C;

use App\Controllers\BaseController;

class QuizController extends BaseController
{



        public function AfficherQuiz(): string
    {
        $model = new \App\Models\Model_groupe_C\ConceptCyberModel();

        $data = [
            'utilisateur' => session()->get('utilisateur'),
            'nbD' => $model->compterParPilier('disponibilite'),
            'nbI' => $model->compterParPilier('integrite'),
            'nbC' => $model->compterParPilier('confidentialite'),
            'nbT' => $model->compterParPilier('tracabilite'),
        ];

        return view('header')
            . view('/groupe_c/dict/quiz', $data)   // garde le nom de ta vue actuelle
            . view('footer');

    }

    public function Demarrer()
    {
        // 1) Seul un utilisateur connecté peut lancer un quiz (le verrou de la vue est cosmétique)
        if (! session()->has('utilisateur')) {
            return redirect()->to(base_url('connexion'));
        }

        // 2) Uniquement en POST (un accès direct par l'URL est refusé)
        if (! $this->request->is('post')) {
            return redirect()->to(base_url('quiz'));
        }

        // 3) Liste blanche stricte : seules 5, 10 et 15 sont acceptées
        $duree = $this->request->getPost('duree');
        if (! in_array($duree, ['5', '10', '15'], true)) {
            return redirect()->to(base_url('quiz'));
        }
        $nb = (int) $duree;

        $model = new \App\Models\Model_groupe_C\ModelQuiz();
        $total = $model->compterQuestions();

        // Aucune question disponible : retour à l'accueil
        if ($total === 0) {
            return redirect()->to(base_url('quiz'));
        }

        // Jamais plus de questions que disponibles
        $nb  = min($nb, $total);
        $ids = $model->tirerIds($nb);

        // Tout l'état du quiz reste côté serveur
        session()->set('quiz', ['ids' => $ids, 'current' => 0, 'score' => 0]);

        return redirect()->to(base_url('quiz/question'));
    }


}