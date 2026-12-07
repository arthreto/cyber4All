<?php

namespace App\Controllers;

use App\Models\ThemeModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Faux espace administrateur sur /admin : fait perdre du temps aux attaquants et note tout ce qu'ils font
 * Le vrai espace administrateur est sur /floribondant
 * @package Cyber4all
 */
class PiegeAdminController extends BaseController
{
    /** Journal du piège, séparé des logs du site */
    private const JOURNAL = WRITEPATH . 'logs/piege-admin.log';

    /** Identifiants acceptés par la fausse connexion */
    private const IDENTIFIANTS = ['admin', 'administrateur', 'admin@cyber4all.fr'];

    /** Mots de passe faibles acceptés, qu'une liste de mots de passe courants finit par trouver */
    private const MOTS_DE_PASSE = ['admin123', 'cyber4all', 'Cyber4all2026'];

    /** Attente maximale après un échec, en secondes */
    private const ATTENTE_MAX = 10;

    /** Faux utilisateurs : les empreintes viennent de mots de passe aléatoires, impossibles à retrouver */
    private const UTILISATEURS = [
        [1, 'admin', 'admin', 'admin@cyber4all.fr', '$2y$12$Bn716HRKFY8I7bF91uVwxOOuWHWI1a3QMS510JpOf8jY15YXoE2.W', '2025-09-02 10:14:51'],
        [2, 'admin', 'prof.sio', 'prof.sio@cyber4all.fr', '$2y$12$2V.XPfb5H4/CU.6OlhtBouYln/vVYgz573bvGHBtsF9RH3IKFkIh2', '2025-09-02 10:21:07'],
        [3, 'utilisateur', 'k.martel', 'k.martel@cyber4all.fr', '$2y$12$pFO7x9fKOONTgxbNpX2jh.z2XjGakZfIiaewxKihfYrW2mv08SS/2', '2025-09-15 08:47:33'],
        [4, 'utilisateur', 'lina_b', 'lina.b@cyber4all.fr', '$2y$12$qlAXW9sG36BIbI9UuG5BmOEDmEcwgnO.1H6X6XcQX5xagrZuMsKC6', '2025-09-15 09:02:18'],
        [5, 'utilisateur', 'tomdev', 'tom.dev@cyber4all.fr', '$2y$12$u35c50imOznSPORSrXdR1uq7pUQ.hMpyuts7Sia2r0OPWYwqThHzO', '2025-10-01 14:36:42'],
        [6, 'utilisateur', 'sarah.n', 'sarah.n@cyber4all.fr', '$2y$12$gmqwdtZ5R88e2QY7p4wnQOogkqonE2wlCAB0n4uZdc1vdcB9CCY5O', '2025-10-07 16:55:09'],
        [7, 'moderateur', 'modo_c4a', 'moderation@cyber4all.fr', '$2y$12$5v8uPl5rTQTBWor7fHIocuLXt6cg8ezzGHhk5n.jexzPvktrtxwsq', '2025-10-20 11:12:27'],
        [8, 'utilisateur', 'yanis42', 'yanis42@cyber4all.fr', '$2y$12$eEWch3nRsxnkKJQ.1Ehd5eqz4fwAJUpxqBauKJWzouqhogjTRVfBi', '2025-11-03 19:41:56'],
    ];

    /**
     * Fausse connexion, puis faux tableau de bord une fois « connecté »
     * @return string|RedirectResponse
     */
    public function index(): string|RedirectResponse
    {
        if (session()->has('piege_admin')) {
            $this->noter('Page ' . current_url(true)->getPath());
            sleep(2);

            return $this->afficher('piege/tableau_admin', ['utilisateurs' => self::UTILISATEURS]);
        }

        if (! $this->request->is('post')) {
            $this->noter('Visite ' . current_url(true)->getPath());

            return $this->afficher('piege/connexion_admin', ['erreur' => null, 'erreurSql' => null]);
        }

        $identifiant = $this->request->getPost('identifiant');
        $mdp = $this->request->getPost('mdp');
        $saisie = 'identifiant ' . $this->texte($identifiant) . ' | mot de passe ' . $this->texte($mdp);

        // Injection SQL classique (' OR 1=1 --) : la connexion « fonctionne »
        if (preg_match("/'.*(\bor\b|\bunion\b|--|#)/i", $identifiant . ' ' . $mdp)) {
            $this->noter('Connexion par injection SQL | ' . $saisie);
            session()->set('piege_admin', 'admin');

            return redirect()->to('admin/tableau-de-bord');
        }

        if (in_array($identifiant, self::IDENTIFIANTS, true) && in_array($mdp, self::MOTS_DE_PASSE, true)) {
            $this->noter('Connexion par mot de passe | ' . $saisie);
            session()->set('piege_admin', $identifiant);

            return redirect()->to('admin/tableau-de-bord');
        }

        $cle = 'piege_admin_' . md5($this->request->getIPAddress());
        $echecs = cache($cle) + 1;
        cache()->save($cle, $echecs, 3600);
        sleep(min($echecs * 2, self::ATTENTE_MAX));

        // Une apostrophe seule fait croire à une requête SQL mal protégée
        if (str_contains($identifiant . $mdp, "'")) {
            $this->noter('Essai d\'injection SQL | ' . $saisie);

            return $this->afficher('piege/connexion_admin', [
                'erreur' => null,
                'erreurSql' => "Error Number: 1064\n\nYou have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '"
                    . $mdp . "' LIMIT 1' at line 1\n\nSELECT * FROM `utilisateur` WHERE `pseudo` = '" . $identifiant . "' AND `mdp` = '" . $mdp . "' LIMIT 1",
            ]);
        }

        $this->noter('Échec n°' . $echecs . ' | ' . $saisie);

        return $this->afficher('piege/connexion_admin', ['erreur' => 'Identifiant ou mot de passe incorrect.', 'erreurSql' => null]);
    }

    /**
     * Déconnexion du faux tableau de bord
     * @return RedirectResponse
     */
    public function deconnexion(): RedirectResponse
    {
        $this->noter('Déconnexion');
        session()->remove('piege_admin');

        return redirect()->to('admin');
    }

    /**
     * Ajoute une ligne au journal du piège
     * @param string $evenement Ce que l'attaquant vient de faire
     * @return void
     */
    private function noter(string $evenement): void
    {
        $ligne = date('Y-m-d H:i:s') . ' | ' . $this->request->getIPAddress() . ' | ' . $evenement . PHP_EOL;
        file_put_contents(self::JOURNAL, $ligne, FILE_APPEND | LOCK_EX);
    }

    /**
     * Saisie entre guillemets, sur une seule ligne, pour le journal
     * @param string|null $valeur Valeur envoyée par l'attaquant
     * @return string
     */
    private function texte(?string $valeur): string
    {
        return json_encode($valeur, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Page complète avec l'en-tête et le pied du site
     * @param string $page   Vue à afficher
     * @param array  $donnees Données de la vue
     * @return string
     */
    private function afficher(string $page, array $donnees): string
    {
        $themeModel = new ThemeModel();

        return view('header', ['themeList' => $themeModel->getAllThemes()])
            . view($page, $donnees)
            . view('footer');
    }
}
