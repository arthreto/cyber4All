<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Entities\Utilisateur;
use App\Models\ThemeModel;
use App\Models\UtilisateurModel;
use CodeIgniter\Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Model;
use CodeIgniter\Session\Session;
use Config\App;

/**
 * Ce controller correspond à la gestion de la page de connexion
 * @since 1.0.0
 * @package Cyber4all
 * @author Benjamin Lorieul
 */
class ConnexionController extends BaseController
{
    /** Échecs de connexion autorisés pour un identifiant avant blocage */
    private const MAX_ECHECS_IDENTIFIANT = 3;

    /** Échecs de connexion autorisés pour une adresse IP avant blocage */
    private const MAX_ECHECS_IP = 9;

    /** Fichier de la clé secrète des compteurs (dans writable/, non versionné) */
    private const FICHIER_CLE_COMPTEURS = WRITEPATH . 'connexion.key';

    /** Durée du blocage, en secondes, comptée depuis le dernier échec */
    private const DUREE_BLOCAGE = 900;

    protected Session $session;
    protected ThemeModel $theme_model;
    protected UtilisateurModel $utilisateur_model;

    protected array $rulesConnexion = [
        'identifiant' => [
            'rules' => 'required',
            'errors' => [
                'required' => 'Saisissez votre identifiant',
            ]
        ],
        'mdp' => [
            'rules' => 'required',
            'errors' => [
                'required' => 'Saisissez votre mot de passe',
            ]
        ]
    ];


    protected array $rulesInscription = [
        'identifiant' => [
            'rules' => 'required|min_length[3]|max_length[13]',
            'errors' => [
                'required' => 'Saisissez un identifiant',
                'min_length' => 'L\'identifiant doit faire au moins 3 caractères',
                'max_length' => 'L\'identifiant doit faire au plus 13 caractères'
            ]
        ],
        'email' => [
            'rules' => 'permit_empty|valid_email|max_length[255]',
            'errors' => [
                'valid_email' => 'Adresse email invalide',
                'max_length' => 'Adresse email trop longue'
            ]
        ],
        'mdp' => [
            'rules' => 'required',
            'errors' => [
                'required' => 'Saisissez un mot de passe'
            ]
        ],
        'mdp_validation' => [
            'rules' => 'required|matches[mdp]',
            'errors' => [
                'required' => 'Confirmez le mot de passe',
                'matches' => 'Les mots de passe ne correspondent pas'
            ]
        ]
    ];

    public function __construct()
    {
        $this->session = Services::session();
        $this->theme_model = new ThemeModel();
    }



    /**
     * Permet d'affiché des erreurs sur la page
     * @since 1.0.0
     * @package Cyber4all
     *
     */
    public function afficherErreur($page, $errorMessage, array $valeurs = []) {
        log_message('warning', 'Erreurs de validation connexion d Id: ' . $errorMessage);

        $data = [
            'themeList' => $this->theme_model->getAllThemes(),
        ];

        return view('header', $data ?? [])
            . view('notice')
            . view($page, [
                'erreur' => $errorMessage,
            ] + $valeurs)
            . view('footer');
    }

