<?php

namespace App\Controllers\admin;

use App\Entities\LeconForm;
use App\Models\LeconModel;
use App\Models\UtilisateurModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\I18n\Time;

/**
 * Ce controller gère les leçons de l'Espace compréhension SIO (administration)
 *
 * @since 2.0.0
 * @package Cyber4all
 * @author Raphael BIERLAIRE
 */
class AdminLeconController extends AdminController
{
    protected LeconModel $lecon_model;
    protected UtilisateurModel $utilisateur_model;

    public function __construct()
    {
        parent::__construct();

        $this->lecon_model = new LeconModel();
        $this->utilisateur_model = new UtilisateurModel();
    }

    /**
     * Liste des leçons
     *
     * @return string
     * @author Raphael BIERLAIRE
     */
    public function index()
    {
        // Adresse de la liste
        $base = 'floribondant/theme/lecons';

        // Colonnes triables
        $colonnes = [
            'titre'      => ['entete' => 'Titre', 'phrase' => 'par titre', 'asc' => 'de A à Z', 'desc' => 'de Z à A'],
            'theme'      => ['entete' => 'Thème'],
            'auteur'     => ['entete' => 'Auteur', 'phrase' => 'par auteur', 'asc' => 'de A à Z', 'desc' => 'de Z à A'],
            'date_ajout' => ['entete' => 'Ajoutée le', 'phrase' => 'par date d\'ajout', 'asc' => 'de la plus ancienne à la plus récente', 'desc' => 'de la plus récente à la plus ancienne'],
            'date_modif' => ['entete' => 'Dernière modification', 'phrase' => 'par date de modification', 'asc' => 'de la plus ancienne à la plus récente', 'desc' => 'de la plus récente à la plus ancienne'],
        ];

        // -1 pour tous les thèmes
        $themeSelect = get_int('id_theme', -1);

        // Seules les colonnes triables (avec une phrase) sont acceptées
        $tri = $this->request->getGet('tri');
        if (! is_string($tri) || ! isset($colonnes[$tri]['phrase'])) {
            $tri = null;
        }

        $ordre = 'asc';
        if ($this->request->getGet('ordre') === 'desc') {
            $ordre = 'desc';
        }

        // Leçons du thème choisi (null pour tous les thèmes)
        $idTheme = null;
        if ($themeSelect > 0) {
            $idTheme = $themeSelect;
        }
        $lecons = $this->lecon_model->getAllLecons($idTheme, $tri, $ordre);

        // Leçon ajoutée ou modifiée en premier, leçons inactives à la fin
        $idNouveau = (int) ($this->session->getFlashdata('id_nouveau') ?? 0);
        $lecons = $this->ordonnerListe($lecons, $idNouveau);

        // Pagination
        $parPage = 20;
        $totalLecons = count($lecons);
        $nbPages = max(1, (int) ceil($totalLecons / $parPage));

        // Page ramenée entre 1 et la dernière page
        $page = get_int('page', 1);
        if ($page < 1) {
            $page = 1;
        }
        if ($page > $nbPages) {
            $page = $nbPages;
        }

        // Paramètres à garder dans les liens
        $parametresTri = [];
        if ($tri !== null) {
            $parametresTri = ['tri' => $tri, 'ordre' => $ordre];
        }
        $parametresTheme = [];
        if ($themeSelect > 0) {
            $parametresTheme = ['id_theme' => $themeSelect];
        }

        // Abandon du formulaire en cours de saisie
        $this->session->remove('leconForm');

        $leconList = array_slice($lecons, ($page - 1) * $parPage, $parPage);

        // Leçons inactives de la page, raison qui empêche la réactivation (null = réactivable)
        $raisonsReactivation = [];
        foreach ($leconList as $lecon) {
            if ($lecon->actif != 1) {
                $raisonsReactivation[$lecon->id] = $this->raisonNonReactivable($lecon->id);
            }
        }

        $data = [
            'onglet'       => 'lecons',
            'themeSelect'  => $themeSelect,
            'leconList'    => $leconList,
            'raisonsReactivation' => $raisonsReactivation,
            'idNouveau'    => $idNouveau,
            'totalLecons'  => $totalLecons,
            'filtreThemes' => $this->filtreThemes($base, $this->theme_model->getAllThemes(), $themeSelect, $parametresTri),
            'colonnes'     => $this->colonnesTri($base, $colonnes, $tri, $ordre, $parametresTheme),
            'messageTri'   => $this->messageTri('Leçons triées', $colonnes, $tri, $ordre),
            'urlSansTri'   => $this->adresseListe($base, $parametresTheme),
            'pages'        => $this->pagesListe($base, $nbPages, $page, $parametresTheme + $parametresTri),
        ];

        return view('header')
            . view('notice')
            . view('admin/tracabilite/onglets', $data)
            . view('admin/tracabilite/adminLecons', $data)
            . view('footer');
    }

