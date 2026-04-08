<?php

namespace App\Controllers;

use App\Models\KotaModel;

class Kota extends BaseController
{
    public function index()
    {
        $model = new KotaModel();
        $data['kota'] = $model->findAll();

        return view('kota/index', $data);
    }

    public function create()
    {
        return view('kota/create');
    }

    public function store()
    {
        $model = new KotaModel();
        $model->save([
            'nama_kota' => $this->request->getPost('nama_kota')
        ]);

        return redirect()->to('/kota');
    }

    public function edit($id)
    {
        $model = new KotaModel();
        $data['kota'] = $model->find($id);

        return view('kota/edit', $data);
    }

    public function update($id)
    {
        $model = new KotaModel();
        $model->update($id, [
            'nama_kota' => $this->request->getPost('nama_kota')
        ]);

        return redirect()->to('/kota');
    }

    public function delete($id)
    {
        $model = new KotaModel();
        $model->delete($id);

        return redirect()->to('/kota');
    }
}
