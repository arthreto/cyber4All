<?php

namespace App\Controllers;

use App\Models\QuestionModel;
use App\Models\QuizModel;
use App\Models\ReponseModel;
use App\Models\ThemeModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Ce controller permet l'affichage des quiz Vrai / Faux
 * de l'Espace compréhension SIO (partie publique, utilisateurs connectés).
 *
 * @since 2.0.0
 * @package Cyber4all
 * @author Arthur
 */
class QuizController extends BaseController
{
    /** Nombre maximum de questions dans une révision des erreurs */
    private const MAX_QUESTIONS_REVISION = 20;

    /** Nombres de questions proposés pour le quiz aléatoire */
    private const CHOIX_NB_ALEATOIRE = [5, 10, 15, 20];

    /** Nombre de questions du quiz aléatoire par défaut */
    private const NB_ALEATOIRE_DEFAUT = 10;

    /** Valeur du choix de thème « Aléatoire » (questions de tous les thèmes) */
    private const THEME_ALEATOIRE = 'aleatoire';

    protected ThemeModel $theme_model;
    protected QuizModel $quiz_model;
    protected QuestionModel $question_model;
    protected ReponseModel $reponse_model;

    public function __construct()
    {
        $this->theme_model = new ThemeModel();
        $this->quiz_model = new QuizModel();
        $this->question_model = new QuestionModel();
        $this->reponse_model = new ReponseModel();
    }

    /**
     * @param int $themeId Identifiant du thème
     * @param int $quizNum Numéro du Quiz par rapport au thème
     * @return string|RedirectResponse
     */
    public function jouerQuiz(int $themeId, int $quizNum): string|RedirectResponse
    {
        $idUtilisateur = $this->idUtilisateur();

        if ($idUtilisateur === null) {
            return redirect()->to(base_url('connexion'));
        }

        $themeList = $this->theme_model->getAllThemes();
        $themeNom = null;

        foreach ($themeList as $theme) {
            if ($theme->id == $themeId) {
                $themeNom = $theme->nom;
                break;
            }
        }

        $quizInfo = $this->quiz_model->getQuizByPosition($themeId, $quizNum);

        // Numéro de quiz inexistant, ou quiz supprimé (désactivé) : page introuvable.
        // Le quiz désactivé garde sa position : les quiz suivants gardent leur adresse.
        if ($quizInfo === null || (int) ($quizInfo->actif ?? 1) !== 1) {
            throw PageNotFoundException::forPageNotFound();
        }

        $questionQuizList = $this->question_model->getQuestionFromQuiz($quizInfo->id);

        $data = [
            'themeList'  => $themeList,
            'themeId'    => $themeId,
            'themeNom' => $themeNom,
            'quizNum'    => $quizNum,
            'quizData'  => $quizInfo,
            'questionQuizList' => $questionQuizList,
            'nbQuestions' => count($questionQuizList),
        ];

        if ($this->request->is('post')) {
            $correction = $this->corriger($questionQuizList, (array) ($this->request->getPost('reponses') ?? []));
            $this->reponse_model->enregistrerResultats($idUtilisateur, $correction['resultats']);

            $data = array_merge($data, $correction, [
                'corrige'        => 1,
                // Bouton « Retravailler mes erreurs » du résultat
                'nbErreursTheme' => $this->reponse_model->compterParTheme($idUtilisateur)[$themeId] ?? 0,
            ]);
        }

        return view('header', $data)
            . view('notice')
            . view('quiz/quiz', $data)
            . view('footer');
    }

    /**
     * Page de sélection des quiz
     *
     * @param int|null $idTheme Identifiant du thème affiché.
     * @return string|RedirectResponse
     */
    public function index(?int $idTheme = null): string|RedirectResponse
    {
        $idUtilisateur = $this->idUtilisateur();

        if ($idUtilisateur === null) {
            return redirect()->to(base_url('connexion'));
        }

        $themeList = $this->theme_model->getAllThemes();

        if ($themeList === []) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Sans thème dans l'URL : premier thème de la liste
        $themeActif = $themeList[0];

        if ($idTheme !== null) {
            $themeActif = null;

            foreach ($themeList as $theme) {
                if ((int) $theme->id === $idTheme) {
                    $themeActif = $theme;
                    break;
                }
            }

            if ($themeActif === null) {
                throw PageNotFoundException::forPageNotFound();
            }
        }

        $data = [
            'themeList'  => $themeList,
            'themeActif' => $themeActif,
            'nbErreurs'  => array_sum($this->reponse_model->compterParTheme($idUtilisateur)),
            // Quiz actifs du thème affiché (sans thème dans l'URL : le premier thème)
            'quizList' => $this->quizActifsAvecPosition((int) $themeActif->id),
            // Lien « Revoir les leçons » seulement si le thème a une leçon active (sinon 404)
            'aDesLecons' => in_array((int) $themeActif->id, model(\App\Models\LeconModel::class)->getIdsThemesAvecLecon(), true),
        ];

        return view('header', $data)
            . view('notice')
            . view('quiz/selectionQuiz', $data)
            . view('footer');
    }

