<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'totalProduk' => 120,
            'stok' => 95,
            'transaksi' => 48,
            'user' => 4,
            'produkTerbaru' => [
                'Beras 5kg',
                'Minyak Goreng',
                'Gula Pasir'
            ]
        ];

        return view('dashboard', $data);

    }
}