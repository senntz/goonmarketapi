<?php

namespace App\Controllers;

use App\Models\MProduk;
use Config\Services;

class ProdukController extends RestfulController
{
    
    public function create()
    {
        $request = Services::request();
        $data = [
            'kode_produk' => $request->getVar('kode_produk'),
            'nama_produk' => $request->getVar('nama_produk'),
            'harga'       => $request->getVar('harga')
        ];

        $model = new MProduk();
        $model->insert($data);
        $produk = $model->find($model->getInsertID());
        return $this->responseHasil(200, true, $produk);
    }

    public function list()
    {
        $model = new MProduk();
        $produk = $model->findAll();
        return $this->responseHasil(200, true, $produk);
    }

    public function detail($id)
    {
        $model = new MProduk();
        $produk = $model->find($id);
        return $this->responseHasil(200, true, $produk);
    }

    public function ubah($id)
    {
        $request = Services::request();
        $data = [
            'kode_produk' => $request->getVar('kode_produk'),
            'nama_produk' => $request->getVar('nama_produk'),
            'harga'       => $request->getVar('harga')
        ];

        $model = new MProduk();
        $model->update($id, $data);
        $produk = $model->find($id);
        return $this->responseHasil(200, true, $produk);
    }

    public function hapus($id)
    {
        $model = new MProduk();
        $produk = $model->delete($id);
        return $this->responseHasil(200, true, $produk);
    }
}