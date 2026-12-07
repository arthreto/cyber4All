<?php

namespace App\Controllers\admin;

use App\Entities\QuestionForm;
use App\Models\ExtraitModel;
use App\Models\QuestionModel;
use App\Models\QuizModel;
use App\Models\QuizQuestionModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Ce controller gère les questions de l'Espace compréhension SIO (administration)
 *
 * @since 2.0.0
 * @package Cyber4all
 * @author Arthur
 */
class AdminQuestionController extends AdminController
{
    protected QuizModel $quiz_model;
    protected QuestionModel $question_model;
    protected QuizQuestionModel $quizQuestion_model;
    protected ExtraitModel $extrait_model;

    public function __construct()
    {
        parent::__construct();

        $this->quiz_model = new QuizModel();
        $this->question_model = new QuestionModel();
        $this->quizQuestion_model = new QuizQuestionModel();
        $this->extrait_model = new ExtraitModel();
    }

    /**
     * Liste des questions : filtre par thème, tri et pagination.
     *
     * @return string
     *
     * @author Arthur
     */
    public function index()
    {
        $base = 'floribondant/theme';

        $colonnes = [
            'libelle'       => ['entete' => 'Énoncé', 'phrase' => 'par énoncé', 'asc' => 'de A à Z', 'desc' => 'de Z à A'],
            'quiz'          => ['entete' => 'Quiz'],
            'bonne_reponse' => ['entete' => 'Réponse', 'phrase' => 'par bonne réponse', 'asc' => 'Faux d\'abord', 'desc' => 'Vrai d\'abord'],
            'actif'         => ['entete' => 'Active'],
            'date_modif'    => ['entete' => 'Dernière modification', 'phrase' => 'par date de modification', 'asc' => 'de la plus ancienne à la plus récente', 'desc' => 'de la plus récente à la plus ancienne'],
        ];

        $themeSelect = get_int('id_theme', -1);

        $tri = $this->request->getGet('tri');
        if (! in_array($tri, ['libelle', 'bonne_reponse', 'date_modif'], true)) {
            $tri = null;
        }

        $ordre = 'asc';
        if ($this->request->getGet('ordre') === 'desc') {
            $ordre = 'desc';
        }

        if ($themeSelect > 0) {
            $questions = $this->question_model->getQuestionsByTheme($themeSelect);
        } else {
            $questions = $this->question_model->getAllQuestions();
        }


        if ($tri !== null) {
            $collator = new \Collator('fr_FR');

            usort($questions, function (array $a, array $b) use ($tri, $ordre, $collator): int {
                $valeurA = (string) $a[$tri];
                $valeurB = (string) $b[$tri];


                if ($tri === 'date_modif') {
                    $valeurA = (string) ($a['date_modif'] ?? $a['date_ajout']);
                    $valeurB = (string) ($b['date_modif'] ?? $b['date_ajout']);
                }

                $resultat = $collator->compare($valeurA, $valeurB);

                // Ordre décroissant
                if ($ordre === 'desc') {
                    $resultat = -$resultat;
                }

                return $resultat;
            });
        }

        // Dernière question enregistrée en premier, inactives à la fin
        $idNouveau = (int) ($this->session->getFlashdata('id_nouveau') ?? 0);
        $questions = $this->ordonnerListe($questions, $idNouveau);
        $parPage = 20;
        $totalQuestions = count($questions);
        $nbPages = max(1, (int) ceil($totalQuestions / $parPage));

        $page = get_int('page', 1);
        if ($page < 1) {
            $page = 1;
        }
        if ($page > $nbPages) {
            $page = $nbPages;
        }

        // Liens pour la vue
        $parametresTri = [];
        if ($tri !== null) {
            $parametresTri = ['tri' => $tri, 'ordre' => $ordre];
        }
        $parametresTheme = [];
        if ($themeSelect > 0) {
            $parametresTheme = ['id_theme' => $themeSelect];
        }

        $this->session->remove('questionForm');

        $questionList = array_slice($questions, ($page - 1) * $parPage, $parPage);

        // Raisons de non-réactivation des questions inactives
        $raisonsReactivation = [];
        foreach ($questionList as $question) {
            if ((int) ($question['actif'] ?? 1) !== 1) {
                $raisonsReactivation[(int) $question['id']] = $this->raisonNonReactivable($question);
            }
        }

        $data = [
            'onglet'         => 'questions',
            'themeSelect'    => $themeSelect,
            'questionList'   => $questionList,
            'raisonsReactivation' => $raisonsReactivation,
            'idNouveau'      => $idNouveau,
            'totalQuestions' => $totalQuestions,
            'filtreThemes'   => $this->filtreThemes($base, $this->theme_model->getAllThemes(), $themeSelect, $parametresTri),
            'colonnes'       => $this->colonnesTri($base, $colonnes, $tri, $ordre, $parametresTheme),
            'messageTri'     => $this->messageTri('Questions triées', $colonnes, $tri, $ordre),
            'urlSansTri'     => $this->adresseListe($base, $parametresTheme),
            'pages'          => $this->pagesListe($base, $nbPages, $page, $parametresTheme + $parametresTri),
        ];

        return view('header')
            . view('notice')
            . view('admin/tracabilite/onglets', $data)
            . view('admin/tracabilite/adminQuestions', $data)
            . view('footer');
    }