    /**
     * Onglet « Aléatoire » : choix du thème (ou tous les thèmes) et du nombre de questions.
     *
     * @return string|RedirectResponse
     */
    public function aleatoire(): string|RedirectResponse
    {
        $idUtilisateur = $this->idUtilisateur();

        if ($idUtilisateur === null) {
            return redirect()->to(base_url('connexion'));
        }

        $data = [
            'themeList'      => $this->theme_model->getAllThemes(),
            'nbErreurs'      => array_sum($this->reponse_model->compterParTheme($idUtilisateur)),
            'nbParTheme'     => $this->question_model->compterQuestionsJouablesParTheme(),
            'choixNb'        => self::CHOIX_NB_ALEATOIRE,
            'nbDefaut'       => self::NB_ALEATOIRE_DEFAUT,
            'themeAleatoire' => self::THEME_ALEATOIRE,
        ];

        return view('header', $data)
            . view('notice')
            . view('quiz/aleatoire', $data)
            . view('footer');
    }

    /**
     * Quiz aléatoire : questions tirées au hasard (GET), puis correction globale (POST).
     * Les mauvaises réponses sont enregistrées dans « Mes erreurs », comme pour un quiz à thème.
     *
     * Paramètres (GET ou POST) : theme (id du thème ou 'aleatoire'), nb (nombre de questions).
     * Au POST, questions[position] donne les ids dans l'ordre affiché : les réponses
     * sont repérées par position, la correction doit reprendre le même ordre.
     *
     * @return string|RedirectResponse
     */
    public function jouerAleatoire(): string|RedirectResponse
    {
        $idUtilisateur = $this->idUtilisateur();

        if ($idUtilisateur === null) {
            return redirect()->to(base_url('connexion'));
        }

        $themeList = $this->theme_model->getAllThemes();
        $choixTheme = (string) ($this->request->getVar('theme') ?? self::THEME_ALEATOIRE);
        $idTheme = null;
        $themeNom = 'Aléatoire (tous les thèmes)';

        if ($choixTheme !== self::THEME_ALEATOIRE) {
            foreach ($themeList as $theme) {
                if ((string) $theme->id === $choixTheme) {
                    $idTheme = (int) $theme->id;
                    $themeNom = $theme->nom;
                    break;
                }
            }

            if ($idTheme === null) {
                return redirect()->to(base_url('quiz-tracabilite/aleatoire'));
            }
        }

        $nb = (int) $this->request->getVar('nb');

        if (! in_array($nb, self::CHOIX_NB_ALEATOIRE, true)) {
            $nb = self::NB_ALEATOIRE_DEFAUT;
        }

        $estPost = $this->request->is('post');

        if ($estPost) {
            $ids = array_slice((array) ($this->request->getPost('questions') ?? []), 0, max(self::CHOIX_NB_ALEATOIRE));
            $questions = $this->question_model->getQuestionsJouablesParIds($ids);
        } else {
            $questions = $this->question_model->getQuestionsAleatoires($idTheme, $nb);
        }

        if ($questions === []) {
            session()->setFlashdata('notice', [
                'type'    => 'warning',
                'titre'   => 'Aucune question disponible',
                'details' => 'Ce thème ne contient pas encore de question. Choisissez-en un autre.',
            ]);

            return redirect()->to(base_url('quiz-tracabilite/aleatoire'));
        }

        $parametres = ['theme' => $choixTheme, 'nb' => (string) $nb];
        // Nouveau tirage avec les mêmes choix
        $urlNouveauTirage = site_url('quiz-tracabilite/aleatoire/jouer') . '?' . http_build_query($parametres);

        $data = [
            'themeList'        => $themeList,
            'themeNom'         => $themeNom,
            'quizData'         => (object) ['titre' => 'Quiz aléatoire'],
            'questionQuizList' => $questions,
            'nbQuestions'      => count($questions),
            // Adaptations de la vue quiz/quiz.php
            'urlAction'        => site_url('quiz-tracabilite/aleatoire/jouer'),
            'champsCaches'     => $parametres,
            'envoyerOrdre'     => true,
            'afficherTheme'    => $idTheme === null,
            'urlRetour'        => base_url('quiz-tracabilite/aleatoire'),
            'libelleRetour'    => '← Retour au quiz aléatoire',
            'urlRecommencer'   => $urlNouveauTirage,
            'libelleRecommencer' => 'Nouveau tirage',
            'urlErreurs'       => base_url('quiz-tracabilite/erreurs/jouer' . ($idTheme !== null ? '/' . $idTheme : '')),
        ];

        if ($estPost) {
            $correction = $this->corriger($questions, (array) ($this->request->getPost('reponses') ?? []));
            $this->reponse_model->enregistrerResultats($idUtilisateur, $correction['resultats']);

            $compteurs = $this->reponse_model->compterParTheme($idUtilisateur);

            $data = array_merge($data, $correction, [
                'corrige'        => 1,
                'nbErreursTheme' => $idTheme !== null ? ($compteurs[$idTheme] ?? 0) : array_sum($compteurs),
            ]);
        }

        return view('header', $data)
            . view('notice')
            . view('quiz/quiz', $data)
            . view('footer');
    }

