<?php

namespace App\Controllers\admin\owasp;

use App\Controllers\BaseController;
use App\Entities\Utilisateur;
use App\Models\Owasp\OwaspMenaceModel;
use App\Models\Owasp\OwaspPropositionModel;
use App\Models\Owasp\OwaspQuizModel;
use App\Models\Owasp\OwaspTopModel;
use App\Models\UtilisateurModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Session\Session;

class AdminQuizOwaspController extends BaseController
{
    protected OwaspMenaceModel $owaspMenace_model;
    protected OwaspPropositionModel $owaspProposition_model;
    protected OwaspQuizModel $owaspQuiz_model;
    protected OwaspTopModel $owaspTop_model;
    protected ?Utilisateur $utilisateur = null;
    protected Session $session;

    public function __construct()
    {
        $this->owaspMenace_model = new OwaspMenaceModel();
        $this->owaspProposition_model = new OwaspPropositionModel();
        $this->owaspQuiz_model = new OwaspQuizModel();
        $this->owaspTop_model = new OwaspTopModel();
        $this->session = session();

        // Vérification de la session et du rôle de l'utilisateur
        $utilisateur = $this->session->get('utilisateur');
        $utilisateurActuel = is_object($utilisateur) && ! empty($utilisateur->id)
            ? model(UtilisateurModel::class)->getUtilisateurById((int) $utilisateur->id)
            : null;

        if ($utilisateurActuel && $utilisateurActuel->role === 'admin') {
            $this->utilisateur = $utilisateurActuel;

        } else {
            throw PageNotFoundException::forPageNotFound('Accès refusé');
        }
    }

    public function index()
    {
        $recherche = trim((string) ($this->request->getGet('recherche') ?? $this->request->getPost('recherche') ?? ''));
        $ordre = (string) ($this->request->getGet('ordre') ?? 'id_asc');
        if (! in_array($ordre, ['id_asc', 'id_desc', 'question_asc', 'question_desc'], true)) {
            $ordre = 'id_asc';
        }
        $rechercheReponse = trim((string) ($this->request->getGet('recherche_reponse') ?? ''));
        $ordreReponse = (string) ($this->request->getGet('ordre_reponse') ?? 'id_asc');
        if (! in_array($ordreReponse, ['id_asc', 'id_desc', 'reponse_asc', 'reponse_desc'], true)) {
            $ordreReponse = 'id_asc';
        }

        $data = [
            'questions' => $this->owaspQuiz_model->questionsAdmin($recherche, $ordre),
            'pager' => $this->owaspQuiz_model->pager,
            'propositions' => $this->owaspProposition_model->reponsesAdmin($rechercheReponse, $ordreReponse),
            'pagerReponses' => $this->owaspProposition_model->pager,
            'recherche' => $recherche,
            'ordre' => $ordre,
            'rechercheReponse' => $rechercheReponse,
            'ordreReponse' => $ordreReponse,
        ];

        return view('header') . view('admin/owasp/choixQuiz', $data) . view('footer');
    }

