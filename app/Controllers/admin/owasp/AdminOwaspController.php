<?php

namespace App\Controllers\admin\owasp;

use App\Controllers\BaseController;
use App\Entities\Utilisateur;
use App\Models\Owasp\OwaspMenaceModel;
use App\Models\Owasp\OwaspQuizModel;
use App\Models\Owasp\OwaspTopModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Session\Session;

/** Gère le tableau de bord d'administration des contenus OWASP. */
class AdminOwaspController extends BaseController
{
    /** Modèle chargé de récupérer les menaces OWASP. */
    protected OwaspMenaceModel $owaspMenace_model;

    /** Modèle dédié à la gestion des quiz OWASP. */
    protected OwaspQuizModel $owaspQuiz_model;

    /** Modèle dédié à la gestion des tops OWASP. */
    protected OwaspTopModel $owaspTop_model;

    /** Utilisateur authentifié, renseigné uniquement si son rôle est administrateur. */
    protected ?Utilisateur $utilisateur = null;

    /** Session utilisée pour vérifier l'utilisateur connecté. */
    protected Session $session;

    /** Initialise les modèles et réserve ce contrôleur aux administrateurs.
     * @throws PageNotFoundException Si aucun administrateur n'est connecté.
     * @author Zackariya Bounadja
     * @since 1.0.O
     * @package Cyber4all
     */
    public function __construct()
    {
        $this->owaspMenace_model = new OwaspMenaceModel();
        $this->owaspQuiz_model = new OwaspQuizModel();
        $this->owaspTop_model = new OwaspTopModel();
        $this->session = session();

        // Vérifie la session et le rôle avant d'autoriser l'accès au contrôleur.
        $utilisateur = $this->session->get('utilisateur');

        if ($utilisateur && $utilisateur->role === 'admin') {
            $this->utilisateur = $utilisateur;

        } else {
            throw PageNotFoundException::forPageNotFound('Accès refusé');
        }
    }

    /** Affiche le tableau de bord avec les menaces des tops API et WEB.
     * @author Zackariya Bounadja
     * @since 1.0.O
     * @package Cyber4all
     */
    public function index()
    {
        $data['api'] = $this->owaspMenace_model->getMenaces('API');
        $data['web'] = $this->owaspMenace_model->getMenaces('WEB');
        return view('header', $data) .
            view('admin/owasp/adminOwasp', $data) .
            view('footer', $data);
    }
}