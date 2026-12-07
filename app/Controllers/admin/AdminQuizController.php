<?php

namespace App\Controllers\admin;

use App\Entities\QuizForm;
use App\Models\QuestionModel;
use App\Models\QuizModel;
use App\Models\QuizQuestionModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Ce controller gère les quiz de l'Espace compréhension SIO (administration)
 *
 * @since 2.0.0
 * @package Cyber4all
 * @author Arthur
 */
class AdminQuizController extends AdminController
{
    protected QuizModel $quiz_model;
    protected QuestionModel $question_model;
    protected QuizQuestionModel $quizQuestion_model;

    public function __construct()
    {
        parent::__construct();

        $this->quiz_model = new QuizModel();
        $this->question_model = new QuestionModel();
        $this->quizQuestion_model = new QuizQuestionModel();
    }

    /**
     * Liste des quiz filtre par thème, tri et pagination.
     *
     * @return string
     * @author Arthur
     */
    public function index()
    {
        $base = 'floribondant/theme/quiz';

        $colonnes = [
            'titre'        => ['entete' => 'Titre', 'phrase' => 'par titre', 'asc' => 'de A à Z', 'desc' => 'de Z à A'],
            'theme_nom'    => ['entete' => 'Thème'],
            'nb_questions' => ['entete' => 'Questions', 'phrase' => 'par nombre de questions', 'asc' => 'du plus petit au plus grand', 'desc' => 'du plus grand au plus petit'],
            'actif'        => ['entete' => 'Actif'],
        ];

        $themeSelect = get_int('id_theme', -1);

        $tri = $this->request->getGet('tri');
        if (! in_array($tri, ['titre', 'nb_questions'], true)) {
            $tri = null;
        }

        $ordre = 'asc';
        if ($this->request->getGet('ordre') === 'desc') {
            $ordre = 'desc';
        }

        // Quiz du thème choisi
        $quizList = $this->quiz_model->getQuizAdmin($themeSelect);

        if ($tri !== null) {
            $collator = new \Collator('fr_FR');

            usort($quizList, function ($a, $b) use ($tri, $ordre, $collator) {

                if ($tri == 'nb_questions' || $tri == 'actif') {
                    $valeurA = (int) $a[$tri];
                    $valeurB = (int) $b[$tri];

                    if ($valeurA < $valeurB) {
                        $resultat = -1;
                    } elseif ($valeurA > $valeurB) {
                        $resultat = 1;
                    } else {
                        $resultat = 0;
                    }

                } else {
                    $resultat = $collator->compare($a[$tri], $b[$tri]);
                }

                if ($ordre == 'desc') {
                    $resultat = -$resultat;
                }

                return $resultat;
            });
        }

        // Dernier quiz enregistré en premier, inactifs à la fin
        $idNouveau = (int) ($this->session->getFlashdata('id_nouveau') ?? 0);
        $quizList = $this->ordonnerListe($quizList, $idNouveau);
        $parPage = 20;
        $totalQuiz = count($quizList);
        $nbPages = max(1, (int) ceil($totalQuiz / $parPage));

        $page = get_int('page', 1);
        if ($page < 1) {
            $page = 1;
        }
        if ($page > $nbPages) {
            $page = $nbPages;
        }

        $parametresTri = [];
        if ($tri !== null) {
            $parametresTri = ['tri' => $tri, 'ordre' => $ordre];
        }
        $parametresTheme = [];
        if ($themeSelect > 0) {
            $parametresTheme = ['id_theme' => $themeSelect];
        }

        $quizPage = array_slice($quizList, ($page - 1) * $parPage, $parPage);

        // Raisons de non-réactivation des quiz inactifs : il leur manque des questions actives
        // (nb_questions : questions actives, nb_prevu : nombre prévu)
        $raisonsReactivation = [];
        foreach ($quizPage as $quiz) {
            if ((int) $quiz['actif'] !== 1 && (int) $quiz['nb_questions'] < (int) $quiz['nb_prevu']) {
                $raisonsReactivation[(int) $quiz['id']] = 'il n\'a que ' . $quiz['nb_questions'] . ' question(s) active(s) sur '
                    . $quiz['nb_prevu'] . ' : complétez-le.';
            }
        }

        $data = [
            'onglet'       => 'quiz',
            'themeSelect'  => $themeSelect,
            'quizList'     => $quizPage,
            'raisonsReactivation' => $raisonsReactivation,
            'idNouveau'    => $idNouveau,
            'totalQuiz'    => $totalQuiz,
            'filtreThemes' => $this->filtreThemes($base, $this->theme_model->getAllThemes(), $themeSelect, $parametresTri),
            'colonnes'     => $this->colonnesTri($base, $colonnes, $tri, $ordre, $parametresTheme),
            'messageTri'   => $this->messageTri('Quiz triés', $colonnes, $tri, $ordre),
            'urlSansTri'   => $this->adresseListe($base, $parametresTheme),
            'pages'        => $this->pagesListe($base, $nbPages, $page, $parametresTheme + $parametresTri),
        ];

        return view('header')
            . view('notice')
            . view('admin/tracabilite/onglets', $data)
            . view('admin/tracabilite/adminQuiz', $data)
            . view('footer');
    }

