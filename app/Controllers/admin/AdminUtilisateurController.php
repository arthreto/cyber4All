<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;
use App\Entities\Utilisateur;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Session\Session;

class AdminUtilisateurController extends BaseController
{
    protected UtilisateurModel $utilisateur_model;
    protected ?Utilisateur $utilisateur = null;
    protected Session $session;

    /**
     * Vérifie le droit d'accès et initialise les propriétés
     */
    public function __construct()
    {
        $this->utilisateur_model = new UtilisateurModel();
        $this->session = session();

        // Vérification de la session et du rôle de l'utilisateur
        $utilisateur = $this->session->get('utilisateur');

        if ($utilisateur && $utilisateur->role === 'admin') {
            $this->utilisateur = $utilisateur;

        } else {
            throw PageNotFoundException::forPageNotFound();
        }
    }


    /**
     * Récupère tous les utilisateurs paginés et triés par l'ordre transmit.
     * @return string Page d'admin des utilisateurs
     *
     * @since 1.0.0
     *
     */
    public function index()
    {
        // Recherche envoyée : redirection en GET (Post/Redirect/Get, rafraîchir ne renvoie pas le formulaire)
        if ($this->request->is('post')) {
            $recherche = trim((string) ($this->request->getPost('recherche') ?? ''));

            return redirect()->to(base_url('floribondant/utilisateurs') . ($recherche !== '' ? '?' . http_build_query(['recherche' => $recherche]) : ''));
        }

        $ordre = (string) ($this->request->getGet('ordre') ?? '');
        $recherche = trim((string) ($this->request->getGet('recherche') ?? ''));

        // Utilisateurs paginés
        $data = [
            'utilisateurs' => $this->utilisateur_model->getUtilisateursPaginatedOrderBy($ordre, $recherche),
            'pager'        => $this->utilisateur_model->pager,
            'recherche'    => $recherche,
        ];

        return view('header')
            . view('notice')
            . view('admin/adminUtilisateurs', $data)
            . view('footer');
    }
}