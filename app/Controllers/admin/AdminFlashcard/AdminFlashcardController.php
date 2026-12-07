<?php

namespace App\Controllers\admin\AdminFlashcard;
use App\Controllers\BaseController;
use App\Models\AdminFlashCard\AdminModel;
use CodeIgniter\Exceptions\PageNotFoundException;


class AdminFlashcardController extends BaseController
{
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        // Réservé aux administrateurs
        $utilisateur = session()->get('utilisateur');
        if (!$utilisateur || $utilisateur->role !== 'admin') {
            throw PageNotFoundException::forPageNotFound();
        }
    }

    private function m(): AdminModel
    {
        return model(AdminModel::class);
    }

    /**
     * GET floribondant/flashcard  ou  floribondant/flashcard/ID
     * Paramètres : ?theme=ID  ?qt=recherche de thème  ?q=recherche de question  ?carte=ID  ?action=rechercher|afficher
     */
    public function index(?int $idTheme = null)
    {
        $themes  = $this->m()->themes();
        $idTheme = (int) ($idTheme ?: $this->request->getGet('theme'));

        // Bouton « Rechercher » : on repart de zéro pour afficher le premier thème trouvé
        if ($this->request->getGet('action') === 'rechercher') {
            $idTheme = 0;
        }

        // Recherche de thème (alimente la liste déroulante)
        $rechercheTheme = trim((string) $this->request->getGet('qt'));
        $themesListe = $rechercheTheme === ''
            ? $themes
            : array_values(array_filter($themes, static fn($t) =>
                mb_stripos($t->titre, $rechercheTheme) !== false
                || mb_stripos((string) $t->libelle, $rechercheTheme) !== false));

        // Thème affiché
        $theme = null;
        foreach ($themes as $t) {
            if ((int) $t->id === $idTheme) {
                $theme = $t;
            }
        }
        // Sans thème choisi : le premier résultat de la recherche (ou le premier thème)
        $theme ??= $themesListe[0] ?? ($rechercheTheme === '' ? ($themes[0] ?? null) : null);

        $toutes = $theme ? $this->m()->cartesDuTheme((int) $theme->id) : [];

        // Carte à modifier (?carte=ID), cherchée parmi toutes les cartes du thème
        $carteEdition = null;
        $idCarte = (int) $this->request->getGet('carte');
        foreach ($toutes as $c) {
            if ((int) $c->id === $idCarte) {
                $carteEdition = $c;
            }
        }

        // Recherche de question (filtrée ici, sur le texte de la question)
        $recherche = trim((string) $this->request->getGet('q'));
        $cartes = $recherche === ''
            ? $toutes
            : array_values(array_filter($toutes, static fn($c) => mb_stripos($c->question, $recherche) !== false));

        $data = compact('themes', 'themesListe', 'rechercheTheme', 'theme', 'cartes', 'carteEdition', 'recherche');

        return view('header', $data)
            . view('admin\adminFlashcard\tabFlashcard', $data)
            . view('footer');
    }

    public function ajoutTheme()
    {


        return view('header')
            . view('admin/adminFlashcard/ajoutTheme')
            . view('footer');
    }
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

    /** Ici le paramètre est l'id de la CARTE, pas du thème. */
    public function modifiQuestion($idCarte)
    {
        $carte = $this->m()->carte((int) $idCarte);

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
    public function creer()
    {
        $retour = base_url('floribondant/flashcard/ajoutTheme');

        $titre = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('titre')));
        $libelle = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('libelle')));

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

        if (! $this->validateData(
            ['titre' => $titre, 'libelle' => $libelle],
            $regles,
            $messages
        )) {
            return redirect()->to($retour)
                ->withInput()
                ->with('erreur', implode(' ', $this->validator->getErrors()));
        }

        if ($this->m()->titreThemeExiste($titre)) {
            return redirect()->to($retour)
                ->withInput()
                ->with('erreur', 'Un thème « ' . $titre . ' » existe déjà.');
        }

        try {

            $id = $this->m()->creerTheme($titre, $libelle);

            return redirect()
                ->to(base_url('floribondant/flashcard'))
                ->with('message', 'Thème « ' . $titre . ' » créé.');

        } catch (\Throwable $e) {

            log_message('error', 'Création de thème : ' . $e->getMessage());

            return redirect()
                ->to($retour)
                ->withInput()
                ->with('erreur', $e->getMessage());
        }
    }

    /** POST floribondant/flashcard/supprimer/ID */
    public function supprimer(int $id)
    {
        $this->m()->supprimerTheme($id);
        return redirect()->to(base_url('floribondant/flashcard'))->with('message', 'Thème supprimé avec ses questions.');
    }

    /** POST floribondant/flashcard/carte/enregistrer  (création si carte_id = 0, sinon modification) */
    public function enregistrerCarte()
    {
        $idTheme = (int) $this->request->getPost('theme_id');
        $idCarte = (int) $this->request->getPost('carte_id');
        $retour  = base_url('floribondant/flashcard/' . $idTheme);

        $regles = [
            'theme_id'     => 'required|is_natural_no_zero',
            'question'     => 'required|max_length[2000]',
            'explication'  => 'permit_empty|max_length[5000]',
            'nb_mots_mini' => 'required|is_natural',
            'ex_temps'     => 'required|is_natural',
        ];

        // Bons mots : nettoyés, sans vides ni doublons (insensible à la casse)
        $mots = [];
        foreach ((array) $this->request->getPost('mots') as $mot) {
            $mot = mb_substr(trim((string) $mot), 0, 50);
            if ($mot !== '') {
                $mots[mb_strtolower($mot)] = $mot;
            }
        }
        $mots = array_values($mots);

        if (! $this->validate($regles) || ! $mots || ! $this->m()->themeExiste($idTheme)) {
            return redirect()->to($retour . ($idCarte ? '?carte=' . $idCarte : '') . '#form-carte')
                ->with('erreur', 'Saisissez la question, au moins un bon mot et des nombres valides.');
        }

        $this->m()->enregistrerCarte($idCarte, $idTheme, [
            'question'     => trim($this->request->getPost('question')),
            'expication'   => trim((string) $this->request->getPost('explication')),
            'nb_mots_mini' => (int) $this->request->getPost('nb_mots_mini'),
            'ex_temps'     => (int) $this->request->getPost('ex_temps'),
        ], $mots);

        return redirect()->to($retour . '#questions')
            ->with('message', $idCarte ? 'Question modifiée.' : 'Question créée.');
    }

    /** POST floribondant/flashcard/carte/supprimer/ID */
    public function supprimerCarte(int $id)
    {
        $this->m()->supprimerCarte($id);
        $idTheme = (int) $this->request->getPost('theme_id');

        return redirect()->to(base_url('floribondant/flashcard/' . $idTheme)
            . '#questions')->with('message', 'Question supprimée.');
    }
}