    /**
     * Désactivation d'une question : elle n'est plus proposée, ses liaisons avec les quiz sont gardées.
     *
     * @param int $idQuestion Identifiant de la question à désactiver
     * @return RedirectResponse Retour à la liste des questions
     *
     * @author Arthur
     */
    public function desactiverQuestion(int $idQuestion)
    {
        // Désactivation uniquement en POST
        if (! $this->request->is('post')) {
            return redirect()->to(base_url('floribondant/theme'));
        }

        $question = $this->question_model->find($idQuestion);

        if ($question === null) {
            return redirect()->to(base_url('floribondant/theme'))
                ->with('error', 'Cette question n\'existe pas.');
        }

        // Quiz actifs de la question, avant sa désactivation
        $quizActifsAvant = $this->quizQuestion_model->getIdsQuizActifsByIds(
            $this->quizQuestion_model->getIdsQuizByQuestion($idQuestion)
        );

        // Les liaisons avec les quiz sont gardées pour une réactivation
        // (le trigger trig_after_update_question désactive les quiz devenus incomplets)
        if (! $this->question_model->updateQuestion(['actif' => 0], $idQuestion)) {
            return redirect()->to(base_url('floribondant/theme'))
                ->with('error', "La question n'a pas pu être désactivée. Veuillez réessayer.");
        }

        // Quiz désactivés par la base
        $quizDesactives = $this->quizQuestion_model->getTitresQuizInactifsByIds($quizActifsAvant);

        helper('text');
        $debutLibelle = character_limiter($question['libelle'], 30, '…');

        return redirect()->to(base_url('floribondant/theme'))
            ->with('success', 'Question « ' . $debutLibelle . ' » désactivée : elle est rangée à la fin de la liste.'
                . $this->messageQuizDesactives($quizDesactives));
    }

    /**
     * Suppression définitive d'une question désactivée.
     *
     * @param int $idQuestion Identifiant de la question à supprimer
     * @return RedirectResponse Retour à la liste des questions
     *
     * @author Raphael Bierlaire
     */
    public function supprimerQuestion(int $idQuestion)
    {
        // Suppression uniquement en POST
        if (! $this->request->is('post')) {
            return redirect()->to(base_url('floribondant/theme'));
        }

        $question = $this->question_model->find($idQuestion);

        if ($question === null) {
            return redirect()->to(base_url('floribondant/theme'))
                ->with('error', 'Cette question n\'existe pas.');
        }

        // Seule une question désactivée peut être supprimée
        if ((int) ($question['actif'] ?? 1) === 1) {
            return redirect()->to(base_url('floribondant/theme'))
                ->with('error', 'Désactivez la question avant de la supprimer définitivement.');
        }

        if (! $this->question_model->deleteQuestionById($idQuestion)) {
            return redirect()->to(base_url('floribondant/theme'))
                ->with('error', "La question n'a pas pu être supprimée. Veuillez réessayer.");
        }

        if (! empty($question['image'])) {
            $this->supprimerImageInutilisee((string) $question['image']);
        }

        helper('text');
        $debutLibelle = character_limiter($question['libelle'], 30, '…');

        return redirect()->to(base_url('floribondant/theme'))
            ->with('success', 'Question « ' . $debutLibelle . ' » supprimée définitivement.');
    }