    /**
     * Désactivation d'un quiz : il n'est plus proposé, ses questions sont gardées.
     *
     * @param int $idQuiz Identifiant du quiz à désactiver
     * @return \CodeIgniter\HTTP\RedirectResponse Retour à la liste des quiz
     *
     * @author Arthur
     */
    public function desactiverQuiz(int $idQuiz)
    {
        // Désactivation uniquement en POST
        if (! $this->request->is('post')) {
            return redirect()->to(base_url('floribondant/theme/quiz'));
        }

        $quiz = $this->quiz_model->find($idQuiz);

        if ($quiz === null) {
            return redirect()->to(base_url('floribondant/theme/quiz'))
                ->with('error', 'Ce quiz n\'existe pas.');
        }

        // Désactivation, les questions du quiz sont gardées
        if (! $this->quiz_model->updateQuiz(['actif' => 0], $idQuiz)) {
            return redirect()->to(base_url('floribondant/theme/quiz'))
                ->with('error', "Le quiz n'a pas pu être désactivé. Veuillez réessayer.");
        }

        return redirect()->to(base_url('floribondant/theme/quiz'))
            ->with('success', 'Quiz « ' . $quiz->titre . ' » désactivé : il est rangé à la fin de la liste.');
    }

    /**
     * Suppression définitive d'un quiz désactivé.
     *
     * @param int $idQuiz Identifiant du quiz à supprimer
     * @return \CodeIgniter\HTTP\RedirectResponse Retour à la liste des quiz
     *
     * @author Raphael Bierlaire
     */
    public function supprimerQuiz(int $idQuiz)
    {
        // Suppression uniquement en POST
        if (! $this->request->is('post')) {
            return redirect()->to(base_url('floribondant/theme/quiz'));
        }

        $quiz = $this->quiz_model->find($idQuiz);

        if ($quiz === null) {
            return redirect()->to(base_url('floribondant/theme/quiz'))
                ->with('error', 'Ce quiz n\'existe pas.');
        }

        // Seul un quiz désactivé peut être supprimé
        if ((int) $quiz->actif === 1) {
            return redirect()->to(base_url('floribondant/theme/quiz'))
                ->with('error', 'Désactivez le quiz avant de le supprimer définitivement.');
        }

        if (! $this->quiz_model->deleteQuizById($idQuiz)) {
            return redirect()->to(base_url('floribondant/theme/quiz'))
                ->with('error', "Le quiz n'a pas pu être supprimé. Veuillez réessayer.");
        }

        return redirect()->to(base_url('floribondant/theme/quiz'))
            ->with('success', 'Quiz « ' . $quiz->titre . ' » supprimé définitivement. Ses questions sont gardées.');
    }

    /**
     * Réactivation d'un quiz désactivé : la base refuse un quiz incomplet.
     *
     * @param int $idQuiz Identifiant du quiz à réactiver
     * @return \CodeIgniter\HTTP\RedirectResponse Retour à la liste des quiz
     *
     * @author Raphael Bierlaire
     */
    public function reactiverQuiz(int $idQuiz)
    {
        if ($this->quiz_model->find($idQuiz) === null) {
            return redirect()->to(base_url('floribondant/theme/quiz'))
                ->with('error', 'Ce quiz n\'existe pas.');
        }

        if (! $this->quiz_model->updateQuiz(['actif' => 1], $idQuiz)) {
            return redirect()->to(base_url('floribondant/theme/quiz'))
                ->with('error', $this->erreurBase("Le quiz n'a pas pu être réactivé. Veuillez réessayer.")['enregistrement']);
        }

        return redirect()->to(base_url('floribondant/theme/quiz'))
            ->with('id_nouveau', $idQuiz)
            ->with('success', 'Quiz réactivé : il est de nouveau proposé sur la page des quiz.');
    }

