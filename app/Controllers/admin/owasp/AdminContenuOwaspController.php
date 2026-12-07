<?php

namespace App\Controllers\admin\owasp;

use App\Controllers\BaseController;
use App\Entities\Utilisateur;
use App\Models\Owasp\OwaspMenaceModel;
use App\Models\Owasp\OwaspTopModel;
use App\Models\Owasp\OwaspContreMesureModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Session\Session;

/** Gère l'administration des tops OWASP, de leurs menaces et de leurs contre-mesures. */
class AdminContenuOwaspController extends BaseController
{
    /** Modèle utilisé pour consulter et gérer les menaces OWASP. */
    protected OwaspMenaceModel $menace;
    /** Modèle utilisé pour consulter et gérer les tops OWASP. */
    protected OwaspTopModel $top;
    /** Modèle utilisé pour gérer les contre-mesures des menaces. */
    protected OwaspContreMesureModel $contreMesure;

    /** Utilisateur authentifié, renseigné uniquement si son rôle est administrateur. */
    protected ?Utilisateur $utilisateur = null;

    /** Session utilisée pour vérifier l'utilisateur connecté. */
    protected Session $session;

    /** Initialise les modèles et vérifie que l'utilisateur connecté est administrateur.
     * @throws PageNotFoundException Si la session ne contient pas un administrateur.
     */
    public function __construct()
    {
        $this->menace = new OwaspMenaceModel();
        $this->top    = new OwaspTopModel();
        $this->contreMesure = new OwaspContreMesureModel();
        $this->session = session();
        // Vérifie la session et le rôle avant d'autoriser l'accès au contrôleur.
        $utilisateur = $this->session->get('utilisateur');
        if ($utilisateur && $utilisateur->role === 'admin') {
            $this->utilisateur = $utilisateur;
        } else {
            throw PageNotFoundException::forPageNotFound('Accès refusé');
        }
    }

    /** Affiche la page de gestion des tops avec la liste des tops enregistrés.
     * @author Manuelle Kévin
     * @since 1.0.0
     * @package Cyber4all
     */
    public function index()
    {
        $data = ['tops' => $this->top->findAll()];
        return view('header') .
            view('admin/owasp/choixContenu', $data) .
            view('footer');
    }