    /**
     * Réactivation d'une question désactivée : la base refuse une question dont l'extrait est désactivé.
     *
     * @param int $idQuestion Identifiant de la question à réactiver
     * @return RedirectResponse Retour à la liste des questions
     *
     * @author Raphael Bierlaire
     */
    public function reactiverQuestion(int $idQuestion)
    {
        if ($this->question_model->find($idQuestion) === null) {
            return redirect()->to(base_url('floribondant/theme'))
                ->with('error', 'Cette question n\'existe pas.');
        }

        if (! $this->question_model->updateQuestion(['actif' => 1], $idQuestion)) {
            return redirect()->to(base_url('floribondant/theme'))
                ->with('error', $this->erreurBase("La question n'a pas pu être réactivée. Veuillez réessayer.")['enregistrement']);
        }

        return redirect()->to(base_url('floribondant/theme'))
            ->with('id_nouveau', $idQuestion)
            ->with('success', 'Question réactivée : elle est de nouveau proposée dans ses quiz actifs.');
    }

    /**
     * Raison qui empêche de réactiver une question inactive (affichée sur le bouton « Réactiver »).
     *
     * @param array $question Question de la liste
     * @return string|null Raison du refus, ou null
     *
     * @author Raphael Bierlaire
     */
    private function raisonNonReactivable(array $question): ?string
    {
        if (empty($question['id_extrait'])) {
            return null;
        }

        $extrait = $this->extrait_model->find((int) $question['id_extrait']);

        if ($extrait !== null && (int) $extrait['actif'] !== 1) {
            return "son extrait « " . $extrait['titre'] . " » est désactivé : réactivez l'extrait, ou modifiez la question pour en changer.";
        }

        return null;
    }

    /**
     * Phrase à ajouter au message de succès quand des quiz ont été désactivés.
     *
     * @param array $titres Titres des quiz désactivés
     * @return string Phrase, ou chaîne vide
     *
     * @author Raphael Bierlaire
     */
    private function messageQuizDesactives(array $titres): string
    {
        if ($titres === []) {
            return '';
        }

        $noms = '« ' . implode(' », « ', $titres) . ' »';

        return count($titres) > 1
            ? ' Ces quiz n\'ont plus assez de questions et sont désactivés : ' . $noms . '.'
            : ' Ce quiz n\'a plus assez de questions et est désactivé : ' . $noms . '.';
    }

