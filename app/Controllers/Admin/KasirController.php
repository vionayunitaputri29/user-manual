<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class KasirController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();

        // Ambil kasir dari database
        $data = [
            'title' => 'Kelola Kasir',
            'kasir' => $userModel->where('role', 'kasir')->findAll()
        ];

        return view('admin/kelola_kasir', $data);
    }

    // tampil form tambah kasir
    public function create()
    {
        return view('admin/tambah_kasir');
    }

    // simpan kasir ke database
    public function store()
    {
        $userModel = new UserModel();

        // Handle empty email
        $email = $this->request->getPost('email');
        if (empty(trim($email))) {
            $email = null;
        }

        // Validasi: Cek apakah username sudah ada
        if ($userModel->where('username', $this->request->getPost('username'))->first()) {
            return redirect()->back()->withInput()->with('error', 'Username sudah digunakan, silakan pilih yang lain.');
        }

        $userModel->insert([
            'username' => $this->request->getPost('username'),
            'email'    => $email,
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => 'kasir'
        ]);

        return redirect()->to('/admin/kelola-kasir')
            ->with('success', 'Kasir berhasil ditambahkan');
    }

     public function delete($id)
    {
        $userModel = new UserModel();
        $userModel->delete($id);

        return redirect()->to('/admin/kelola-kasir')
            ->with('success', 'Kasir berhasil dihapus');
    }
}
