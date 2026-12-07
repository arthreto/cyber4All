<?php

namespace App\Controllers;

use App\Models\IngeSocial\IngeSocialCoursModel;
use App\Models\IngeSocial\IngeSocialQuizIndiceModel;
use App\Models\IngeSocial\IngeSocialQuizReponseModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Contrôleur du module « Ingénierie sociale ».
 */
class IngeSocialeController extends BaseController
{
    private const NB_FAUSSES = 5;

    protected IngeSocialCoursModel $IngeSocialCoursModel;
    protected IngeSocialQuizIndiceModel $IngeSocialQuizIndiceModel;
    protected IngeSocialQuizReponseModel $IngeSocialQuizReponseModel;

    public function __construct()
    {
        $this->IngeSocialCoursModel = new IngeSocialCoursModel();
        $this->IngeSocialQuizIndiceModel = new IngeSocialQuizIndiceModel();
        $this->IngeSocialQuizReponseModel = new IngeSocialQuizReponseModel();
    }

    public function ChoixCoursInge(): string
    {
        $data = ['cours' => $this->IngeSocialCoursModel->getTitre()];
        return view('header')
            . view('ingeSocial/coursIngeSociale', $data)
            . view('footer');
    }

    public function afficherCours(int $id): string
    {
        $cours = $this->IngeSocialCoursModel->getCoursParId($id);

        if ($cours === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('header')
            . view('ingeSocial/coursdetails', ['cours' => $cours])
            . view('footer');
    }

    // Page de choix
    public function choix(): string
    {
        return view('header')
            . view('ingeSocial/choix')
            . view('footer');
    }

    public function cours(): string
    {
        return view('header')
            . view('ingeSocial/cours')
            . view('footer');
    }

    /**
     * Démarre une partie : tire un concept, ses indices et 5 faux concepts.
     * La bonne réponse et les indices restent en session, jamais dans le HTML.
     */
    public function quizInge(): string
    {
        $bonne = $this->IngeSocialQuizReponseModel->getReponseRand();

        if ($bonne === null) {
            throw new PageNotFoundException('Aucune question disponible');
        }

        $repId = (int) $bonne['id_rep'];

        $indices = array_column($this->IngeSocialQuizIndiceModel->getIndices($repId), 'libelle');

        if ($indices === []) {
            throw new PageNotFoundException('Aucun indice pour ce concept');
        }

        $fausses = $this->IngeSocialQuizReponseModel->getReponsesFausse($repId, self::NB_FAUSSES);

        // On n'envoie que id_rep et libelle (pas mot_cle)
        $propositions = array_merge(
            [['id_rep' => $repId, 'libelle' => $bonne['libelle']]],
            $fausses
        );
        shuffle($propositions);

        session()->set('quiz', [
            'rep_id'  => $repId,
            'indices' => $indices,
            'nb'      => 1, // nombre d'indices déjà dévoilés
        ]);

        return view('header')
            . view('ingeSocial/quizIngeSociale', [
                'premierIndice' => $indices[0],
                'totalIndices'  => count($indices),
                'propositions'  => $propositions,
            ])
            . view('footer');
    }

    /**
     * Appelée en AJAX quand le joueur clique sur un concept.
     */
    public function repondre()
    {
        $quiz = session()->get('quiz');

        if (!$quiz) {
            return $this->response->setStatusCode(400)
                ->setJSON(['erreur' => 'Aucune partie en cours']);
        }

        $choix = (int) $this->request->getPost('rep_id');

        // Bonne réponse
        if ($choix === $quiz['rep_id']) {
            return $this->terminerPartie($quiz['rep_id'], true);
        }

        // Mauvaise réponse : il reste des indices à dévoiler ?
        if ($quiz['nb'] < count($quiz['indices'])) {
            $quiz['nb']++;
            session()->set('quiz', $quiz);

            return $this->response->setJSON([
                'correct' => false,
                'fini'    => false,
                'numero'  => $quiz['nb'],
                'indice'  => $quiz['indices'][$quiz['nb'] - 1],
                'csrf'    => csrf_hash(),
            ]);
        }

        // Plus d'indices : perdu
        return $this->terminerPartie($quiz['rep_id'], false);
    }

    /**
     * Page de correction : le concept et ses indices.
     */
    public function bonneRep(): string
    {
        $repId = session()->get('quiz_resultat');

        if (!$repId) {
            return redirect()->to(base_url('ingeSocial/quiz'))->send() ? '' : '';
        }

        $data = [
            'concept' => $this->IngeSocialQuizReponseModel->find($repId),
            'indices' => $this->IngeSocialQuizIndiceModel->getIndices((int) $repId),
        ];

        return view('header')
            . view('ingeSocial/bonneRep', $data)
            . view('footer');
    }

    /**
     * Clôture la partie et mémorise le concept pour la page de correction.
     */
    private function terminerPartie(int $repId, bool $gagne)
    {
        session()->remove('quiz');
        session()->set('quiz_resultat', $repId);

        return $this->response->setJSON([
            'correct'      => $gagne,
            'fini'         => true,
            'bonne_rep_id' => $repId,
            'csrf'         => csrf_hash(),
        ]);
    }
//
//    public function detailQuizIngeSociale(): string|\CodeIgniter\HTTP\RedirectResponse
//    {
//        $repId = session()->get('quiz_resultat');
//
//        if (!$repId) {
//            return redirect()->to(base_url('ingeSocial/quiz'));
//        }
//
//        $data = [
//            'concept' => $this->IngeSocialQuizReponseModel->find($repId),
//            'indices' => $this->IngeSocialQuizIndiceModel->getIndices((int) $repId),
//        ];
//
//        return view('header')
//            . view('ingeSocial/detailQuizIngeSociale', $data)
//            . view('footer');
//    }

    public function detailQuizIngeSociale(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $repId = session()->get('quiz_resultat');

        if (!$repId) {
            return redirect()->to(base_url('ingeSocial/quiz'));
        }

        $data = [
            'concept' => $this->IngeSocialQuizReponseModel->find($repId),
            'indices' => $this->IngeSocialQuizIndiceModel->getIndices((int) $repId),
            'cours'   => $this->IngeSocialQuizReponseModel->getCoursParReponse((int) $repId),
        ];

        return view('header')
            . view('ingeSocial/detailQuizIngeSociale', $data)
            . view('footer');
    }
}