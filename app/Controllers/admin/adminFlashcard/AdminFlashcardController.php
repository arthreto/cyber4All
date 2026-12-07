<?php

namespace App\Controllers\admin\adminFlashcard;

use App\Controllers\BaseController;
use App\Models\AdminFlashCard\AdminModel;

/**
 * Contrôleur de gestion des FlashCards dans l'espace administrateur.
 * Permet de gérer les thèmes et les questions.
 */
class AdminFlashcardController extends BaseController
{
    protected $helpers = ['form', 'url'];

    // Initialise et retourne le modèle de gestion des FlashCards.
    private function m(): AdminModel
    {
        return model(AdminModel::class);
    }

    /**
     * Affiche les thèmes et leurs questions.
     * Permet également de rechercher un thème ou une question
     * et de sélectionner une carte à modifier.
     */
    public function index(?int $idTheme = null)
    {
        $themes  = $this->m()->themes();
        $idTheme = (int) ($idTheme ?: $this->request->getGet('theme'));

        // Réinitialise la sélection du thème lors d'une nouvelle recherche.
        if ($this->request->getGet('action') === 'rechercher') {
            $idTheme = 0;
        }

        // Filtre les thèmes selon le titre ou la description.
        $rechercheTheme = trim((string) $this->request->getGet('qt'));
        $themesListe = $rechercheTheme === ''
            ? $themes
            : array_values(array_filter($themes, static fn($t) =>
                mb_stripos($t->titre, $rechercheTheme) !== false
                || mb_stripos((string) $t->libelle, $rechercheTheme) !== false));

        // Récupère le thème correspondant à l'identifiant sélectionné.
        $theme = null;
        foreach ($themes as $t) {
            if ((int) $t->id === $idTheme) {
                $theme = $t;
            }
        }

        // Sélectionne le premier thème correspondant si aucun thème n'est choisi.
        $theme ??= $themesListe[0] ?? ($rechercheTheme === '' ? ($themes[0] ?? null) : null);

        $toutes = $theme ? $this->m()->cartesDuTheme((int) $theme->id) : [];

        // Recherche la carte à modifier parmi celles du thème sélectionné.
        $carteEdition = null;
        $idCarte = (int) $this->request->getGet('carte');
        foreach ($toutes as $c) {
            if ((int) $c->id === $idCarte) {
                $carteEdition = $c;
            }
        }

        // Filtre les questions selon le texte recherché.
        $recherche = trim((string) $this->request->getGet('q'));
        $cartes = $recherche === ''
            ? $toutes
            : array_values(array_filter($toutes, static fn($c) => mb_stripos($c->question, $recherche) !== false));

        $data = compact('themes', 'themesListe', 'rechercheTheme', 'theme', 'cartes', 'carteEdition', 'recherche');

        // Affiche la page d'administration des FlashCards.
        return view('header', $data)
            . view('admin\adminFlashcard\tabFlashcard', $data)
            . view('footer');
    }

    // Affiche le formulaire de création d'un thème.
    public function ajoutTheme()
    {
        return view('header')
            . view('admin/adminFlashcard/ajoutTheme')
            . view('footer');
    }

    // Affiche le formulaire de création d'une question pour un thème.
    public function ajoutQuestion($idTheme)
    {
        $data = [
            'themes'       => $this->m()->themes(),
            'theme'        => $this->m()->theme((int) $idTheme),
            'carteEdition' => null,
        ];

        return view('header')
            . view('admin/adminFlashcard/ajoutQuestion', $data)
            . view('footer');
    }

    // Affiche le formulaire de modification d'une carte à partir de son identifiant.
    public function modifiQuestion($idCarte)
    {
        $carte = $this->m()->carte((int) $idCarte);

        // Redirige vers la liste si la carte demandée n'existe pas.
        if (! $carte) {
            return redirect()->to(base_url('floribondant/flashcard'))
                ->with('erreur', 'Question introuvable.');
        }

        $data = [
            'themes'       => $this->m()->themes(),
            'theme'        => $this->m()->theme((int) $carte->id_theme),
            'carteEdition' => $carte,
        ];

        return view('header')
            . view('admin/adminFlashcard/modifieQuestion', $data)
            . view('footer');
    }