    /**
     * Ajout ou modification d'une question.
     *
     * @param int|null $idQuestionModif Question à modifier, null pour un ajout
     * @return mixed
     *
     * @author Arthur
     */
    public function ajouterQuestion(?int $idQuestionModif = null)
    {
        // Par modal ?
        $modal = $this->request->getGet('modal') === '1';

        // Modal ouvert depuis un quiz : la question prend le thème du quiz et n'est créée que pour ce quiz
        $idThemeModal = $modal ? (int) $this->request->getGet('id_theme') : 0;
        $titreQuizModal = $modal ? trim((string) $this->request->getGet('quiz_titre')) : '';

        // Question introuvable
        if ($idQuestionModif !== null && $this->question_model->find($idQuestionModif) === null) {
            throw PageNotFoundException::forPageNotFound('Question introuvable');
        }

        $form = $this->session->get('questionForm');

        // Verifié ajout ou modification
        if ($form !== null && (int) ($form->modifier ?? 0) !== (int) ($idQuestionModif ?? 0)) {
            $form = null;
        }

        // Ouvrir le modal
        if ($modal && ! $this->request->is('post')) {
            $form = null;
        }

        if ($form === null) {
            $form = new QuestionForm();


            if ($idQuestionModif !== null) {
                $question = $this->question_model->find($idQuestionModif);

                if ($question !== null) {
                    $form->fill($question);
                    $form->modifier = $idQuestionModif;

                    if (! empty($question['id_extrait'])) {
                        $form->extrait_mode = 'existant';
                    } else {
                        $form->extrait_mode = 'aucun';
                    }

                    $form->quiz = $this->quizQuestion_model->getIdsQuizByQuestion($idQuestionModif);
                }
            }
        }

        $errors = [];
        $themeList = $this->theme_model->getAllThemes();
        // Extraits actifs et extrait actuel de la question
        $idExtraitActuel = null;
        if (! empty($form->modifier)) {
            $questionActuelle = $this->question_model->find((int) $form->modifier);
            $idExtraitActuel = empty($questionActuelle['id_extrait']) ? null : (int) $questionActuelle['id_extrait'];
        }
        $extraitList = $this->extrait_model->getAllExtraits($idExtraitActuel);

        if ($this->request->is('post')) {
            $post = $this->request->getPost();

            unset($post['quiz'], $post['image'], $post['image_envoyee']);

            $form->fill($post);

            $form->quiz = array_values((array) ($this->request->getPost('quiz') ?? []));
        }

        // Modal : thème du quiz imposé, et aucun autre quiz (la question est
        // ajoutée au quiz en cours, puis liée à l'enregistrement du quiz)
        if ($modal && $idQuestionModif === null) {
            if ($idThemeModal > 0) {
                $form->id_theme = $idThemeModal;
            }
            $form->quiz = [];
        }

        if ($this->request->is('post')) {
            $erreurImage = $this->gererImage($form);
            if ($erreurImage !== null) {
                $errors['image'] = $erreurImage;
            }

            $action = (string) $this->request->getPost('action');

            if ($action === 'enregistrer') {
                $idTheme = (int) $form->id_theme;
                $typeTheme = '';
                foreach ($themeList as $theme) {
                    if ((int) $theme->id === $idTheme) {
                        $typeTheme = $theme->nom;
                    }
                }
                $idsExtraitsTheme = [];
                foreach ($extraitList as $extrait) {
                    if ($extrait['type'] === $typeTheme) {
                        $idsExtraitsTheme[] = $extrait['id'];
                    }
                }

                $formData = [
                    'id_theme'        => (string) ($form->id_theme ?? ''),
                    'libelle'         => $this->request->getPost('libelle') ?? '',
                    'image'           => (string) ($form->image ?? ''),
                    'extrait_mode'    => $form->extrait_mode ?? 'aucun',
                    'id_extrait'      => $form->id_extrait ?? '',
                    'extrait_titre'   => $form->extrait_titre ?? '',
                    'extrait_type'    => $typeTheme,
                    'extrait_contenu' => $form->extrait_contenu ?? '',
                    'bonne_reponse'   => $this->request->getPost('bonne_reponse'),
                    'explication'     => $this->request->getPost('explication') ?? '',
                    'actif'           => $this->request->getPost('actif') ?? '0',
                ];

                $idsThemes = array_column($themeList, 'id');

                $rules = [
                    'id_theme' => [
                        'label' => 'Thème',
                        'rules' => 'required|in_list[' . implode(',', $idsThemes) . ']',
                        'errors' => [
                            'required' => 'Veuillez choisir un thème.',
                            'in_list' => "Le thème choisi n'existe pas.",
                        ],
                    ],
                    'libelle' => [
                        'label' => 'Énoncé',
                        'rules' => 'required|min_length[3]|max_length[1000]',
                        'errors' => [
                            'required' => 'Veuillez renseigner un énoncé.',
                            'min_length' => 'L’énoncé doit contenir au moins 3 caractères.',
                            'max_length' => 'L’énoncé ne peut pas dépasser 1000 caractères.',
                        ],
                    ],
                    'extrait_mode' => [
                        'label' => 'Extrait',
                        'rules' => 'required|in_list[aucun,existant,nouveau]',
                        'errors' => [
                            'required' => 'Veuillez choisir une option pour l’extrait.',
                            'in_list' => 'L’option choisie pour l’extrait est invalide.',
                        ],
                    ],
                    'bonne_reponse' => [
                        'label' => 'Bonne réponse',
                        'rules' => 'required|in_list[0,1]',
                        'errors' => [
                            'required' => 'Veuillez sélectionner une bonne réponse.',
                            'in_list' => 'La réponse doit être Vrai ou Faux.',
                        ],
                    ],
                    'explication' => [
                        'label' => 'Explication',
                        'rules' => 'required|min_length[3]|max_length[5000]',
                        'errors' => [
                            'required' => 'Veuillez renseigner une explication.',
                            'min_length' => 'L’explication doit contenir au moins 3 caractères.',
                            'max_length' => 'L’explication ne peut pas dépasser 5000 caractères.',
                        ],
                    ],
                    'actif' => [
                        'label' => 'Statut',
                        'rules' => 'required|in_list[0,1]',
                        'errors' => [
                            'required' => 'Veuillez définir le statut de la question.',
                            'in_list' => 'Le statut de la question est invalide.',
                        ],
                    ],
                ];

                if ($formData['extrait_mode'] === 'existant') {
                    $rules['id_extrait'] = [
                        'label' => 'Extrait',
                        'rules' => 'required|in_list[' . implode(',', $idsExtraitsTheme) . ']',
                        'errors' => [
                            'required' => 'Veuillez choisir un extrait existant.',
                            'in_list' => 'L’extrait choisi n’appartient pas au thème de la question.',
                        ],
                    ];
                } elseif ($formData['extrait_mode'] === 'nouveau') {
                    $rules['extrait_titre'] = [
                        'label' => 'Titre de l’extrait',
                        'rules' => 'required|max_length[50]',
                        'errors' => [
                            'required' => 'Veuillez renseigner le titre de l’extrait.',
                            'max_length' => 'Le titre de l’extrait ne peut pas dépasser 50 caractères.',
                        ],
                    ];
                    $rules['extrait_type'] = [
                        'label' => 'Type de l’extrait',
                        'rules' => 'required|in_list[' . implode(',', array_keys(ExtraitModel::TYPES)) . ']',
                        'errors' => [
                            'required' => 'Veuillez d’abord choisir le thème de la question.',
                            'in_list' => 'Aucun type d’extrait ne correspond au thème choisi.',
                        ],
                    ];
                    $rules['extrait_contenu'] = [
                        'label' => 'Contenu de l’extrait',
                        'rules' => 'required|max_length[5000]',
                        'errors' => [
                            'required' => 'Veuillez renseigner le contenu de l’extrait.',
                            'max_length' => 'Le contenu de l’extrait ne peut pas dépasser 5000 caractères.',
                        ],
                    ];
                }

                if (! $this->validateData($formData, $rules)) {
                    $errors = array_merge($errors, $this->validator->getErrors());
                }

                // Énoncé et titre d'extrait uniques, extrait actif, thème et places des quiz : vérifiés par la base
                if (empty($errors)) {
                    $estModification = ! empty($form->modifier);

                    // Image de la question avant l'enregistrement (supprimée du disque si elle est remplacée ou retirée)
                    $imageAvant = $estModification
                        ? (string) ($this->question_model->find((int) $form->modifier)['image'] ?? '')
                        : '';

                    // Quiz de la question avant l'enregistrement
                    $quizAvant = $estModification
                        ? $this->quizQuestion_model->getIdsQuizByQuestion((int) $form->modifier)
                        : [];

                    // Quiz actifs avant l'enregistrement : la base désactive ceux qui deviennent incomplets
                    $quizActifsAvant = $this->quizQuestion_model->getIdsQuizActifsByIds($quizAvant);

                    $db = \Config\Database::connect('tracabilite');
                    $db->transBegin();

                    $idExtrait = null;

                    if ($formData['extrait_mode'] === 'existant') {
                        $idExtrait = (int) $formData['id_extrait'];
                    } elseif ($formData['extrait_mode'] === 'nouveau') {
                        $idExtrait = $this->extrait_model->insertExtrait([
                            'titre'   => $formData['extrait_titre'],
                            'type'    => $formData['extrait_type'],
                            'contenu' => $formData['extrait_contenu'],
                        ]);
                    }

                    $idQuestion = false;

                    if ($idExtrait !== false) {
                        $formData['id_extrait'] = $idExtrait;

                        if ($estModification) {
                            // Retire d'abord la question des quiz décochés : la base refuse
                            // un changement de thème tant qu'elle est dans des quiz de l'ancien thème
                            if ($this->quizQuestion_model->updateLiaisons((int) $form->modifier, array_intersect($quizAvant, $form->quiz))
                                && $this->question_model->updateQuestion($formData, (int) $form->modifier)) {
                                $idQuestion = (int) $form->modifier;
                            }
                        } else {
                            $idQuestion = $this->question_model->insertQuestion($formData);
                        }
                    }

                    if ($idQuestion !== false
                        && $this->quizQuestion_model->updateLiaisons($idQuestion, $form->quiz)) {
                        $db->transCommit();
                        $this->session->remove('questionForm');

                        if ($imageAvant !== '' && $imageAvant !== $formData['image']) {
                            $this->supprimerImageInutilisee($imageAvant);
                        }

                        // Quiz désactivés par la base (devenus incomplets)
                        $quizDesactives = $this->quizQuestion_model->getTitresQuizInactifsByIds($quizActifsAvant);


                        if ($modal) {
                            return view('admin/tracabilite/modalDebut')
                                . view('admin/tracabilite/questionEnregistree', [
                                    'question' => [
                                        'id'            => $idQuestion,
                                        'libelle'       => $formData['libelle'],
                                        'bonne_reponse' => (string) $formData['bonne_reponse'],
                                        'id_theme'      => (int) $formData['id_theme'],
                                        'quiz'          => array_map('intval', $form->quiz),
                                    ],
                                ])
                                . view('admin/tracabilite/modalFin');
                        }

                        return redirect()->to(base_url('floribondant/theme'))
                            ->with('id_nouveau', $idQuestion)
                            ->with('success', ($estModification
                                ? 'Question modifiée avec succès !'
                                : 'Question créée avec succès !')
                                . $this->messageQuizDesactives($quizDesactives));
                    }

                    // Message du refus de la base, lu avant le rollback qui l'efface
                    $errors = $this->erreurBase(
                        "La question n'a pas pu être enregistrée. Veuillez réessayer.",
                        ['uq_question_libelle' => 'libelle', 'uq_extrait_titre' => 'extrait_titre', 'question_theme_id_fk' => 'id_theme']
                    );
                    $db->transRollback();
                }
            }

            $this->session->set('questionForm', $form);
        }


        $themeChoisi = $form->id_theme ?? 0;
        $idExtraitChoisi = $form->id_extrait ?? '';

        $quizCoches = [];
        foreach ($form->quiz ?? [] as $idQuiz) {
            $quizCoches[] = $idQuiz;
        }

        // Extraits triés par titre
        usort($extraitList, function (array $a, array $b): int {
            return strcasecmp($a['titre'], $b['titre']);
        });

        $blocsThemes = [];

        foreach ($themeList as $theme) {
            $bloc = [
                'id'       => (int) $theme->id,
                'nom'      => $theme->nom,
                'choisi'   => (int) $theme->id === $themeChoisi,
                'quiz'     => [],
                'extraits' => [],
            ];


            foreach ($this->quiz_model->getAllQuizByTheme((int) $theme->id) as $quiz) {
                $bloc['quiz'][] = [
                    'id'    => $quiz->id,
                    'titre' => $quiz->titre,
                    'coche' => in_array($quiz->id, $quizCoches, true),
                    'actif' => $quiz->actif === 1,
                ];
            }

            $typeTheme = $theme->nom;

            foreach ($extraitList as $extrait) {
                if ($extrait['type'] !== $typeTheme) {
                    continue;
                }

                $debut = preg_replace('/\s+/u', ' ', (string) $extrait['contenu']);
                $debut = mb_strimwidth(trim($debut), 0, 160, '…');

                $bloc['extraits'][] = [
                    'id'      => $extrait['id'],
                    'titre'   => $extrait['titre'],
                    'contenu' => $extrait['contenu'],
                    'debut'   => $debut,
                    'choisi'  => $extrait['id'] === $idExtraitChoisi,
                    'actif'   => $extrait['actif'],
                ];
            }

            $blocsThemes[] = $bloc;
        }

        $data = [
            'form'         => $form,
            'blocsThemes'  => $blocsThemes,
            'errors'       => $errors,
            'modal'        => $modal,
            'idThemeModal' => $idThemeModal,
            'titreQuizModal' => $titreQuizModal,
        ];

        if ($modal) {
            return view('admin/tracabilite/modalDebut')
                . view('admin/tracabilite/formQuestion', $data)
                . view('admin/tracabilite/modalFin');
        }

        return view('header')
            . view('notice')
            . view('admin/tracabilite/formQuestion', $data)
            . view('footer');
    }

