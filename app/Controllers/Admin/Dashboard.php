<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\UserModel;
use App\Models\TransaksiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // 🔐 Proteksi role admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $produk = new ProdukModel();
        $user   = new UserModel();
        $trx    = new TransaksiModel();

        return view('admin/dashboard', [
            'totalProduk'    => $produk->countAll(),
            'stok'           => $produk->selectSum('stok')->first()['stok'] ?? 0,
            'totalUser'      => $user->countAll(),
            'totalTransaksi' => $trx->countAll(),

            // produk terbaru
            'produkTerbaru'  => $produk
                ->orderBy('created_at', 'DESC')
                ->limit(5)
                ->findColumn('nama'),

            // ===== DATA GRAFIK (sementara / dummy) =====
            'grafikLabel' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            'grafikData'  => [12, 19, 7, 15, 10, 20],
        ]);
    }
}