    /** Vérifie le rôle de la session avant l'exécution d'une action réservée aux administrateurs.
     * @throws PageNotFoundException Si aucun administrateur n'est connecté.
     * @author Manuelle Kévin
     * @since 1.0.0
     * @package Cyber4all
     */
    private function verifierAdmin(): void
    {
        $utilisateur = session()->get('utilisateur');
        if (! $utilisateur || ($utilisateur->role ?? null) !== 'admin') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    /** Transmet au modèle les champs du formulaire pour créer un top
     * Renvoie la page de création d'un top avec le nouveau top. d'afficher
     * @author Manuelle Kévin
     * @since 1.0.0
     * @package Cyber4all
     */
    public function ajouterTop()
    {
        $this->verifierAdmin();
        $data = $this->request->getPost(['id_top', 'nom_top', 'edition_top', 'libelle_top']);
        $this->top->ajouterTop($data);
        return redirect()->back();
    }

    /** Valide et enregistre le nom, l'édition et le libellé d'un top existant.
     * Redirection avec le résultat de la validation ou de la modification.
     * @param string $id Identifiant du top à modifier.
     * @since 1.0.0
     * @author Manuelle Kévin
     * @package Cyber4all
     */
    public function modifierTop(string $id)
    {
        $this->verifierAdmin();
        if (! $this->validate([
            'nom_top' => 'required|max_length[12]',
            'edition_top' => 'required|max_length[12]',
            'libelle_top' => 'required|max_length[255]',
        ])) {
            return redirect()->back()->with('erreur', 'Tous les champs du top doivent être remplis.');
        }
        $this->top->update($id, $this->request->getPost(['nom_top', 'edition_top', 'libelle_top']));
        return redirect()->back()->with('succes', 'Le top a été modifié.');
    }

    /** Demande au modèle de supprimer le top indiqué, puis revient à la page précédente.
     * @param string $id Identifiant du top à supprimer.
     * @author Manuelle Kévin
     * @since 1.0.0
     * @package Cyber4all
     */
    public function supprimerTop(string $id)
    {
        $this->verifierAdmin();
        foreach ($this->menace->getMenaces($id) as $menace) {
            if (! $this->contreMesure->supprimerContreMesuresMenace((int) $menace->id_menace)) {
                return redirect()->back()->with('erreur', 'Les contre-mesures du top n’ont pas pu être supprimées.');
            }
        }
        if (! $this->menace->supprimerMenacesTop($id)) {
            return redirect()->back()->with('erreur', 'Les menaces du top n’ont pas pu être supprimées.');
        }
        if (! $this->top->supprimerTopSansMenaces($id)) {
            return redirect()->back()->with('erreur', 'Le top n’a pas pu être supprimé.');
        }
        return redirect()->back()->with('succes', 'Le top et son contenu ont été supprimés.');
    }

    /** Récupère un top et ses menaces, puis affiche la page de gestion de son contenu.
     * @param string $id Identifiant du top à afficher.
     * @author Manuelle Kévin
     * @since 1.0.0
     * @package Cyber4all
     */
    public function choixTop($id)
    {
        $this->verifierAdmin();
        $top = $this->top->getTopById($id);
        $data = [
            'top' => $top,
            'menaces' => $this->menace->getMenaces($id),
        ];
        return view('header') .
            view('admin/owasp/tabOwaspContenu', $data) .
            view('footer');
    }

    /** Récupère une menace et ses contre-mesures pour alimenter leur formulaire de modification.
     * @param string $top Identifiant du top auquel appartient la menace.
     * @param int $id Identifiant de la menace à modifier.
     * @author Manuelle Kévin
     * @since 1.0.0
     * @package Cyber4all
     */
    public function modifElement(string $top, int $id)
    {
        $menace = $this->menace->getMenace($top, $id);
        $data = [
            'menace' => $menace,
            'contreMesures' => $this->menace->getMenaceContreMesures($id),
            'topId' => $top,
            'menaceId' => $id,
        ];

        return view('header') .
            view('admin/owasp/modifElement', $data) .
            view('footer');
    }

    /** Transmet au modèle les champs soumis afin de mettre à jour une menace.
     * @param string $top Identifiant du top associé à la menace.
     * @param int $id Identifiant de la menace à mettre à jour.
     * @author Manuelle Kévin
     * @since 1.0.0
     * @package Cyber4all
     */
    public function enregistrerMenace(string $top, int $id)
    {
        $this->verifierAdmin();
        $data = [
            'nom_menace' => $this->request->getPost('nom_menace'),
            'desc_menace' => $this->request->getPost('desc_menace'),
            'prog_menace' => $this->request->getPost('prog_menace'),
        ];
        $this->menace->updateMenace($id, $data);
        return redirect()->back()->with('succes', 'La menace a été enregistrée.');
    }

    /** Crée une contre-mesure à partir des champs soumis et l'associe à une menace.
     * @param string $top Identifiant du top associé à la menace.
     * @param int $id Identifiant de la menace à laquelle rattacher la contre-mesure.
     * @author Manuelle Kévin
     * @since 1.0.0
     * @package Cyber4all
     */
    public function ajouterContreMesure(string $top, int $id)
    {
        $data = [
            'desc_cm' => $this->request->getPost('nouvelle_desc_cm'),
            'prog_cm' => $this->request->getPost('nouveau_prog_cm'),
        ];
        $this->contreMesure->ajouterContreMesure($id, $data);
        return redirect()->back()->with('succes', 'La contre-mesure a été ajoutée.');
    }

    /** Transmet au modèle les nouvelles valeurs d'une contre-mesure.
     * @param string $top Identifiant du top associé à la menace.
     * @param int $id Identifiant de la menace propriétaire de la contre-mesure.
     * @param int $cmId Identifiant de la contre-mesure à modifier.
     * @author Manuelle Kévin
     * @since 1.0.0
     * @package Cyber4all
     */
    public function enregistrerContreMesure(string $top, int $id, int $cmId)
    {
        $this->verifierAdmin();
        $data = [
            'desc_cm' => $this->request->getPost('desc_cm'),
            'prog_cm' => $this->request->getPost('prog_cm'),
        ];
        $this->contreMesure->updateContreMesure($id, $cmId, $data);
        return redirect()->back()->with('succes', 'La contre-mesure a été enregistrée.');
    }

    /** Demande au modèle de supprimer la contre-mesure désignée, puis revient à la page précédente.
     * @param string $top Identifiant du top associé à la menace.
     * @param int $id Identifiant de la menace propriétaire de la contre-mesure.
     * @param int $cmId Identifiant de la contre-mesure à supprimer.
     * @author Manuelle Kévin
     * @since 1.0.0
     * @package Cyber4all
     */
    public function supprimerContreMesure(string $top, int $id, int $cmId)
    {
        $this->verifierAdmin();
        $this->contreMesure->supprimerContreMesure($id, $cmId);
        return redirect()->back()->with('succes', 'La contre-mesure a été supprimée.');
    }

    /** Affiche le formulaire de création d'une menace pour le top demandé.
     * @param string $idTop Identifiant du top concerné.
     * @throws PageNotFoundException Si le top n'existe pas.
     * @author Manuelle Kévin
     * @since 1.0.0
     * @package Cyber4all
     */
    public function ajouterMenace(string $idTop): string
    {
        $this->verifierAdmin();
        $top = $this->top->getTopById(strtoupper($idTop));
        if ($top === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('header')
            . view('admin/owasp/ajoutMenace', ['top' => $top]) .
            view('footer');
    }

    /** Valide les champs soumis puis demande au modèle de créer une menace pour le top indiqué.
     * @param string $idTop Identifiant du top auquel associer la nouvelle menace.
     * @author Kévin Manuelle
     * @since 1.0.0
     * @package Cyber4all
     */
    public function enregistrerNouvelleMenace(string $idTop)
    {
        $this->verifierAdmin();
        $top = $this->top->getTopById(strtoupper($idTop));
        if ($top === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $regles = [
            'nom_menace' => [
                'label' => 'Nom',
                'rules' => 'required|min_length[3]|max_length[100]',
            ],
            'desc_menace' => [
                'label' => 'Description',
                'rules' => 'required|min_length[10]',
            ],
            'prog_menace' => [
                'label' => 'Code',
                'rules' => 'required|max_length[50]',
            ],
        ];

        if (! $this->validate($regles)) {
            return redirect()->back()->withInput()->with('erreur', 'Veuillez corriger les erreurs.');
        }
        $data = $this->request->getPost(['nom_menace', 'desc_menace', 'prog_menace']);
        $data['tops_id'] = $top->id_top;

        $this->menace->ajouterMenace($data);
        return redirect()->to(site_url('floribondant/owasp/contenu/' . $top->id_top));
    }

    /** Supprime les contre-mesures associées à une menace, puis demande la suppression de cette menace.
     * @param int $id Identifiant de la menace à supprimer.
     * @author Manuelle Kévin
     * @since 1.0.0
     * @package Cyber4all
     */
    public function supprimerElement(int $id)
    {
        $this->verifierAdmin();
        $this->contreMesure->supprimerContreMesuresMenace($id);
        $this->menace->supprimerMenace($id);
        return redirect()->back();

    }
}