    /**
     * Désactivation d'une leçon : elle n'est plus affichée sur le site.
     *
     * @param int $idLecon Identifiant de la leçon à désactiver
     * @return \CodeIgniter\HTTP\RedirectResponse Redirection vers la liste des leçons
     *
     * @author Raphael BIERLAIRE
     */
    public function desactiverLecon(int $idLecon)
    {
        // Désactivation uniquement par le formulaire (POST)
        if (! $this->request->is('post')) {
            return redirect()->to(base_url('floribondant/theme/lecons'));
        }

        if ($this->lecon_model->getLeconById($idLecon) === null) {
            throw PageNotFoundException::forPageNotFound('Leçon introuvable');
        }

        if ($this->lecon_model->updateLecon(['actif' => 0], $idLecon)) {
            return redirect()->to(site_url('floribondant/theme/lecons'))
                ->with('success', 'Leçon désactivée : elle est rangée à la fin de la liste.');
        }

        return redirect()->to(site_url('floribondant/theme/lecons'))
            ->with('error', "La leçon n'a pas pu être désactivée. Veuillez réessayer.");
    }

    /**
     * Suppression définitive d'une leçon désactivée.
     *
     * @param int $idLecon Identifiant de la leçon à supprimer
     * @return \CodeIgniter\HTTP\RedirectResponse Redirection vers la liste des leçons
     *
     * @author Raphael BIERLAIRE
     */
    public function supprimerLecon(int $idLecon)
    {
        // Suppression uniquement par le formulaire (POST)
        if (! $this->request->is('post')) {
            return redirect()->to(base_url('floribondant/theme/lecons'));
        }

        $lecon = $this->lecon_model->getLeconById($idLecon);

        if ($lecon === null) {
            throw PageNotFoundException::forPageNotFound('Leçon introuvable');
        }

        // Seule une leçon désactivée peut être supprimée
        if ((int) $lecon->actif === 1) {
            return redirect()->to(site_url('floribondant/theme/lecons'))
                ->with('error', 'Désactivez la leçon avant de la supprimer définitivement.');
        }

        if (! $this->lecon_model->deleteLeconById($idLecon)) {
            return redirect()->to(site_url('floribondant/theme/lecons'))
                ->with('error', "La leçon n'a pas pu être supprimée. Veuillez réessayer.");
        }

        return redirect()->to(site_url('floribondant/theme/lecons'))
            ->with('success', 'Leçon « ' . $lecon->titre . ' » supprimée définitivement.');
    }

    /**
     * Réactivation d'une leçon désactivée, seulement si elle est valide.
     *
     * @param int $idLecon Identifiant de la leçon à réactiver
     * @return \CodeIgniter\HTTP\RedirectResponse Redirection vers la liste des leçons
     *
     * @author Raphael BIERLAIRE
     */
    public function reactiverLecon(int $idLecon)
    {
        $raison = $this->raisonNonReactivable($idLecon);

        if ($raison !== null) {
            return redirect()->to(site_url('floribondant/theme/lecons'))
                ->with('error', 'La leçon ne peut pas être réactivée : ' . $raison);
        }

        if (! $this->lecon_model->updateLecon(['actif' => 1], $idLecon)) {
            return redirect()->to(site_url('floribondant/theme/lecons'))
                ->with('error', "La leçon n'a pas pu être réactivée. Veuillez réessayer.");
        }

        return redirect()->to(site_url('floribondant/theme/lecons'))
            ->with('id_nouveau', $idLecon)
            ->with('success', 'Leçon réactivée : elle est de nouveau affichée sur le site.');
    }

    /**
     * Vérifie qu'une leçon inactive peut être réactivée
     *
     * @param int $idLecon Identifiant de la leçon
     * @return string|null Raison du refus, ou null si la leçon peut être réactivée.
     *
     * @author Raphael BIERLAIRE
     */
    private function raisonNonReactivable(int $idLecon): ?string
    {
        $lecon = $this->lecon_model->getLeconById($idLecon);

        if ($lecon === null) {
            return "cette leçon n'existe pas.";
        }
        if ($lecon->actif === 1) {
            return 'elle est déjà active.';
        }
        if ($this->theme_model->find($lecon->id_theme) === null) {
            return "son thème n'existe plus : modifiez-la pour en choisir un autre.";
        }

        $longueurTitre = mb_strlen(trim($lecon->titre));
        if ($longueurTitre < 3 || $longueurTitre > 150) {
            return 'son titre doit contenir entre 3 et 150 caractères : modifiez-la.';
        }
        if (trim($lecon->contenu) === '') {
            return 'son contenu est vide : modifiez-la.';
        }

        return null;
    }