    /**
     * Permet de connecter l'utilisateur à son compte s'il est identifié
     * @since 1.0.0
     * @package Cyber4all
     *
     */
    public function connexion()
    {
        if (session()->has('utilisateur')) {
            return redirect()->to(base_url());
        }

        // Premier affichage : formulaire vide, sans erreurs
        if (! $this->request->is('post')) {
            return $this->afficherFormulaire('connexion/connexion');
        }

        if (!$this->validate($this->rulesConnexion)) {
            log_message('warning', 'Erreurs de validation connexion: ' . json_encode($this->validator->getErrors()));

            return $this->afficherFormulaire('connexion/connexion', [
                'erreurs'     => $this->validator->getErrors(),
                'identifiant' => (string) $this->request->getPost('identifiant'),
            ]);
        }

        $this->utilisateur_model = new UtilisateurModel();

        $identifiant = $this->request->getPost('identifiant');
        $mdp = $this->request->getPost('mdp') ?? '';

        // Limite de tentatives : compteurs d'échecs par identifiant et par adresse IP (cache)
        $cleIdentifiant = 'connexion_echecs_id_' . $this->empreinteCompteur(mb_strtolower(trim((string) $identifiant)));
        $cleIp = 'connexion_echecs_ip_' . $this->empreinteCompteur((string) $this->request->getIPAddress());
        $cache = cache();

        if ((int) $cache->get($cleIdentifiant) >= self::MAX_ECHECS_IDENTIFIANT
            || (int) $cache->get($cleIp) >= self::MAX_ECHECS_IP) {
            log_message('warning', 'Connexion bloquée (trop de tentatives) depuis ' . $this->request->getIPAddress());

            return $this->afficherErreur('connexion/connexion', 'Trop de tentatives de connexion. Réessayez dans ' . (self::DUREE_BLOCAGE / 60) . ' minutes.', [
                'identifiant' => (string) $identifiant,
            ]);
        }

        $utilisateur = $this->utilisateur_model->verifierUtilisateur($identifiant, $mdp);
        if(!isset($utilisateur)) {
            $echecsIdentifiant = (int) $cache->get($cleIdentifiant) + 1;
            $echecsIp = (int) $cache->get($cleIp) + 1;
            $cache->save($cleIdentifiant, $echecsIdentifiant, self::DUREE_BLOCAGE);
            $cache->save($cleIp, $echecsIp, self::DUREE_BLOCAGE);

            // Essais restants : le premier des deux compteurs à atteindre sa limite
            $restants = min(self::MAX_ECHECS_IDENTIFIANT - $echecsIdentifiant, self::MAX_ECHECS_IP - $echecsIp);
            $message = $restants > 0
                ? 'Identifiant ou mot de passe incorrect. Il vous reste ' . $restants . ' essai' . ($restants > 1 ? 's' : '') . ' avant un blocage de ' . (self::DUREE_BLOCAGE / 60) . ' minutes.'
                : 'Identifiant ou mot de passe incorrect. Trop de tentatives : réessayez dans ' . (self::DUREE_BLOCAGE / 60) . ' minutes.';

            return $this->afficherErreur('connexion/connexion', $message, [
                'identifiant' => (string) $identifiant,
            ]);
        }

        // Connexion réussie : remise à zéro des échecs de l'identifiant
        $cache->delete($cleIdentifiant);

        // Nouvel identifiant de session à la connexion : l'ancien cookie ne vaut plus rien (protection contre la fixation de session)
        session()->regenerate(true);
        session()->set('utilisateur', $utilisateur);

        // Admin : page Traçabilité (liste des questions)
        if ($utilisateur->role === 'admin') {
            return redirect()->to(base_url('floribondant/theme'));
        }

        // Contributeur : page du compte (Post/Redirect/Get, rafraîchir ne renvoie pas le formulaire)
        return redirect()->to(base_url('compte'));
    }

    /**
     * Permet de déconnecter l'utilisateur de la session
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @since 1.0.0
     * @package Cyber4all
     * @author Benjamin Lorieul
     */
    public function deconnexion()
    {
        $session = Services::session();
        $session->destroy();
        return redirect()->to(base_url());
    }

    /**
     * Permet de connecter l'utilisateur à son compte s'il est identifié
     * @return string
     * @since 1.0.0
     * @package Cyber4all
     *
     */
    public function inscription(): string|RedirectResponse
    {
        // Déjà connecté : pas de nouvelle inscription, direction la page du compte
        if (session()->has('utilisateur')) {
            return redirect()->to(base_url('compte'));
        }

        // Premier affichage : formulaire vide, sans erreurs
        if (! $this->request->is('post')) {
            return $this->afficherFormulaire('connexion/inscription');
        }

        $identifiant = trim((string) $this->request->getPost('identifiant'));
        $mdp = (string) $this->request->getPost('mdp');

        // Email facultatif : champ vide => NULL en base (et non une chaîne vide)
        $email = trim((string) $this->request->getPost('email'));
        $email = $email === '' ? null : $email;

        $valeurs = [
            'pseudo' => $identifiant,
            'email'  => $email,
        ];

        $erreurs = $this->validate($this->rulesInscription) ? [] : $this->validator->getErrors();

        // Règles du mot de passe : un message précis pour la première règle non respectée
        if (! isset($erreurs['mdp']) && $mdp !== '') {
            $erreurMdp = $this->erreurMotDePasse($mdp, $identifiant);
            if ($erreurMdp !== null) {
                $erreurs['mdp'] = $erreurMdp;
            }
        }

        if ($erreurs !== []) {
            log_message('warning', 'Erreurs de validation inscription: ' . json_encode($erreurs));

            return $this->afficherFormulaire('connexion/inscription', ['erreurs' => $erreurs] + $valeurs);
        }

        $this->utilisateur_model = new UtilisateurModel();

        if ($this->utilisateur_model->getUtilisateurByPseudo($identifiant)) {
            return $this->afficherFormulaire('connexion/inscription', [
                'erreurs' => ['identifiant' => 'Cet identifiant est déjà utilisé'],
            ] + $valeurs);
        }

        if ($email !== null && $this->utilisateur_model->adresseEmailExiste($email)) {
            return $this->afficherFormulaire('connexion/inscription', [
                'erreurs' => ['email' => 'Cette adresse email est déjà utilisée'],
            ] + $valeurs);
        }

        $utilisateur = Utilisateur::creer($identifiant, $mdp, 'contributeur', $email);

        if ($utilisateur === null) {
            return $this->afficherErreur('connexion/inscription', 'Mot de passe invalide', $valeurs);
        }

        $idCreerUtilisateur = $this->utilisateur_model->insertUtilisateur($utilisateur);

        if (!$idCreerUtilisateur) {
            return $this->afficherErreur('connexion/inscription', 'Impossible de créer le compte, réessayez ultérieurement', $valeurs);
        }

        $dataUtilisateur = $this->utilisateur_model->getUtilisateurById($idCreerUtilisateur);

        // Nouvel identifiant de session à la connexion : l'ancien cookie ne vaut plus rien (protection contre la fixation de session)
        session()->regenerate(true);
        session()->set('utilisateur', $dataUtilisateur);

        // Post/Redirect/Get : rafraîchir ne renvoie pas le formulaire
        return redirect()->to(base_url('compte'));
    }

