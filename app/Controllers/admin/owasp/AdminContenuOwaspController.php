<?php

namespace App\Controllers\admin\owasp;

use App\Controllers\BaseController;
use App\Models\Owasp\OwaspMenaceModel;
use App\Models\Owasp\OwaspTopModel;
use App\Models\Owasp\OwaspContreMesureModel;

class AdminContenuOwaspController extends BaseController
{
    protected OwaspMenaceModel $menace;
    protected OwaspTopModel $top;
    protected OwaspContreMesureModel $contreMesure;

    public function __construct()
    {
        $this->menace = model(OwaspMenaceModel::class);
        $this->top    = model(OwaspTopModel::class);
        $this->contreMesure = model(OwaspContreMesureModel::class);
    }

    public function index()
    {
        $data = ['tops' => $this->top->findAll()];
        return view('header') .
            view('admin/owasp/choixContenu', $data) .
            view('footer');
    }

    public function choixTop($id)
    {
        $top = $this->top->getTopById($id);
        if ($top === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'top' => $top,
            'menaces' => $this->menace->getMenaces($id),
        ];

        return view('header') .
            view('admin/owasp/tabOwaspContenu', $data) .
            view('footer');
    }

    public function modifElement(string $top, int $id)
    {
        $menace = $this->menace->getMenace($top, $id);
        if ($menace === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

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
    public function enregistrerMenace(string $top, int $id)
    {
        $url = 'floribondant/contenu/' . $top . '/modifier/' . $id;
        $data = [
            'nom_menace' => $this->request->getPost('nom_menace'),
            'desc_menace' => $this->request->getPost('desc_menace'),
            'prog_menace' => $this->request->getPost('prog_menace'),
        ];
        $enregistre = $this->menace->updateMenace($id, $data);
        if (!$enregistre) {
            return redirect()->to($url)->with('erreur', 'La menace n’a pas pu être enregistrée.')->withInput();
        }
        return redirect()->to($url)->with('succes', 'La menace a été enregistrée.');
    }
    public function ajouterContreMesure(string $top, int $id)
    {
        $url = 'floribondant/contenu/' . $top . '/modifier/' . $id;
        $data = [
            'desc_cm' => $this->request->getPost('nouvelle_desc_cm'),
            'prog_cm' => $this->request->getPost('nouveau_prog_cm'),
        ];
        $enregistre = $this->contreMesure->ajouterContreMesure($id, $data);
        if (! $enregistre) {
            return redirect()->to($url)->with('erreur', 'La contre-mesure n’a pas pu être ajoutée.')->with('ajout_cm_ouvert', true)->withInput();
        }
        return redirect()->to($url)->with('succes', 'La contre-mesure a été ajoutée.');
    }

    public function enregistrerContreMesure(string $top, int $id, int $cmId)
    {
        $url = 'floribondant/contenu/' . $top . '/modifier/' . $id;
        $data = [
            'desc_cm' => $this->request->getPost('desc_cm'),
            'prog_cm' => $this->request->getPost('prog_cm'),
        ];
        $enregistre = $this->contreMesure->updateContreMesure($id, $cmId, $data);
        if (!$enregistre) {
            return redirect()->to($url)->with('erreur', 'La contre-mesure n’a pas pu être enregistrée.');
        }
        return redirect()->to($url)->with('succes', 'La contre-mesure a été enregistrée.');
    }

    public function supprimerContreMesure(string $top, int $id, int $cmId)
    {
        $url = 'floribondant/contenu/' . $top . '/modifier/' . $id;
        if (! $this->contreMesure->supprimerContreMesure($id, $cmId)) {
            return redirect()->to($url)->with('erreur', 'La contre-mesure n’a pas pu être supprimée.');
        }

        return redirect()->to($url)->with('succes', 'La contre-mesure a été supprimée.');
    }

    public function ajouterMenace(string $idTop): string
    {
        $top = $this->top->getTopById(strtoupper($idTop))
            ?? throw PageNotFoundException::forPageNotFound();

        return view('header')
            . view('admin/owasp/ajoutMenace', ['top' => $top]) .
            view('footer');
    }

    public function enregistrerNouvelleMenace(string $idTop)
    {
        $top = $this->top->getTopById(strtoupper($idTop))
            ?? throw PageNotFoundException::forPageNotFound();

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
            return redirect()->back()->withInput();
        }

        $data = $this->request->getPost(['nom_menace', 'desc_menace', 'prog_menace']);
        $data['tops_id'] = $top->id_top;

        if (! $this->menace->ajouterMenace($data)) {
            return redirect()->back()->withInput()
                ->with('erreur', "L'ajout a échoué, veuillez réessayer.");
        }

        return redirect()
            ->to(site_url('floribondant/owasp/contenu/' . $top->id_top))
            ->with('succes', 'Menace ajoutée.');
    }
}