    /**
     * Vérifie les données du formulaire puis crée un nouveau thème.
     * Contrôle également que le titre du thème n'existe pas déjà.
     */
    public function creer()
    {
        $retour = base_url('floribondant/flashcard/ajoutTheme');

        // Nettoie les espaces inutiles dans les champs du formulaire.
        $titre = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('titre')));
        $libelle = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('libelle')));

        // Définit les règles de validation du formulaire.
        $regles = [
            'titre'   => 'required|min_length[5]|max_length[100]',
            'libelle' => 'required|min_length[10]|max_length[255]',
        ];

        $messages = [
            'titre' => [
                'required'   => 'Le titre est obligatoire.',
                'min_length' => 'Le titre doit contenir au moins 5 caractères.',
                'max_length' => 'Le titre ne peut pas dépasser 100 caractères.',
            ],
            'libelle' => [
                'required'   => 'La description est obligatoire.',
                'min_length' => 'La description doit contenir au moins 10 caractères.',
                'max_length' => 'La description ne peut pas dépasser 255 caractères.',
            ],
        ];

        // Retourne au formulaire si les données ne respectent pas les règles.
        if (! $this->validateData(
            ['titre' => $titre, 'libelle' => $libelle],
            $regles,
            $messages
        )) {
            return redirect()->to($retour)
                ->withInput()
                ->with('erreur', implode(' ', $this->validator->getErrors()));
        }

        // Empêche la création de deux thèmes portant le même titre.
        if ($this->m()->titreThemeExiste($titre)) {
            return redirect()->to($retour)
                ->withInput()
                ->with('erreur', 'Un thème « ' . $titre . ' » existe déjà.');
        }

        try {
            // Enregistre le nouveau thème dans la base de données.
            $id = $this->m()->creerTheme($titre, $libelle);

            return redirect()
                ->to(base_url('floribondant/flashcard'))
                ->with('message', 'Thème « ' . $titre . ' » créé.');

        } catch (\Throwable $e) {
            // Enregistre l'erreur dans les journaux en cas d'échec.
            log_message('error', 'Création de thème : ' . $e->getMessage());

            return redirect()
                ->to($retour)
                ->withInput()
                ->with('erreur', $e->getMessage());
        }
    }

    // Supprime un thème ainsi que les questions qui lui sont associées.
    public function supprimer(int $id)
    {
        $this->m()->supprimerTheme($id);

        return redirect()->to(base_url('floribondant/flashcard'))
            ->with('message', 'Thème supprimé avec ses questions.');
    }

    /**
     * Crée ou modifie une carte.
     * Vérifie les informations saisies et les mots-clés avant l'enregistrement.
     */
    public function enregistrerCarte()
    {
        $idTheme = (int) $this->request->getPost('theme_id');
        $idCarte = (int) $this->request->getPost('carte_id');
        $retour  = base_url('floribondant/flashcard/' . $idTheme);

        // Définit les règles de validation des champs.
        $regles = [
            'theme_id'     => 'required|is_natural_no_zero',
            'question'     => 'required|max_length[2000]',
            'explication'  => 'permit_empty|max_length[5000]',
            'nb_mots_mini' => 'required|is_natural',
            'ex_temps'     => 'required|is_natural',
        ];

        // Nettoie les mots-clés, supprime les champs vides et les doublons.
        $mots = [];
        foreach ((array) $this->request->getPost('mots') as $mot) {
            $mot = mb_substr(trim((string) $mot), 0, 50);
            if ($mot !== '') {
                $mots[mb_strtolower($mot)] = $mot;
            }
        }
        $mots = array_values($mots);

        // Vérifie les données, la présence de mots-clés et l'existence du thème.
        if (! $this->validate($regles) || ! $mots || ! $this->m()->themeExiste($idTheme)) {
            return redirect()->to($retour . ($idCarte ? '?carte=' . $idCarte : '') . '#form-carte')
                ->with('erreur', 'Saisissez la question, au moins un bon mot et des nombres valides.');
        }

        // Enregistre la carte et ses mots-clés dans la base de données.
        $this->m()->enregistrerCarte($idCarte, $idTheme, [
            'question'     => trim($this->request->getPost('question')),
            'expication'   => trim((string) $this->request->getPost('explication')),
            'nb_mots_mini' => (int) $this->request->getPost('nb_mots_mini'),
            'ex_temps'     => (int) $this->request->getPost('ex_temps'),
        ], $mots);

        return redirect()->to($retour . '#questions')
            ->with('message', $idCarte ? 'Question modifiée.' : 'Question créée.');
    }

    // Supprime une carte et retourne à la liste des questions de son thème.
    public function supprimerCarte(int $id)
    {
        $this->m()->supprimerCarte($id);
        $idTheme = (int) $this->request->getPost('theme_id');

        return redirect()->to(base_url('floribondant/flashcard/' . $idTheme)
            . '#questions')->with('message', 'Question supprimée.');
    }
}
