<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class AdminController extends BaseController
{
    public function index()
    {
        // 🔐 Proteksi: hanya admin yang boleh masuk
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Kelola Admin'
        ];

        return view('admin/kelola_admin', $data);
    }

    public function kelolaKasir()
    {
        return view('admin/kelola_kasir');
    }

    public function tambahkasir()
    {
        return view('admin/tambah_kasir');
    }

    public function simpanKasir()
    {
        // simpan ke database
    }
}
