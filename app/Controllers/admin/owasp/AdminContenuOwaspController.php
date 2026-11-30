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

    private function verifierAdmin(): void
    {
        $utilisateur = session()->get('utilisateur');
        if (! $utilisateur || ($utilisateur->role ?? null) !== 'admin') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    public function ajouterTop()
    {
        $this->verifierAdmin();
        $data = $this->request->getPost(['id_top', 'nom_top', 'edition_top', 'libelle_top']);
        $this->top->ajouterTop($data);
        return redirect()->back();
    }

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

    public function supprimerTop(string $id)
    {
        $this->top->supprimerTopSansMenaces($id);
        return redirect()->back();
    }

    public function choixTop($id)
    {
        $top = $this->top->getTopById($id);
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
        $data = [
            'nom_menace' => $this->request->getPost('nom_menace'),
            'desc_menace' => $this->request->getPost('desc_menace'),
            'prog_menace' => $this->request->getPost('prog_menace'),
        ];
        $this->menace->updateMenace($id, $data);
        return redirect()->back()->with('succes', 'La menace a été enregistrée.');
    }
    public function ajouterContreMesure(string $top, int $id)
    {
        $data = [
            'desc_cm' => $this->request->getPost('nouvelle_desc_cm'),
            'prog_cm' => $this->request->getPost('nouveau_prog_cm'),
        ];
        $this->contreMesure->ajouterContreMesure($id, $data);
        return redirect()->back()->with('succes', 'La contre-mesure a été ajoutée.');
    }

    public function enregistrerContreMesure(string $top, int $id, int $cmId)
    {
        $data = [
            'desc_cm' => $this->request->getPost('desc_cm'),
            'prog_cm' => $this->request->getPost('prog_cm'),
        ];
        $this->contreMesure->updateContreMesure($id, $cmId, $data);
        return redirect()->back()->with('succes', 'La contre-mesure a été enregistrée.');
    }

    public function supprimerContreMesure(string $top, int $id, int $cmId)
    {
        $this->contreMesure->supprimerContreMesure($id, $cmId);
        return redirect()->back()->with('succes', 'La contre-mesure a été supprimée.');
    }

    public function ajouterMenace(string $idTop): string
    {
        $this->top->getTopById(strtoupper($idTop));

        return view('header')
            . view('admin/owasp/ajoutMenace', ['top' => $top]) .
            view('footer');
    }

    public function enregistrerNouvelleMenace(string $idTop)
    {
        $this->top->getTopById(strtoupper($idTop));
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
        return redirect()->back();
    }

    public function supprimerElement(int $id)
    {
            $this->contreMesure->supprimerContreMesure($id);
            $this->menace->supprimerMenace($id);
            return redirect()->back();

    }
}