    /**
     * Onglet « Mes erreurs » : questions ratées de l'utilisateur, regroupées par thème.
     *
     * @return string|RedirectResponse
     */
    public function erreurs(): string|RedirectResponse
    {
        $idUtilisateur = $this->idUtilisateur();

        if ($idUtilisateur === null) {
            return redirect()->to(base_url('connexion'));
        }

        $erreursParTheme = [];

        foreach ($this->reponse_model->getErreurs($idUtilisateur) as $question) {
            $idTheme = (int) $question['id_theme'];
            $erreursParTheme[$idTheme] ??= [
                'id'        => $idTheme,
                'nom'       => $question['theme_nom'] ?? 'Sans thème',
                'questions' => [],
            ];
            $erreursParTheme[$idTheme]['questions'][] = $question;
        }

        $data = [
            'themeList'       => $this->theme_model->getAllThemes(),
            'erreursParTheme' => $erreursParTheme,
            'nbErreurs'       => array_sum(array_map(static fn (array $theme): int => count($theme['questions']), $erreursParTheme)),
        ];

        return view('header', $data)
            . view('notice')
            . view('quiz/erreurs', $data)
            . view('footer');
    }

    /**
     * Retravailler ses erreurs (toutes, ou celles d'un thème) : chaque question
     * est validée seule, avec sa correction immédiate (voir repondreErreur()).
     *
     * @param int|null $idTheme Thème des erreurs à retravailler, null pour toutes
     * @return string|RedirectResponse
     */
    public function rejouerErreurs(?int $idTheme = null): string|RedirectResponse
    {
        $idUtilisateur = $this->idUtilisateur();

        if ($idUtilisateur === null) {
            return redirect()->to(base_url('connexion'));
        }

        // « Tout retravailler » (sans thème) : questions tirées au hasard parmi toutes les erreurs
        $questions = $this->reponse_model->getErreurs($idUtilisateur, $idTheme, self::MAX_QUESTIONS_REVISION, $idTheme === null);

        if ($questions === []) {
            return redirect()->to(base_url('quiz-tracabilite/erreurs'));
        }

        $themeNom = $idTheme !== null ? ($questions[0]['theme_nom'] ?? null) : null;

        $data = [
            'themeList'   => $this->theme_model->getAllThemes(),
            'questions'   => $questions,
            'idTheme'     => $idTheme,
            'sousTitre'   => ($themeNom !== null ? 'Thème : ' . $themeNom : 'Tous les thèmes')
                . ' · ' . count($questions) . ' question' . (count($questions) > 1 ? 's' : ''),
        ];

        return view('header', $data)
            . view('notice')
            . view('quiz/revision', $data)
            . view('footer');
    }