    /**
     * Ajout ou modification d'une leçon.
     *
     * @param int|null $idLeconModif Identifiant de la leçon à modifier, null pour un ajout.
     * @return mixed
     *
     * @author Raphael BIERLAIRE
     */
    public function ajouterLecon(?int $idLeconModif = null)
    {
        $form = $this->session->get('leconForm');

        // Formulaire en session d'une autre leçon : ignoré
        if ($form !== null && $form->modifier !== $idLeconModif) {
            $form = null;
        }

        // Pas de saisie en cours (vide) ou pré-rempli avec la leçon (modification)
        if ($form === null) {
            $form = new LeconForm();

            if ($idLeconModif !== null) {
                $lecon = $this->lecon_model->getLeconById($idLeconModif);

                if ($lecon === null) {
                    throw PageNotFoundException::forPageNotFound('Leçon introuvable');
                }

                $form->fill($lecon->toArray());
                $form->modifier = $idLeconModif;

                // Informations affichées en lecture seule en haut du formulaire
                $form->auteur       =$this->utilisateur_model->getUtilisateurById($lecon->id_auteur)?->pseudo;
                $form->auteur_modif = (isset($lecon->id_auteur_modif) ? $this->utilisateur_model->getUtilisateurById($lecon->id_auteur_modif)?->pseudo : null);
                $form->date_ajout   = $this->formaterDate($lecon->date_ajout);
                $form->date_modif   = $this->formaterDate($lecon->date_modif);
            }
        }

        $errors = [];

        if ($this->request->is('post')) {

            // Saisie gardée pour réafficher le formulaire en cas d'erreur
            $form->fill($this->request->getPost(['id_theme', 'titre', 'contenu', 'actif']));
            $action = $this->request->getPost('action');

            if ($action === 'enregistrer') {
                // Données à valider puis enregistrer
                $formData = [
                    'id_theme' => $this->request->getPost('id_theme'),
                    'titre'    => trim($form->titre),
                    'contenu'  => $form->contenu,
                    'actif'    => $this->request->getPost('actif') ?? '0',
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
                        'rules' => 'required|min_length[3]|max_length[150]',
                        'errors' => [
                            'required' => 'Veuillez renseigner un titre.',
                            'min_length' => 'Le titre doit contenir au moins 3 caractères.',
                            'max_length' => 'Le titre ne peut pas dépasser 150 caractères.',
                        ],
                    ],
                    'contenu' => [
                        'label' => 'Contenu',
                        'rules' => 'required',
                        'errors' => [
                            'required' => 'Veuillez renseigner le contenu de la leçon.',
                        ],
                    ],
                    'actif' => [
                        'label' => 'Statut',
                        'rules' => 'required|in_list[0,1]',
                        'errors' => [
                            'required' => 'Veuillez définir le statut de la leçon.',
                            'in_list' => 'Le statut de la leçon est invalide.',
                        ],
                    ],
                ];

                if (!$this->validateData($formData, $rules)) {
                    $errors = $this->validator->getErrors();
                } elseif ($this->theme_model->find($form->id_theme) === null) {
                    // Aucun thème n'a cet id
                    $errors['id_theme'] = "Le thème choisi n'existe pas.";
                }

                // Deux leçons ne peuvent pas avoir le même titre (leçons désactivées comprises)
                if (! isset($errors['titre'])
                    && $this->nomDejaPris($this->lecon_model, 'titre', $formData['titre'], empty($form->modifier) ? null : $form->modifier)) {
                    $errors['titre'] = 'Une leçon possède déjà le même titre.';
                }

                if (empty($errors)) {
                    $estModification = !empty($form->modifier);

                    // Id de la leçon enregistrée (false si l'enregistrement échoue)
                    $idLecon = false;

                    if ($estModification) {
                        $formData['id_auteur_modif'] = $this->utilisateur->id;
                        if ($this->lecon_model->updateLecon($formData, $form->modifier)) {
                            $idLecon = $form->modifier;
                        }
                    } else {
                        $formData['id_auteur'] = $this->utilisateur->id;
                        $idLecon = $this->lecon_model->insertLecon($formData);
                    }

                    if ($idLecon !== false) {
                        $this->session->remove('leconForm');

                        return redirect()->to(site_url('floribondant/theme/lecons'))
                            ->with('id_nouveau', $idLecon)
                            ->with('success', $estModification
                                ? 'Leçon modifiée avec succès !'
                                : 'Leçon créée avec succès !');
                    }

                    $errors['enregistrement'] = "La leçon n'a pas pu être enregistrée. Veuillez réessayer.";
                }
            }

            // En cas d'erreur, la saisie est gardée en session
            $this->session->set('leconForm', $form);
        }

        $data = [
            'form' => $form,
            'themeList' => $this->theme_model->getAllThemes(),
            'errors' => $errors,
        ];

        return view('header')
            . view('notice')
            . view('admin/tracabilite/formLecon', $data)
            . view('footer');
    }

    /**
     * Formate une date de la base
     *
     * @param Time|null $date Date à formater
     * @return string|null Date formatée, ou null si aucune date.
     *
     * @author Raphael BIERLAIRE
     */
    private function formaterDate(?Time $date): ?string
    {
        if ($date === null) {
            return null;
        }

        return $date->format('d/m/Y H:i');
    }
}
