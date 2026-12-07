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
 * Ce controller permet l'affichage des quiz Vrai / Faux de l'Espace compréhension SIO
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

    /** Valeur du choix de thème « Aléatoire » */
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

        // Quiz inexistant ou désactivé
        if ($quizInfo === null || (int) ($quizInfo->actif ?? 1) !== 1) {
            throw PageNotFoundException::forPageNotFound();
        }

        $cleResultat = 'quiz/' . $themeId . '/' . $quizNum;
        $urlQuiz = site_url('quiz-tracabilite/' . $themeId . '/' . $quizNum);

        if ($this->request->is('post')) {
            $questionQuizList = $this->question_model->getQuestionFromQuiz($quizInfo->id);
            $correction = $this->corriger($questionQuizList, (array) ($this->request->getPost('reponses') ?? []));
            $this->reponse_model->enregistrerResultats($idUtilisateur, $correction['resultats']);

            // Bouton « Retravailler mes erreurs » du résultat
            $nbErreursTheme = $this->reponse_model->getNbErreursByTheme($idUtilisateur)[$themeId] ?? 0;
            $this->memoriserResultat($cleResultat, $questionQuizList, $correction, $nbErreursTheme);

            // Post/Redirect/Get : rafraîchir la page de résultat ne renvoie pas le formulaire
            return redirect()->to($urlQuiz . '?resultat=1');
        }

        $resultat = $this->resultatMemorise($cleResultat);
        $questionQuizList = $resultat['questions'] ?? $this->question_model->getQuestionFromQuiz($quizInfo->id);

        $data = [
            'themeList'  => $themeList,
            'themeId'    => $themeId,
            'themeNom' => $themeNom,
            'quizNum'    => $quizNum,
            'quizData'  => $quizInfo,
            'questionQuizList' => $questionQuizList,
            'nbQuestions' => count($questionQuizList),
        ];

        if ($resultat !== null) {
            $data = array_merge($data, $resultat['correction'], [
                'corrige'        => 1,
                'nbErreursTheme' => $resultat['nbErreursTheme'],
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
     * @param int|null $idTheme Identifiant du thème affiché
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

        // Premier thème par défaut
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
            'nbErreurs'  => array_sum($this->reponse_model->getNbErreursByTheme($idUtilisateur)),
            'quizList' => $this->quizActifsAvecPosition((int) $themeActif->id),
            // Lien « Revoir les leçons »
            'aDesLecons' => in_array((int) $themeActif->id, model(\App\Models\LeconModel::class)->getIdsThemesAvecLecon(), true),
        ];

        return view('header', $data)
            . view('notice')
            . view('quiz/selection_quiz', $data)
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
            'nbErreurs'      => array_sum($this->reponse_model->getNbErreursByTheme($idUtilisateur)),
            'nbParTheme'     => $this->question_model->getNbQuestionsJouablesByTheme(),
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
     * Quiz aléatoire : tirage des questions, puis correction.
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

        $nb = get_int('nb');

        if (! in_array($nb, self::CHOIX_NB_ALEATOIRE, true)) {
            $nb = self::NB_ALEATOIRE_DEFAUT;
        }

        $estPost = $this->request->is('post');
        $parametres = ['theme' => $choixTheme, 'nb' => (string) $nb];
        $resultat = $estPost ? null : $this->resultatMemorise('aleatoire');

        if ($estPost) {
            $ids = array_slice((array) ($this->request->getPost('questions') ?? []), 0, max(self::CHOIX_NB_ALEATOIRE));
            $questions = $this->question_model->getQuestionsJouablesByIds($ids);
        } elseif ($resultat !== null) {
            $questions = $resultat['questions'];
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

        if ($estPost) {
            $correction = $this->corriger($questions, (array) ($this->request->getPost('reponses') ?? []));
            $this->reponse_model->enregistrerResultats($idUtilisateur, $correction['resultats']);

            $compteurs = $this->reponse_model->getNbErreursByTheme($idUtilisateur);
            $nbErreursTheme = $idTheme !== null ? ($compteurs[$idTheme] ?? 0) : array_sum($compteurs);
            $this->memoriserResultat('aleatoire', $questions, $correction, $nbErreursTheme);

            // Post/Redirect/Get : rafraîchir la page de résultat ne renvoie pas le formulaire
            return redirect()->to(site_url('quiz-tracabilite/aleatoire/jouer') . '?' . http_build_query($parametres + ['resultat' => 1]));
        }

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

        if ($resultat !== null) {
            $data = array_merge($data, $resultat['correction'], [
                'corrige'        => 1,
                'nbErreursTheme' => $resultat['nbErreursTheme'],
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
     * Retravailler ses erreurs, toutes ou celles d'un thème.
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

        // Erreurs à retravailler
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
     * Valide la réponse à une question de la liste d'erreurs.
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

        $idQuestion = get_int('id_question');
        $reponse = (string) $this->request->getPost('reponse');
        $idTheme = get_int('id_theme');
        $urlRetour = base_url('quiz-tracabilite/erreurs/jouer' . ($idTheme > 0 ? '/' . $idTheme : ''));

        // La question doit faire partie des erreurs de l'utilisateur
        $question = $this->reponse_model->getQuestionsByIds($idUtilisateur, [$idQuestion])[0] ?? null;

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
     * Chaque réponse est lue par l'identifiant de sa question (reponses[idQuestion]) : une question
     * retirée entre l'affichage et l'envoi (supprimée, identifiant falsifié) ne décale pas les autres.
     * La correction reste rangée par position, pour l'affichage.
     *
     * @param array $questions Questions affichées
     * @param array $reponses  Réponses envoyées, par identifiant de question
     * @return array Correction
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
            $idQuestion = (int) $question['id_question'];
            $reponseUtilisateur = $reponses[$idQuestion] ?? null;

            // Valeur falsifiée (tableau…) : comptée comme sans réponse
            if (! is_scalar($reponseUtilisateur)) {
                $reponseUtilisateur = null;
            }

            $estJuste = $reponseUtilisateur !== null && (string) $reponseUtilisateur === (string) $question['bonne_reponse'];

            $correction['reponsesUtilisateur'][$num] = $reponseUtilisateur;
            $correction['resultatParQuestion'][$num] = $estJuste ? 'Vrai' : 'Faux';

            if ($estJuste) {
                $correction['bonneReponseResultat']++;
            }

            $correction['resultats'][$idQuestion] = $estJuste;

            $num++;
        }

        return $correction;
    }

    /**
     * Garde en session le résultat d'un quiz, affiché après la redirection (Post/Redirect/Get).
     *
     * @param string $cle            Quiz concerné
     * @param array  $questions      Questions corrigées
     * @param array  $correction     Correction
     * @param int    $nbErreursTheme Nombre d'erreurs à retravailler
     * @return void
     */
    private function memoriserResultat(string $cle, array $questions, array $correction, int $nbErreursTheme): void
    {
        unset($correction['resultats']);

        session()->set('resultatQuiz', [
            'cle'            => $cle,
            'questions'      => $questions,
            'correction'     => $correction,
            'nbErreursTheme' => $nbErreursTheme,
        ]);
    }

    /**
     * Résultat gardé en session, si l'URL le demande (?resultat=1) et qu'il concerne ce quiz.
     *
     * @param string $cle Quiz concerné
     * @return array|null Résultat, null pour une nouvelle partie
     */
    private function resultatMemorise(string $cle): ?array
    {
        if ($this->request->getGet('resultat') === null) {
            return null;
        }

        $resultat = session()->get('resultatQuiz');

        return is_array($resultat) && ($resultat['cle'] ?? null) === $cle ? $resultat : null;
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
     * Quiz actifs d'un thème, avec leur position.
     *
     * @param int $idTheme Identifiant du thème
     * @return array Liste des quiz
     */
    private function quizActifsAvecPosition(int $idTheme): array
    {
        $liste = [];
        $position = 1;
        $compteurs = $this->quiz_model->getNbQuestionsActivesByQuiz($idTheme);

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
