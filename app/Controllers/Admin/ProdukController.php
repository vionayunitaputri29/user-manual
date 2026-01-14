<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;

class ProdukController extends BaseController
{
    protected $produkModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
    }

    public function index()
    {
        return view('admin/produk', [
            'title'  => 'Kelola Produk',
            'produk' => $this->produkModel->findAll()
        ]);
    }

    public function create()
    {
        return view('admin/produk_create', [
            'title' => 'Tambah Produk'
        ]);
    }

    public function store()
    {
        $file = $this->request->getFile('foto');
        $namaFile = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/produk', $namaFile);
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'foto'      => $namaFile
        ];

        $this->produkModel->insert($data);

        return redirect()->to('/admin/produk')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function delete($id)
    {
        $this->produkModel->delete($id);

        return redirect()->to('/admin/produk')
            ->with('success', 'Produk berhasil dihapus');
    }
}