    /**
     * Valide la réponse à UNE question de la liste d'erreurs.
     * Bonne réponse : la question sort de la liste. Mauvaise : elle y reste (date mise à jour).
     *
     * Appel JavaScript (fetch) : réponse JSON avec la correction et le nouveau jeton CSRF.
     * Sans JavaScript : notification puis retour à la révision.
     *
     * @return ResponseInterface|RedirectResponse
     */
    public function repondreErreur(): ResponseInterface|RedirectResponse
    {
        $idUtilisateur = $this->idUtilisateur();
        $estAjax = $this->request->isAJAX();

        if ($idUtilisateur === null) {
            return $estAjax
                ? $this->response->setStatusCode(401)->setJSON(['erreur' => 'Connexion requise', 'csrf' => csrf_hash()])
                : redirect()->to(base_url('connexion'));
        }

        $idQuestion = (int) $this->request->getPost('id_question');
        $reponse = (string) $this->request->getPost('reponse');
        $idTheme = (int) $this->request->getPost('id_theme');
        $urlRetour = base_url('quiz-tracabilite/erreurs/jouer' . ($idTheme > 0 ? '/' . $idTheme : ''));

        // La question doit faire partie des erreurs de l'utilisateur
        $question = $this->reponse_model->getQuestionsParIds($idUtilisateur, [$idQuestion])[0] ?? null;

        if ($question === null || ! in_array($reponse, ['0', '1'], true)) {
            return $estAjax
                ? $this->response->setStatusCode(422)->setJSON(['erreur' => 'Question ou réponse invalide', 'csrf' => csrf_hash()])
                : redirect()->to($urlRetour);
        }

        $estJuste = $reponse === (string) $question['bonne_reponse'];
        $enregistre = $this->reponse_model->enregistrerResultats($idUtilisateur, [$idQuestion => $estJuste]);

        if ($estAjax) {
            return $this->response->setJSON([
                'juste'        => $estJuste,
                'enregistre'   => $enregistre,
                'bonneReponse' => (string) $question['bonne_reponse'],
                'explication'  => (string) ($question['explication'] ?? ''),
                'csrf'         => csrf_hash(),
            ]);
        }

        session()->setFlashdata('notice', [
            'type'    => $estJuste ? 'success' : 'warning',
            'titre'   => $estJuste ? 'Bonne réponse' : 'Mauvaise réponse',
            'details' => $estJuste
                ? 'La question est retirée de votre liste d\'erreurs.'
                : 'La bonne réponse était « ' . ($question['bonne_reponse'] === '1' ? 'Vrai' : 'Faux') . ' ». La question reste dans votre liste.',
        ]);

        return redirect()->to($urlRetour);
    }



    /**
     * Corrige les réponses envoyées pour une liste de questions.
     *
     * @param array $questions Questions affichées (avec id_question et bonne_reponse)
     * @param array $reponses  Réponses envoyées [numéro de question (1..n) => '0' | '1']
     * @return array reponsesUtilisateur, resultatParQuestion ('Vrai' | 'Faux'), bonneReponseResultat,
     *               resultats [id_question => bool]
     */
    private function corriger(array $questions, array $reponses): array
    {
        $correction = [
            'reponsesUtilisateur'  => [],
            'resultatParQuestion'  => [],
            'bonneReponseResultat' => 0,
            'resultats'            => [],
        ];
        $num = 1;

        foreach ($questions as $question) {
            $reponseUtilisateur = $reponses[$num] ?? null;
            $estJuste = $reponseUtilisateur !== null && (string) $reponseUtilisateur === (string) $question['bonne_reponse'];

            $correction['reponsesUtilisateur'][$num] = $reponseUtilisateur;
            $correction['resultatParQuestion'][$num] = $estJuste ? 'Vrai' : 'Faux';

            if ($estJuste) {
                $correction['bonneReponseResultat']++;
            }

            if (isset($question['id_question'])) {
                $correction['resultats'][(int) $question['id_question']] = $estJuste;
            }

            $num++;
        }

        return $correction;
    }

    /**
     * Identifiant de l'utilisateur connecté.
     *
     * @return int|null Identifiant, null si personne n'est connecté
     */
    private function idUtilisateur(): ?int
    {
        $utilisateur = session()->get('utilisateur');

        return isset($utilisateur->id) ? (int) $utilisateur->id : null;
    }

    /**
     * Quiz actifs d'un thème, avec leur position dans l'adresse (quiz/idTheme/position).
     * La position compte aussi les quiz désactivés : elle ne change pas quand un quiz est supprimé.
     *
     * @param int $idTheme Identifiant du thème
     * @return array Liste de ['quiz' => Quiz, 'position' => int, 'nbQuestions' => int]
     */
    private function quizActifsAvecPosition(int $idTheme): array
    {
        $liste = [];
        $position = 1;
        $compteurs = $this->quiz_model->getNbQuestionsActivesParQuiz($idTheme);

        foreach ($this->quiz_model->getAllQuizCategoryById($idTheme) as $quiz) {
            if ((int) ($quiz->actif ?? 1) === 1) {
                $liste[] = [
                    'quiz'        => $quiz,
                    'position'    => $position,
                    'nbQuestions' => $compteurs[(int) $quiz->id] ?? 0,
                ];
            }
            $position++;
        }

        return $liste;
    }
}