    public function question(int $id)
    {
        $question = $this->owaspQuiz_model->find($id);
        if ($question === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('header') . view('admin/owasp/modifQuiz', [
            'question' => $question,
            'reponses' => $this->owaspQuiz_model->bonnesReponses($id),
            'propositions' => $this->owaspQuiz_model->propositions(),
            'menaces' => $this->owaspMenace_model->orderBy('nom_menace')->findAll(),
        ]) . view('footer');
    }

    public function reponse(int $id)
    {
        $proposition = $this->owaspQuiz_model->proposition($id);
        if ($proposition === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('header') . view('admin/owasp/modifQuiz', [
            'proposition' => $proposition,
            'questionsAffectees' => $this->owaspQuiz_model->questionsAffectees($id),
            'questionsDerniereBonneReponse' => $this->owaspQuiz_model->questionsPerdantDerniereBonneReponse($id),
        ]) . view('footer');
    }

    public function modifierQuestion(int $id)
    {
        if ($this->owaspQuiz_model->find($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        $retour = site_url('floribondant/owasp/quiz/question/' . $id);
        $libelle = trim((string) $this->request->getPost('libelle_ques'));
        $menaceId = $this->request->getPost('menace_id');
        if (! $this->validateData(['libelle_ques' => $libelle, 'menace_id' => $menaceId], [
            'libelle_ques' => 'required|max_length[50]', 'menace_id' => 'required|is_natural_no_zero',
        ]) || $this->owaspMenace_model->find((int) $menaceId) === null) {
            return redirect()->to($retour)->with('erreur', 'Saisissez une question valide et choisissez une menace existante.')->withInput();
        }
        if (! $this->owaspQuiz_model->update($id, ['libelle_ques' => $libelle, 'menace_id' => (int) $menaceId])) {
            return redirect()->to($retour)->with('erreur', 'La question n’a pas pu être modifiée.')->withInput();
        }
        return redirect()->to($retour)->with('succes', 'La question a été modifiée.');
    }

    public function modifierReponse(int $id)
    {
        if ($this->owaspQuiz_model->proposition($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        $retour = site_url('floribondant/owasp/quiz/reponse/' . $id);
        $libelle = trim((string) $this->request->getPost('libelle_prop'));
        if (! $this->validateData(['libelle_prop' => $libelle], ['libelle_prop' => 'required|max_length[250]'])) {
            return redirect()->to($retour)->with('erreur', 'Saisissez une réponse valide (250 caractères maximum).')->withInput();
        }
        if (! $this->owaspProposition_model->update($id, ['libelle_prop' => $libelle])) {
            return redirect()->to($retour)->with('erreur', 'La réponse n’a pas pu être modifiée.')->withInput();
        }
        return redirect()->to($retour)->with('succes', 'La réponse a été modifiée pour toutes les questions associées.');
    }

    public function associerReponse(int $id)
    {
        if ($this->owaspQuiz_model->find($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        $retour = site_url('floribondant/owasp/quiz/question/' . $id);
        $propositionId = $this->request->getPost('proposition_id');
        if (! $this->validateData(['proposition_id' => $propositionId], ['proposition_id' => 'required|is_natural_no_zero'])
            || $this->owaspQuiz_model->proposition((int) $propositionId) === null) {
            return redirect()->to($retour)->with('erreur', 'Choisissez une réponse existante.');
        }
        if (! $this->owaspQuiz_model->associerReponse($id, (int) $propositionId)) {
            return redirect()->to($retour)->with('erreur', 'Cette réponse est déjà associée ou n’a pas pu être ajoutée.');
        }
        return redirect()->to($retour)->with('succes', 'La bonne réponse a été associée.');
    }

    public function retirerReponse(int $id, int $propositionId)
    {
        if ($this->owaspQuiz_model->find($id) === null || ! in_array($propositionId, $this->owaspQuiz_model->idsBonnesReponses($id), true)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $retour = site_url('floribondant/owasp/quiz/question/' . $id);
        if (! $this->owaspQuiz_model->retirerReponse($id, $propositionId)) {
            return redirect()->to($retour)->with('erreur', 'La réponse n’a pas pu être retirée.');
        }
        return redirect()->to($retour)->with('succes', 'La réponse a été retirée de cette question.');
    }

    public function supprimerQuestion(int $id)
    {
        if ($this->owaspQuiz_model->find($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! $this->owaspQuiz_model->supprimerElementQuiz($id, true)) {
            return redirect()->to(site_url('floribondant/owasp/quiz/question/' . $id))->with('erreur', 'La question n’a pas pu être supprimée.');
        }
        return redirect()->to(site_url('floribondant/owasp/quiz'));
    }

    public function supprimerReponse(int $id)
    {
        if ($this->owaspQuiz_model->proposition($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! $this->owaspQuiz_model->supprimerElementQuiz($id, false)) {
            return redirect()->to(site_url('floribondant/owasp/quiz/reponse/' . $id))->with('erreur', 'La réponse n’a pas pu être supprimée.');
        }
        return redirect()->to(site_url('floribondant/owasp/quiz'));
    }

    public function ajouter()
    {
        $erreurs = [];
        if ($this->request->is('post')) {
            $libelle = trim((string) $this->request->getPost('libelle_ques'));
            $menaceId = $this->request->getPost('menace_id');
            $propositionId = $this->request->getPost('proposition_id');
            if (! $this->validateData(['libelle_ques' => $libelle, 'menace_id' => $menaceId, 'proposition_id' => $propositionId], [
                'libelle_ques' => 'required|max_length[50]',
                'menace_id' => 'required|is_natural_no_zero',
                'proposition_id' => 'permit_empty|is_natural_no_zero',
            ])) {
                $erreurs = $this->validator->getErrors();
            } elseif ($this->owaspMenace_model->find((int) $menaceId) === null) {
                $erreurs[] = 'La menace sélectionnée est introuvable.';
            } elseif ($propositionId !== null && $propositionId !== '' && $this->owaspQuiz_model->proposition((int) $propositionId) === null) {
                $erreurs[] = 'La réponse sélectionnée est introuvable.';
            } elseif (! $this->owaspQuiz_model->ajouterQuestion($libelle, (int) $menaceId, $propositionId === null || $propositionId === '' ? null : (int) $propositionId)) {
                $erreurs[] = 'La question n’a pas pu être enregistrée.';
            } else {
                return redirect()->to(site_url('floribondant/owasp/quiz'));
            }
        }

        return view('header') . view('admin/owasp/ajoutQuestion', [
            'menaces' => $this->owaspMenace_model->orderBy('nom_menace')->findAll(),
            'propositions' => $this->owaspQuiz_model->propositions(),
            'erreurs' => $erreurs,
        ]) . view('footer');
    }

    public function ajouterReponse()
    {
        $erreurs = [];
        if ($this->request->is('post')) {
            $libelle = trim((string) $this->request->getPost('libelle_prop'));
            if (! $this->validateData(['libelle_prop' => $libelle], ['libelle_prop' => 'required|max_length[250]'])) {
                $erreurs = $this->validator->getErrors();
            } elseif ($this->owaspProposition_model->insert(['libelle_prop' => $libelle]) === false) {
                $erreurs[] = 'La réponse n’a pas pu être enregistrée.';
            } else {
                return redirect()->to(site_url('floribondant/owasp/quiz'));
            }
        }

        return view('header') . view('admin/owasp/ajoutReponse', ['erreurs' => $erreurs]) . view('footer');
    }
}