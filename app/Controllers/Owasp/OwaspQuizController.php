<?php

namespace App\Controllers\Owasp;

use App\Controllers\BaseController;
use App\Libraries\QuizAnswerValidator;
use App\Libraries\QuizAccess;
use App\Libraries\QuizAttempts;
use App\Models\Owasp\OwaspQuizModel;
use App\Models\Owasp\OwaspTopModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OwaspQuizController extends BaseController
{
    protected OwaspTopModel $Top;
    protected OwaspQuizModel $Quiz;

    public function __construct()
    {
        $this->Top = model(OwaspTopModel::class);
        $this->Quiz = model(OwaspQuizModel::class);
    }

    // Paramètres communs à chaque quiz généré.
    private const NB_QUESTIONS = 5;
    private const NB_CHOIX = 4;

    /** Affiche un quiz aléatoire ou calcule le résultat des réponses soumises.
     * @param string $top identifiant du top à afficher
     * @throws PageNotFoundException si le top n'existe pas
     * @author Manuelle Kévin et Zackariya Bounadja
     * @since 1.2.4
     * @package Cyber4all
     * /
     */
    public function getQuiz($top)
    {
        if (!QuizAccess::contributeur()) {
            throw PageNotFoundException::forPageNotFound('Accès réservé aux contributeurs');
        }

        $infos = $this->Top->getTopById(strtoupper($top));
        if ($infos === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $nomTop = strtolower($infos->id_top);
        $data = [
            'Top' => $infos,
            'nom_top' => $nomTop,
            'detail' => false,
            'resultat' => null,
            'autresTops' => $this->Top->getAutresTops($infos->id_top),
            'erreur' => session()->getFlashdata('erreur'),
        ];

        $tentatives = new QuizAttempts(session());
        if ($this->request->is('post')) {
            $token = (string)$this->request->getPost('attempt_token');
            if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) {
                return redirect()->to(site_url('top10/quiz/' . $nomTop))->with('erreur', 'Cette tentative est invalide ou a expiré.');
            }

            if ($postees !== [] && is_array($questions)) {
                // Le score est recalculé côté serveur à partir des réponses enregistrées en base.
                $score = 0;
                $details = [];
                $tentative = $tentatives->get($infos->id_top, $token, time());
                if ($tentative === null || !is_array($tentative['questions'] ?? null)) {
                    return redirect()->to(site_url('top10/quiz/' . $nomTop))->with('erreur', 'Cette tentative est invalide ou a expiré.');
                }
                $tentatives->remove($token);

                $questionsTentative = $tentative['questions'];
                $postees = $this->request->getPost('reponse');
                $correction = QuizAnswerValidator::corriger($questionsTentative, $postees);
                if ($correction === null) {
                    return redirect()->to(site_url('top10/quiz/' . $nomTop))->with('erreur', 'Sélectionnez au moins une réponse par question et vérifiez vos choix.');
                }

                $questionsAffichees = [];
                foreach ($questionsTentative as $question) {
                    unset($question['corrections']);
                    $questionsAffichees[] = $question;
                }

                $data['questions'] = $questionsAffichees;
                $data['resultat'] = [
                    'score' => $correction['score'],
                    'total' => count($questionsAffichees),
                    'details' => $correction['details'],
                ];
            } else {
                // Une nouvelle série est générée lorsque le formulaire n'a pas encore été soumis.
                $questions = $this->Quiz->questionsAleatoires($infos->id_top, self::NB_QUESTIONS);
                if ($questions === []) {
                    throw PageNotFoundException::forPageNotFound();
                }
                $candidates = $this->Quiz->questionsAleatoires($infos->id_top, self::NB_QUESTIONS, self::NB_CHOIX);
                $questionsAffichees = [];
                $questionsTentative = [];

                foreach ($candidates as $question) {
                    $idQuestion = (int)$question['id_question'];
                    $bonnes = $this->Quiz->bonnesReponses($idQuestion);
                    shuffle($bonnes);
                    $bonnes = array_slice($bonnes, 0, self::NB_CHOIX);
                    if ($bonnes === []) {
                        continue;
                    }

                    $nbMauvaises = self::NB_CHOIX - count($bonnes);
                    $mauvaises = $this->Quiz->mauvaisesReponses($idQuestion, $nbMauvaises);
                    if (count($mauvaises) !== $nbMauvaises) {
                        continue;
                    }

                    $choix = array_merge($bonnes, $mauvaises);
                    foreach ($questions as &$q) {
                        $id = (int)$q['id_question'];
                        $bonne = array_slice($this->Quiz->bonnesReponses($id), 0, 1);
                        $mauvaises = $this->Quiz->mauvaisesReponses($id, max(0, self::NB_CHOIX - count($bonne)));
                        $choix = array_merge($bonne, $mauvaises);
                        shuffle($choix);
                        $question['reponses'] = array_map(static fn($reponse) => [
                            'id_reponse' => (int)$reponse['id_prop'],
                            'libelle_reponse' => $reponse['libelle_prop'],
                        ], $choix);

                        $questionSession = $question;
                        $questionSession['corrections'] = array_map(static fn($reponse) => (int)$reponse['id_prop'], $bonnes);
                        $questionsTentative[] = $questionSession;
                        $questionsAffichees[] = $question;
                    }
                    unset($q);

                    // La session conserve les questions et les choix, mais pas l'indication de la bonne réponse.
                    session()->set($cle, $questions);
                    $data['questions'] = $questions;
                    if ($questionsAffichees === []) {
                        throw PageNotFoundException::forPageNotFound();
                    }

                    $token = bin2hex(random_bytes(32));
                    $tentatives->create($infos->id_top, $token, ['questions' => $questionsTentative], time());
                    $data['questions'] = $questionsAffichees;
                    $data['attemptToken'] = $token;
                }

                return view('header', $data) .
                    view('owasp/headerView', $data) .
                    view('owasp/quizView', $data) .
                    view('owasp/footerView', $data);
            }
        }
    }
}