    /**
     * Ajout ou modification d'un quiz.
     *
     * @param int|null $idQuizModif Quiz à modifier, null pour un ajout
     * @return mixed
     *
     * @author Arthur
     */
    public function ajouterQuiz(?int $idQuizModif = null)
    {
        $form = new QuizForm();

        if ($idQuizModif !== null) {
            $quiz = $this->quiz_model->find($idQuizModif);

            if ($quiz === null) {
                throw PageNotFoundException::forPageNotFound('Quiz introuvable');
            }

            $form->fill($quiz->toArray());
            $form->modifier = $idQuizModif;
            $form->questions = $this->quizQuestion_model->getIdsQuestionsByQuiz($idQuizModif);
        }

        $errors = [];

        if ($this->request->is('post') && $this->request->getPost('action') === 'enregistrer') {
            $post = $this->request->getPost();
            unset($post['questions'], $post['modifier']);
            $form->fill($post);


            $questionsCochees = [];
            foreach ((array) ($this->request->getPost('questions') ?? []) as $idQuestion) {
                $idQuestion = (string) $idQuestion;

                if (ctype_digit($idQuestion) && ! in_array($idQuestion, $questionsCochees, true)) {
                    $questionsCochees[] = $idQuestion;
                }
            }
            $form->questions = $questionsCochees;

            $formData = [
                'id_theme'    => $this->request->getPost('id_theme') ?? '',
                'titre'       => trim($this->request->getPost('titre') ?? ''),
                'description' => trim($this->request->getPost('description') ?? ''),
                'nb_questions' => $this->request->getPost('nb_questions') ?? '',
                'actif'       => $this->request->getPost('actif') ?? '0',
            ];

            $rules = [
                'id_theme' => [
                    'label' => 'Thème',
                    'rules' => 'required|is_natural_no_zero',
                    'errors' => [
                        'required' => 'Veuillez choisir un thème.',
                        'is_natural_no_zero' => 'Le thème choisi est invalide.',
                    ],
                ],
                'titre' => [
                    'label' => 'Titre',
                    'rules' => 'required|min_length[14]|max_length[50]',
                    'errors' => [
                        'required' => 'Veuillez renseigner un titre.',
                        'min_length' => 'Le titre doit contenir au moins 14 caractères.',
                        'max_length' => 'Le titre ne peut pas dépasser 50 caractères.',
                    ],
                ],
                'description' => [
                    'label' => 'Description',
                    'rules' => 'permit_empty|max_length[1000]',
                    'errors' => [
                        'max_length' => 'La description ne peut pas dépasser 1000 caractères.',
                    ],
                ],
                'nb_questions' => [
                    'label' => 'Nombre de questions',
                    'rules' => 'required|is_natural_no_zero|greater_than_equal_to[5]|less_than_equal_to[20]',
                    'errors' => [
                        'required' => 'Veuillez indiquer le nombre de questions du quiz.',
                        'is_natural_no_zero' => 'Le nombre de questions doit être un nombre entier.',
                        'greater_than_equal_to' => 'Le nombre de questions doit être d\'au moins 5.',
                        'less_than_equal_to' => 'Le nombre de questions ne peut pas dépasser 20.',
                    ],
                ],
                'actif' => [
                    'label' => 'Statut',
                    'rules' => 'required|in_list[0,1]',
                    'errors' => [
                        'required' => 'Veuillez définir le statut du quiz.',
                        'in_list' => 'Le statut du quiz est invalide.',
                    ],
                ],
            ];

            if (! $this->validateData($formData, $rules)) {
                $errors = $this->validator->getErrors();
            }

            // Thème, titre unique, nombre et thème des questions : vérifiés par la base
            if (empty($errors)) {
                $estModification = ! empty($form->modifier);

                $db = \Config\Database::connect('tracabilite');
                $db->transBegin();

                // Le quiz est enregistré inactif, puis activé une fois ses questions liées :
                // la base refuse un quiz actif incomplet.
                $activer = $formData['actif'] === '1';
                $formData['actif'] = '0';

                if ($estModification) {
                    // Retire d'abord les questions décochées : la base refuse un quiz qui change
                    // de thème ou de nombre de questions avec des questions qui ne conviennent plus
                    $questionsGardees = array_intersect($this->quizQuestion_model->getIdsQuestionsByQuiz((int) $form->modifier), $form->questions);

                    $idQuiz = $this->quizQuestion_model->updateLiaisonsQuiz((int) $form->modifier, $questionsGardees)
                        && $this->quiz_model->updateQuiz($formData, $form->modifier)
                        ? (int) $form->modifier
                        : false;
                } else {
                    $idQuiz = $this->quiz_model->insertQuiz($formData);
                }

                if ($idQuiz !== false
                    && $this->quizQuestion_model->updateLiaisonsQuiz($idQuiz, $form->questions)
                    && $db->transStatus()) {
                    $db->transCommit();

                    $message = $estModification ? 'Quiz modifié avec succès !' : 'Quiz créé avec succès !';

                    // Activation : si le quiz est incomplet, la base le refuse et il reste inactif
                    if ($activer && ! $this->quiz_model->updateQuiz(['actif' => 1], $idQuiz)) {
                        $message .= ' ' . $this->erreurBase('Il n\'a pas pu être activé.')['enregistrement'];
                    }

                    return redirect()->to(base_url('floribondant/theme/quiz'))
                        ->with('id_nouveau', $idQuiz)
                        ->with('success', $message);
                }

                // Message du refus de la base, lu avant le rollback qui l'efface
                $errors = $this->erreurBase(
                    "Le quiz n'a pas pu être enregistré. Veuillez réessayer.",
                    ['uq_quiz_titre' => 'titre', 'quiz_theme_id_fk' => 'id_theme']
                );
                $db->transRollback();
            }
        }

        $themeList = $this->theme_model->getAllThemes();

        $idsQuiz = [];
        foreach ($form->questions ?? [] as $idQuestion) {
            $idsQuiz[] = $idQuestion;
        }


        $questionsQuiz = [];
        if ($idsQuiz !== []) {
            $questionsQuiz = $this->question_model
                ->select('id, libelle, bonne_reponse, id_theme, actif')
                ->whereIn('id', $idsQuiz)
                ->orderBy('libelle', 'ASC')
                ->asArray()
                ->findAll();
        }

        $themeQuiz = (int) ($form->id_theme ?? 0);
        foreach ($questionsQuiz as $numero => $question) {
            $questionsQuiz[$numero]['autre_theme'] = $themeQuiz > 0 && $question['id_theme'] !== $themeQuiz;
        }


        $blocsThemes = [];
        foreach ($themeList as $theme) {
            $questionsAjout = [];
            foreach ($this->question_model->getQuestionsAdminByTheme((int) $theme->id) as $question) {
                if (! in_array($question['id'], $idsQuiz, true)) {
                    $questionsAjout[] = $question;
                }
            }

            $blocsThemes[] = [
                'id'        => (int) $theme->id,
                'nom'       => $theme->nom,
                'choisi'    => (int) $theme->id === $themeQuiz,
                'questions' => $questionsAjout,
            ];
        }

        // Raison qui empêche d'activer le quiz : il lui manque des questions
        $raisonActivation = null;
        if ($idQuizModif !== null && $quiz->actif !== 1 && count($form->questions) < (int) $quiz->nb_questions) {
            $raisonActivation = 'il n\'a que ' . count($form->questions) . ' question(s) sur ' . $quiz->nb_questions . ' : complétez-le.';
        }

        $data = [
            'form' => $form,
            'raisonActivation' => $raisonActivation,
            'themeList' => $themeList,
            'questionsQuiz' => $questionsQuiz,
            'blocsThemes' => $blocsThemes,
            'errors' => $errors,
        ];

        return view('header')
            . view('notice')
            . view('admin/tracabilite/formQuiz', $data)
            . view('footer');
    }
}