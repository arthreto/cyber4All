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
 * Vue d'ensemble :
 * - index()            : liste des leçons (filtre par thème, tri par colonne, pagination)
 * - leconAjouter()     : formulaire d'ajout ET de modification (même méthode, voir son commentaire)
 * - leconSupprimer()   : « suppression douce » : la leçon passe inactive (actif = 0), rien n'est effacé
 * - leconReactiver()   : remet une leçon inactive en ligne, si elle est toujours valide
 *
 * Les outils communs aux listes (filtre, tri, pages, nom déjà pris…) sont dans
 * le contrôleur parent AdminController : ce contrôleur ne fait que les appeler.
 * Le contrôle « l'utilisateur est admin » est aussi fait par le parent (constructeur).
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
     * Tout l'état de la liste est dans l'URL (paramètres GET) :
     *   ?id_theme=2&tri=titre&ordre=desc&page=3
     * Chaque lien de la page (thème, en-tête de colonne, numéro de page) reconstruit
     * cette URL en gardant les autres paramètres : c'est le rôle de $parametresTri
     * et $parametresTheme, transmis aux fonctions du parent.
     *
     * Étapes : lire les paramètres → charger les leçons triées → les réordonner
     * (nouvelle en premier, inactives à la fin) → découper la page → préparer les liens.
     *
     * @return string
     * @author Raphael BIERLAIRE
     */
    public function index()
    {
        // Adresse de la liste, réutilisée pour construire tous les liens
        $base = 'floribondant/theme/lecons';

        // Colonnes triables. Pour chacune :
        // - entete : texte affiché dans l'en-tête du tableau
        // - phrase / asc / desc : morceaux des phrases « Trier par titre, de A à Z »
        //   (infobulle) et « Leçons triées par titre, de A à Z. » (rappel du tri)
        // La clé (titre, theme…) est la valeur de ?tri= et doit exister dans LeconModel::getAllLecons().
        $colonnes = [
            'titre'      => ['entete' => 'Titre', 'phrase' => 'par titre', 'asc' => 'de A à Z', 'desc' => 'de Z à A'],
            'theme'      => ['entete' => 'Thème', 'phrase' => 'par thème', 'asc' => 'de A à Z', 'desc' => 'de Z à A'],
            'auteur'     => ['entete' => 'Auteur', 'phrase' => 'par auteur', 'asc' => 'de A à Z', 'desc' => 'de Z à A'],
            'date_ajout' => ['entete' => 'Ajoutée le', 'phrase' => 'par date d\'ajout', 'asc' => 'de la plus ancienne à la plus récente', 'desc' => 'de la plus récente à la plus ancienne'],
            'date_modif' => ['entete' => 'Dernière modification', 'phrase' => 'par date de modification', 'asc' => 'de la plus ancienne à la plus récente', 'desc' => 'de la plus récente à la plus ancienne'],
        ];

        // -1 = tous les thèmes (aucun ?id_theme= dans l'URL)
        $themeSelect = (int) ($this->request->getGet('id_theme') ?? -1);

        // Sécurité : seules les clés de $colonnes sont acceptées.
        // Une valeur tapée à la main dans l'URL (?tri=mot_de_passe) est ignorée.
        $tri = $this->request->getGet('tri');
        if (! in_array($tri, array_keys($colonnes), true)) {
            $tri = null; // colonne inconnue ou absente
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

        // Leçon qui vient d'être ajoutée ou modifiée, en premier ; les leçons inactives (supprimées) à la fin.
        // « Flashdata » : valeur de session lue UNE seule fois. Elle est posée par
        // ->with('id_nouveau', …) dans leconAjouter() / leconReactiver(), juste avant la redirection
        // vers cette liste. Au rechargement suivant, elle a disparu : la leçon reprend sa place.
        $idNouveau = (int) ($this->session->getFlashdata('id_nouveau') ?? 0);
        $lecons = $this->ordonnerListe($lecons, $idNouveau);

        // Pagination : toutes les leçons sont chargées, puis array_slice() garde celles de la page.
        // Simple et suffisant pour quelques centaines de leçons (sinon il faudrait LIMIT / OFFSET en SQL).
        $parPage = 20;
        $totalLecons = count($lecons);
        $nbPages = max(1, (int) ceil($totalLecons / $parPage));

        // Page hors limites (?page=0, ?page=999) : ramenée entre 1 et la dernière page
        $page = (int) ($this->request->getGet('page') ?? 1);
        if ($page < 1) {
            $page = 1;
        }
        if ($page > $nbPages) {
            $page = $nbPages;
        }

        // Paramètres à garder dans les liens :
        // - un clic sur un thème garde le tri ($parametresTri)
        // - un clic sur une colonne garde le thème ($parametresTheme)
        // - un numéro de page garde les deux
        // Changer de thème ou de tri renvoie volontairement à la page 1 (pas de ?page= dans ces liens).
        $parametresTri = [];
        if ($tri !== null) {
            $parametresTri = ['tri' => $tri, 'ordre' => $ordre];
        }
        $parametresTheme = [];
        if ($themeSelect > 0) {
            $parametresTheme = ['id_theme' => $themeSelect];
        }

        // Le formulaire en cours de saisie est gardé en session (voir leconAjouter()).
        // Revenir à la liste = abandonner la saisie : on l'efface pour repartir d'un formulaire propre.
        $this->session->remove('leconForm');

        $leconList = array_slice($lecons, ($page - 1) * $parPage, $parPage);

        // Leçons inactives de la page : raison qui empêche la réactivation (null = réactivable).
        // Calculée seulement pour la page affichée, pas pour toutes les leçons.
        // La vue s'en sert pour griser le bouton « Réactiver » et afficher la raison en infobulle.
        $raisonsReactivation = [];
        foreach ($leconList as $lecon) {
            if ((int) ($lecon->actif ?? 1) !== 1) {
                $raisonsReactivation[(int) $lecon->id] = $this->raisonNonReactivable((int) $lecon->id);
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
     * « Suppression » d'une leçon : elle n'est pas effacée de la base, elle passe inactive (actif = 0).
     * Elle n'est plus affichée sur le site et s'affiche à la fin de la liste.
     * Pour la réactiver : bouton « Réactiver » de la liste (leconReactiver).
     *
     * @param int $idLecon Identifiant de la leçon à désactiver
     * @return \CodeIgniter\HTTP\RedirectResponse Redirection vers la liste des leçons, avec un message
     *
     * @author Raphael BIERLAIRE
     */
    public function leconSupprimer(int $idLecon)
    {
        // Suppression uniquement par le formulaire (POST + jeton CSRF) : un simple lien ne doit rien supprimer
        if (! $this->request->is('post')) {
            return redirect()->to(base_url('floribondant/theme/lecons'));
        }

        if ($this->lecon_model->getLeconById($idLecon) === null) {
            throw PageNotFoundException::forPageNotFound('Leçon introuvable');
        }

        if ($this->lecon_model->updateLecon(['actif' => 0], $idLecon)) {
            return redirect()->to(site_url('floribondant/theme/lecons'))
                ->with('success', 'Leçon supprimée : elle est désactivée et rangée à la fin de la liste.');
        }

        return redirect()->to(site_url('floribondant/theme/lecons'))
            ->with('error', "La leçon n'a pas pu être supprimée. Veuillez réessayer.");
    }

    /**
     * Réactivation d'une leçon supprimée (désactivée), seulement si elle est valide.
     *
     * @param int $idLecon Identifiant de la leçon à réactiver
     * @return \CodeIgniter\HTTP\RedirectResponse Redirection vers la liste des leçons, avec un message
     *
     * @author Raphael BIERLAIRE
     */
    public function leconReactiver(int $idLecon)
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
            ->with('id_nouveau', $idLecon) // affichée en premier dans la liste
            ->with('success', 'Leçon réactivée : elle est de nouveau affichée sur le site.');
    }

    /**
     * Vérifie qu'une leçon inactive peut être réactivée (mêmes règles que le formulaire).
     *
     * Pourquoi ? Pendant qu'une leçon est inactive, son thème a pu être supprimé, ou elle a pu
     * être enregistrée inactive avec un titre trop court. La réactiver sans vérifier mettrait
     * en ligne une leçon invalide.
     *
     * ATTENTION : les limites ici (titre 3 à 150 caractères, contenu non vide) doivent rester
     * identiques aux règles de validation de leconAjouter(). Si on en change une, changer l'autre.
     *
     * Utilisée à deux endroits : index() (bouton grisé + infobulle) et leconReactiver()
     * (nouvelle vérification au moment du clic, car la page a pu être ouverte depuis longtemps).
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
        if ((int) ($lecon->actif ?? 1) === 1) {
            return 'elle est déjà active.';
        }
        if ($this->theme_model->find((int) $lecon->id_theme) === null) {
            return "son thème n'existe plus : modifiez-la pour en choisir un autre.";
        }

        $longueurTitre = mb_strlen(trim((string) $lecon->titre));
        if ($longueurTitre < 3 || $longueurTitre > 150) {
            return 'son titre doit contenir entre 3 et 150 caractères : modifiez-la.';
        }
        if (trim((string) $lecon->contenu) === '') {
            return 'son contenu est vide : modifiez-la.';
        }

        return null;
    }

    /**
     * Ajout ou modification d'une leçon.
     *
     * Une seule méthode pour les deux cas :
     * - floribondant/theme/lecons/ajouter         → $idLeconModif = null  → ajout
     * - floribondant/theme/lecons/modifier/12     → $idLeconModif = 12    → modification
     *
     * Le formulaire saisi est gardé en session ('leconForm', un objet LeconForm).
     * Ainsi, après une erreur de validation, l'admin retrouve tout ce qu'il a tapé.
     * $form->modifier retient l'id de la leçon en cours de modification (vide pour un ajout).
     *
     * Déroulement :
     * 1. Récupérer le formulaire en session, ou en créer un (rempli avec la leçon en modification)
     * 2. Si POST avec action = "enregistrer" : valider, puis enregistrer et rediriger vers la liste
     * 3. Sinon (première ouverture ou erreur) : afficher le formulaire avec $errors
     *
     * L'auteur (id_auteur) est enregistré à la création, le dernier modificateur
     * (id_auteur_modif) à chaque modification. Les dates sont remplies par LeconModel ($useTimestamps).
     *
     * @param int|null $idLeconModif Identifiant de la leçon à modifier, null pour un ajout.
     * @return mixed
     *
     * @author Raphael BIERLAIRE
     */
    public function leconAjouter(?int $idLeconModif = null)
    {
        $form = $this->session->get('leconForm');

        // Le formulaire en session concerne une AUTRE leçon (ou un ajout alors qu'on modifie) :
        // on l'ignore, sinon on afficherait la saisie d'une leçon dans le formulaire d'une autre.
        // (int) des deux côtés : null et 0 signifient tous les deux « ajout ».
        if ($form !== null && (int) ($form->modifier ?? 0) !== (int) ($idLeconModif ?? 0)) {
            $form = null;
        }

        // Pas de saisie en cours : formulaire vide (ajout) ou pré-rempli avec la leçon (modification)
        if ($form === null) {
            $form = new LeconForm();

            if ($idLeconModif !== null) {
                $lecon = $this->lecon_model->getLeconById($idLeconModif);

                if ($lecon === null) {
                    throw PageNotFoundException::forPageNotFound('Leçon introuvable');
                }

                $form->fill($lecon->toArray());
                $form->modifier = $idLeconModif;

                // Informations affichées en lecture seule en haut du formulaire.
                // Les utilisateurs sont dans une autre base : on ne peut pas faire de JOIN,
                // d'où un appel à UtilisateurModel. ?-> renvoie null si l'utilisateur n'existe plus.
                $form->auteur       =$this->utilisateur_model->getUtilisateurById($lecon->id_auteur)?->pseudo;
                $form->auteur_modif = (isset($lecon->id_auteur_modif) ? $this->utilisateur_model->getUtilisateurById($lecon->id_auteur_modif)?->pseudo : null);
                $form->date_ajout   = $this->formaterDate($lecon->date_ajout);
                $form->date_modif   = $this->formaterDate($lecon->date_modif);
            }
        }

        $errors = [];

        if ($this->request->is('post')) {

            // On garde d'abord la saisie dans le formulaire (même si elle est invalide),
            // pour la réafficher en cas d'erreur. Seuls ces 4 champs sont repris du POST :
            // un champ ajouté à la main (ex. id_auteur) est ignoré.
            $form->fill($this->request->getPost(['id_theme', 'titre', 'contenu', 'actif']));

            // Valeur du bouton d'envoi (name="action" value="enregistrer" dans formLecon.php)
            $action = $this->request->getPost('action');

            if ($action === 'enregistrer') {
                // Données à valider puis enregistrer. 'actif' vaut '0' si la case est décochée
                // (champ caché envoyé avant la case, voir formLecon.php).
                $formData = [
                    'id_theme' => $this->request->getPost('id_theme') ?? '',
                    'titre'    => trim($this->request->getPost('titre') ?? ''),
                    'contenu'  => $this->request->getPost('contenu') ?? '',
                    'actif'    => $this->request->getPost('actif') ?? '0',
                ];

                // Règles de validation CodeIgniter : 'rules' liste les règles séparées par |,
                // 'errors' donne le message affiché pour chaque règle non respectée.
                // ATTENTION : garder les mêmes limites que raisonNonReactivable().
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
                } elseif ($this->theme_model->find((int) $formData['id_theme']) === null) {
                    // Le numéro est valide  mais aucun thème n'a cet id
                    $errors['id_theme'] = "Le thème choisi n'existe pas.";
                }

                // Deux leçons ne peuvent pas avoir le même titre (leçons supprimées comprises)
                if (! isset($errors['titre'])
                    && $this->nomDejaPris($this->lecon_model, 'titre', $formData['titre'], empty($form->modifier) ? null : (int) $form->modifier)) {
                    $errors['titre'] = 'Une leçon possède déjà le même titre.';
                }

                // Aucune erreur : enregistrement, puis redirection vers la liste.
                // La redirection (et non un simple affichage) évite qu'un F5 renvoie le formulaire
                // et crée la leçon une deuxième fois (principe « Post / Redirect / Get »).
                if (empty($errors)) {
                    $estModification = !empty($form->modifier);

                    // Id de la leçon enregistrée (false si l'enregistrement échoue)
                    $idLecon = false;

                    if ($estModification) {
                        $formData['id_auteur_modif'] = $this->utilisateur->id;
                        if ($this->lecon_model->updateLecon($formData, (int) $form->modifier)) {
                            $idLecon = (int) $form->modifier;
                        }
                    } else {
                        $formData['id_auteur'] = $this->utilisateur->id;
                        $idLecon = $this->lecon_model->creerLecon($formData);
                    }

                    if ($idLecon !== false) {
                        $this->session->remove('leconForm');

                        return redirect()->to(site_url('floribondant/theme/lecons'))
                            ->with('id_nouveau', $idLecon) // affichée en premier dans la liste
                            ->with('success', $estModification
                                ? 'Leçon modifiée avec succès !'
                                : 'Leçon créée avec succès !');
                    }

                    $errors['enregistrement'] = "La leçon n'a pas pu être enregistrée. Veuillez réessayer.";
                }
            }

            // On arrive ici seulement en cas d'erreur : la saisie est gardée pour le prochain affichage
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
     * Formate une date de la base (« 2026-11-30 14:05:00 » → « 30/11/2026 14:05 »)
     *
     * @param mixed $date Date à formater
     * @return string|null Date formatée, ou null si aucune date.
     *
     * @author Raphael BIERLAIRE
     */
    private function formaterDate(mixed $date): ?string
    {
        if ($date === null || $date === '') {
            return null;
        }

        return Time::parse((string) $date)->format('d/m/Y H:i');
    }
}
