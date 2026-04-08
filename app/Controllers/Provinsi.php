<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProvinsiModel;
use App\Models\KotaModel;

class Provinsi extends BaseController
{
    protected $provModel;
    protected $kotaModel;

    public function __construct()
    {
        $this->provModel = new ProvinsiModel();
        $this->kotaModel = new KotaModel();
    }

    public function index()
    {
        $data = [
            'provinsi' => $this->provModel->getWithKota()
        ];

        return view('provinsi/index', $data);
    }

    public function create()
    {
        $data = [
            'kota' => $this->kotaModel->findAll()
        ];

        return view('provinsi/create', $data);
    }

    public function store()
    {
        $this->provModel->insert([
            'nama_prov' => $this->request->getPost('nama_prov'),
            'id_kota'   => $this->request->getPost('id_kota'),
        ]);

        return redirect()->to('/provinsi');
    }

    public function edit($id)
    {
        $data = [
            'prov' => $this->provModel->find($id),
            'kota' => $this->kotaModel->findAll()
        ];

        return view('provinsi/edit', $data);
    }

    public function update($id)
    {
        $this->provModel->update($id, [
            'nama_prov' => $this->request->getPost('nama_prov'),
            'id_kota'   => $this->request->getPost('id_kota'),
        ]);

        return redirect()->to('/provinsi');
    }

    public function delete($id)
    {
        $this->provModel->delete($id);

        return redirect()->to('/provinsi');
    }
}