    /**
     * Affiche la page de connexion ou d'inscription.
     *
     * @param string $page Vue à afficher
     * @param array $donnees Données de la vue (erreurs par champ, valeurs saisies)
     * @return string
     */
    private function afficherFormulaire(string $page, array $donnees = []): string
    {
        $data = [
            'themeList' => $this->theme_model->getAllThemes(),
        ];

        return view('header', $data)
            . view('notice')
            . view($page, $donnees)
            . view('footer');
    }

    /**
     * Empreinte HMAC-SHA256 d'une valeur (identifiant ou IP) pour nommer un compteur d'échecs.
     * Sans la clé secrète, on ne peut pas retrouver l'identifiant ou l'IP à partir du nom du fichier de cache.
     *
     * @param string $valeur Identifiant ou adresse IP
     * @return string Empreinte hexadécimale (64 caractères)
     */
    private function empreinteCompteur(string $valeur): string
    {
        return hash_hmac('sha256', $valeur, $this->cleCompteurs());
    }

    /**
     * Clé secrète des compteurs, créée au premier usage (32 octets aléatoires).
     * Si le fichier est supprimé, une nouvelle clé est créée et les compteurs repartent de zéro.
     *
     * @return string Clé secrète
     */
    private function cleCompteurs(): string
    {
        $cle = is_file(self::FICHIER_CLE_COMPTEURS) ? trim((string) file_get_contents(self::FICHIER_CLE_COMPTEURS)) : '';

        if (strlen($cle) < 64) {
            $cle = bin2hex(random_bytes(32));
            file_put_contents(self::FICHIER_CLE_COMPTEURS, $cle, LOCK_EX);
        }

        return $cle;
    }

    /**
     * Vérifie les règles du mot de passe
     *
     * @param string $mdp Mot de passe saisi
     * @param string $pseudo Identifiant saisi
     * @return string|null Message de la première règle non respectée, null si tout est bon
     */
    private function erreurMotDePasse(string $mdp, string $pseudo): ?string
    {
        if (mb_strlen($mdp) < 13) {
            return 'Le mot de passe doit faire au moins 13 caractères (' . mb_strlen($mdp) . ' actuellement)';
        }
        if (strlen($mdp) > 255) {
            return 'Le mot de passe est trop long';
        }
        if (! preg_match('/[a-z]/', $mdp)) {
            return 'Le mot de passe doit contenir au moins une minuscule';
        }
        if (! preg_match('/[A-Z]/', $mdp)) {
            return 'Le mot de passe doit contenir au moins une majuscule';
        }
        if (! preg_match('/[0-9]/', $mdp)) {
            return 'Le mot de passe doit contenir au moins un chiffre';
        }
        if (! preg_match('/[.*?!%@=$£\[\]+]/u', $mdp)) {
            return 'Le mot de passe doit contenir au moins un symbole parmi . * ? ! % @ = $ £ [ ] +';
        }
        if ($pseudo !== '' && stripos($mdp, $pseudo) !== false) {
            return 'Le mot de passe ne doit pas contenir l\'identifiant';
        }

        return null;
    }
}
