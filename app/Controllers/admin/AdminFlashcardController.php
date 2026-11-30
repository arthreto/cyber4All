<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\AdminFlashCard\AdminModel;


class AdminFlashcardController extends BaseController
{
    protected $helpers = ['form', 'url'];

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
            . view('admin\tabFlashcard', $data)
            . view('footer');
    }

    /** POST floribondant/flashcard/creer */
    public function creer()
    {
        $regles = [
            'titre'   => 'required|max_length[100]',
            'libelle' => 'permit_empty|max_length[255]',
        ];
        if (! $this->validate($regles)) {
            return redirect()->to(base_url('floribondant/flashcard'))->with('erreur', 'Le titre du thème est obligatoire.');
        }

        $id = $this->m()->creerTheme(
            trim($this->request->getPost('titre')),
            trim((string) $this->request->getPost('libelle'))
        );

        return redirect()->to(base_url('floribondant/flashcard/' . $id) . '#questions')->with('message', 'Thème créé.');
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
            return redirect()->to($retour . ($idCarte ? '?carte=' . $idCarte : '') . '#modale-carte')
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

        return redirect()->to(base_url('floribondant/flashcard/' . $idTheme) . '#questions')->with('message', 'Question supprimée.');
    }
}