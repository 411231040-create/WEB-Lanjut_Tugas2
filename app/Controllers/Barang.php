<?php

namespace App\Controllers;
use App\Models\BarangModel;

class Barang extends BaseController
{
    public function index()
    {
        $model = new BarangModel();
        $data['barang'] = $model->findAll();
        return view('barang/form', $data);
    }

    public function simpan()
    {
        $model = new BarangModel();
        $model->insert([
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'jenis' => $this->request->getPost('jenis'),
            'qty' => $this->request->getPost('qty'),
            'harga' => $this->request->getPost('harga'),
        ]);

        return redirect()->to('/barang');
    }
}
