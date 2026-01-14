<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class ProdukController extends BaseController
{
    protected $produk;

    public function __construct()
    {
        $this->produk = new ProdukModel();
    }

    public function index()
    {
        return view('admin/produk/index', [
            'produk' => $this->produk->findAll()
        ]);
    }

    public function create()
    {
        return view('admin/produk/form');
    }

    public function store()
    {
        $file = $this->request->getFile('foto');
        $namaFile = $file->getRandomName();
        $file->move('uploads/produk', $namaFile);

        $this->produk->insert([
            'nama' => $this->request->getPost('nama'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok'),
            'foto' => $namaFile
        ]);

        return redirect()->to('/admin/produk');
    }

    public function edit($id)
    {
        return view('admin/produk/form', [
            'produk' => $this->produk->find($id)
        ]);
    }

    public function update($id)
    {
        $data = [
            'nama' => $this->request->getPost('nama'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok'),
        ];

        $file = $this->request->getFile('foto');
        if ($file && $file->isValid()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/produk', $namaFile);
            $data['foto'] = $namaFile;
        }

        $this->produk->update($id, $data);
        return redirect()->to('/admin/produk');
    }

    public function delete($id)
    {
        $this->produk->delete($id);
        return redirect()->to('/admin/produk');
    }
}