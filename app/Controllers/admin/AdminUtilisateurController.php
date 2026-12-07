<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;
use App\Entities\Utilisateur;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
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

    /**
     * Supprime un utilisateur (confirmation demandée par le navigateur avant l'envoi).
     * Refusé pour son propre compte, pour un administrateur, et si l'utilisateur a des contenus rattachés.
     *
     * @return RedirectResponse Retour à la liste avec un message
     */
    public function supprimerUtilisateur(): RedirectResponse
    {
        $retour = redirect()->to(base_url('floribondant/utilisateurs'));
        $cible = $this->utilisateur_model->getUtilisateurById(get_int('id_utilisateur'));

        if ($cible === null) {
            return $retour->with('notice', $this->notice('error', 'Cet utilisateur n\'existe pas.'));
        }

        $pseudo = (string) $cible->pseudo;

        if ((int) $cible->id === (int) $this->utilisateur->id) {
            return $retour->with('notice', $this->notice('error', 'Vous ne pouvez pas supprimer votre propre compte.'));
        }

        if ($cible->role === 'admin') {
            return $retour->with('notice', $this->notice('error', 'Un compte administrateur ne peut pas être supprimé depuis cette page.'));
        }

        $contenus = $this->utilisateur_model->getContenusBloquantSuppression((int) $cible->id);

        if ($contenus !== []) {
            $liste = [];
            foreach ($contenus as $libelle => $nombre) {
                $liste[] = $nombre . ' ' . $libelle;
            }

            return $retour->with('notice', $this->notice('warning', '« ' . $pseudo . ' » ne peut pas être supprimé : il est lié à ' . implode(', ', $liste) . '.'));
        }

        if (! $this->utilisateur_model->deleteUtilisateurById((int) $cible->id)) {
            return $retour->with('notice', $this->notice('error', 'L\'utilisateur « ' . $pseudo . ' » n\'a pas pu être supprimé. Réessayez.'));
        }

        log_message('info', 'Utilisateur ' . $cible->id . ' supprimé par l\'administrateur ' . $this->utilisateur->id);

        return $retour->with('notice', $this->notice('success', 'L\'utilisateur « ' . $pseudo . ' » a été supprimé.'));
    }

    /**
     * Message affiché par la vue « notice ».
     *
     * @param string $type    success, warning ou error
     * @param string $details Texte du message
     * @return array Notice
     */
    private function notice(string $type, string $details): array
    {
        return [
            'type'    => $type,
            'titre'   => 'Suppression d\'un utilisateur',
            'details' => $details,
        ];
    }
}