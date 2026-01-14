<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        // 🔐 Proteksi: hanya kasir
        if (session()->get('role') !== 'kasir') {
            return redirect()->to('/login');
        }

        return view('kasir/dashboard');
    }
}
