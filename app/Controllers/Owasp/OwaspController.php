<?php

namespace App\Controllers\Owasp;

use App\Controllers\BaseController;
use App\Libraries\QuizAccess;
use App\Models\Owasp\OwaspMenaceModel;
use App\Models\Owasp\OwaspTopModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Contrôleur chargé de présenter les tops OWASP et les menaces qui leur sont associées. */
class OwaspController extends BaseController
{

    /** Modèle chargé de récupérer les menaces et leurs contre-mesures. */
    protected OwaspMenaceModel $Menace;

    /** Modèle chargé de récupérer les informations des tops OWASP. */
    protected OwaspTopModel $Top;

    /** Initialise les modèles utilisés par les pages publiques OWASP. */
    public function __construct()
    {
        $this->Menace = model(OwaspMenaceModel::class);
        $this->Top    = model(OwaspTopModel::class);
    }

    /** Prépare les données nécessaires à l'affichage d'un top.
     * Les menaces sont indexées selon leur position et les autres tops sont inclus pour la navigation.
     * @param string $top identifiant du top à afficher
     * @return array données du top, de ses menaces et des autres tops
     * @throws PageNotFoundException si le top n'existe pas
     * @author Manuelle Kévin et Zackariya Bounadja
     * @since 1.2.1
     * @package Cyber4all
     */
    private function chargerTop(string $top): array
    {
        $top = strtoupper($top);
        $infosTop = $this->Top->getTopById($top);

        if ($infosTop === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $menaces = [];
        foreach ($this->Menace->getMenaces($top) as $index => $menace) {
            $menaces[$index + 1] = $menace;   // position affichée : 1, 2, 3...
        }

        return [
            'Top'        => $infosTop,
            'menaces'    => $menaces,
            'autresTops' => $this->Top->getAutresTops($top),
        ];
    }

    /** Affiche la liste des menaces du top sélectionné.
     * Les données du top et l'utilisateur connecté sont transmis aux vues OWASP.
     * @param string $top identifiant du top à afficher
     * @throws PageNotFoundException si le top n'existe pas
     * @author Manuelle Kévin et Zackariya Bounadja
     * @since 1.1.1
     * @package Cyber4all
     */
    public function getMenaces(string $top): string
    {
        $data = $this->chargerTop($top);
        $data['utilisateur'] = session()->get('utilisateur');
        $data['quizAutorise'] = QuizAccess::contributeur();
        $data['navigationEnHaut'] = true;

        return view('header', $data) .
            view('owasp/headerView', $data) .
            view('owasp/listeRisqueView', $data) .
            view('owasp/footerView', $data);
    }

    /** Affiche le détail d'une menace et les contre-mesures qui lui sont associées.
     * La menace est sélectionnée à partir de sa position dans le top.
     * @param string $top identifiant du top à afficher
     * @param int $position position de la menace dans le top
     * @throws PageNotFoundException si le top, la position ou la menace n'existe pas
     * @author Manuelle Kévin et Zackariya Bounadja
     * @since 1.2.4
     * @package Cyber4all
     */
    public function getMenace(string $top, int $position): string
    {
        $data = $this->chargerTop($top);

        $entree = $data['menaces'][$position] ?? null;
        if ($entree === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $menace = $this->Menace->getMenace($data['Top']->id_top, $entree->id_menace);
        if ($menace === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data['position']      = $position;
        $data['menace']        = $menace;
        $data['contreMesures'] = $this->Menace->getMenaceContreMesures($entree->id_menace);

        return view('header', $data) .
            view('owasp/headerView', $data) .
            view('owasp/MenaceView', $data) .
            view('owasp/footerView', $data);
    }

    public function getMenaceParId(string $top, int $idMenace): string
    {
        $data = $this->chargerTop($top);
        $position = null;
        foreach ($data['menaces'] as $rang => $entree) {
            if ((int) $entree->id_menace === $idMenace) {
                $position = $rang;
                break;
            }
        }

        if ($position === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $menace = $this->Menace->getMenace($data['Top']->id_top, $idMenace);
        if ($menace === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data['position'] = $position;
        $data['menace'] = $menace;
        $data['contreMesures'] = $this->Menace->getMenaceContreMesures($idMenace);

        return view('header', $data) .
            view('owasp/headerView', $data) .
            view('owasp/MenaceView', $data) .
            view('owasp/footerView', $data);
    }
}