    /**
     * Envoi ou retrait de l'image de la question.
     *
     * @param QuestionForm $form Formulaire en cours
     * @return string|null Message d'erreur, ou null
     *
     * @author Arthur
     */
    private function gererImage(QuestionForm $form): ?string
    {
        $dossier = FCPATH . 'images/questions/';

        // Supprime l'image envoyée pendant la saisie
        $oublierImageEnvoyee = function () use ($form, $dossier): void {
            $envoyee = $form->image_envoyee ?? '';
            if ($envoyee !== '' && is_file($dossier . $envoyee)) {
                unlink($dossier . $envoyee);
            }
            $form->image_envoyee = null;
        };

        if ($this->request->getPost('retirer_image') === '1') {
            $oublierImageEnvoyee();
            $form->image = '';
        }

        // Aucun fichier choisi
        $fichier = $this->request->getFile('fichier_image');
        if ($fichier === null || $fichier->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        // Validation du fichier
        $validation = service('validation', null, false);
        $validation->setRules([
            'fichier_image' => [
                'label'  => 'Image',
                'rules'  => [
                    'uploaded[fichier_image]',
                    'is_image[fichier_image]',
                    'mime_in[fichier_image,image/png,image/jpeg,image/webp]',
                    'ext_in[fichier_image,png,jpg,jpeg,webp]',
                    'max_size[fichier_image,2048]',
                ],
                'errors' => [
                    'uploaded' => 'L’image n’a pas pu être envoyée (2 Mo au maximum).',
                    'is_image' => 'Le fichier choisi n’est pas une image.',
                    'mime_in'  => 'L’image doit être au format PNG, JPG ou WEBP.',
                    'ext_in'   => 'L’image doit être au format PNG, JPG ou WEBP.',
                    'max_size' => 'L’image ne peut pas dépasser 2 Mo.',
                ],
            ],
        ]);

        if (! $validation->withRequest($this->request)->run()) {
            return $validation->getError('fichier_image');
        }

        // Enregistrement sous un nom aléatoire
        $nom = $fichier->getRandomName();
        if (! $fichier->move($dossier, $nom) || ! $fichier->hasMoved()) {
            return 'L’image n’a pas pu être enregistrée. Veuillez réessayer.';
        }

        $oublierImageEnvoyee();
        $form->image = $nom;
        $form->image_envoyee = $nom;

        return null;
    }

    /**
     * Supprime du disque une image qui n'est plus utilisée par aucune question.
     *
     * @param string $image Nom du fichier dans public/images/questions/
     * @return void
     */
    private function supprimerImageInutilisee(string $image): void
    {
        $image = basename($image);
        $chemin = FCPATH . 'images/questions/' . $image;

        if ($image === '' || ! is_file($chemin)) {
            return;
        }

        // Une autre question peut encore l'utiliser
        if ($this->question_model->where('image', $image)->countAllResults() > 0) {
            return;
        }

        if (! unlink($chemin)) {
            log_message('warning', 'Image de question non supprimée : ' . $image);
        }
    }
}
